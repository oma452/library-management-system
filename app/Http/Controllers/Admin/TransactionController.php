<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\Book;
use App\Models\Member;
use App\Models\Fine;
use Illuminate\Http\Request;
use Carbon\Carbon;

class TransactionController extends Controller
{
    /**
     * Display a listing of transactions.
     */
    public function index(Request $request)
    {
        $query = Transaction::with(['member.user', 'book']);

        // Status filter
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Search by member or book
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('member.user', function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            })->orWhereHas('book', function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('isbn', 'like', "%{$search}%");
            });
        }

        $transactions = $query->latest()->paginate(20);

        return view('admin.transactions.index', compact('transactions'));
    }

    /**
     * Show the form for issuing a book.
     */
    public function create()
    {
        $books = Book::available()->orderBy('title')->get();
        $members = Member::where('status', 'active')
            ->with('user')
            ->get();

        return view('admin.transactions.create', compact('books', 'members'));
    }

    /**
     * Issue a book to a member.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'member_id' => ['required', 'exists:members,id'],
            'book_id' => ['required', 'exists:books,id'],
            'issue_date' => ['required', 'date'],
            'due_date' => ['required', 'date', 'after_or_equal:issue_date'],
            'notes' => ['nullable', 'string'],
        ]);

        $member = Member::findOrFail($validated['member_id']);
        $book = Book::findOrFail($validated['book_id']);

        // Validation checks (FR-07)
        
        // Check if book is available
        if (!$book->isAvailable()) {
            return back()->with('error', 'This book is currently not available.');
        }

        // Check if member can borrow
        if (!$member->canBorrow()) {
            $reasons = [];
            
            if ($member->status !== 'active') {
                $reasons[] = 'Member status is ' . $member->status;
            }
            
            $maxBooks = config('library.max_books_per_member', 5);
            $activeLoansCount = $member->activeLoans()->count();
            if ($activeLoansCount >= $maxBooks) {
                $reasons[] = "Member has reached maximum borrowing limit ($maxBooks books)";
            }
            
            // Check for overdue books
            $overdueBooks = $member->transactions()
                ->where('status', 'issued')
                ->where('due_date', '<', now())
                ->with('book')
                ->get();
            
            if ($overdueBooks->isNotEmpty()) {
                $overdueCount = $overdueBooks->count();
                $bookTitles = $overdueBooks->pluck('book.title')->take(2)->join(', ');
                if ($overdueCount > 2) {
                    $bookTitles .= " and " . ($overdueCount - 2) . " more";
                }
                $reasons[] = "Member has $overdueCount overdue book(s): $bookTitles. Please return overdue books first.";
            }
            
            if ($member->unpaidFines()->exists()) {
                $unpaidFinesCount = $member->unpaidFines()->count();
                $unpaidAmount = $member->unpaidFines()->sum('amount');
                $reasons[] = "Member has $unpaidFinesCount unpaid fine(s) totaling $" . number_format($unpaidAmount, 2) . ". Please pay fines before borrowing.";
            }
            
            return back()->with('error', 'Cannot issue book: ' . implode(', ', $reasons));
        }

        // Create transaction
        $transaction = Transaction::create([
            'member_id' => $validated['member_id'],
            'book_id' => $validated['book_id'],
            'issue_date' => $validated['issue_date'],
            'due_date' => $validated['due_date'],
            'status' => 'issued',
            'notes' => $validated['notes'] ?? null,
        ]);

        // Decrease book available quantity
        $book->decreaseQuantity();

        return redirect()->route('admin.transactions.index')
            ->with('success', 'Book issued successfully. Due date: ' . Carbon::parse($validated['due_date'])->format('M d, Y'));
    }

    /**
     * Display the specified transaction.
     */
    public function show(Transaction $transaction)
    {
        $transaction->load(['member.user', 'book', 'fine']);
        return view('admin.transactions.show', compact('transaction'));
    }

    /**
     * Return a book.
     */
    public function return(Request $request, Transaction $transaction)
    {
        if ($transaction->status === 'returned') {
            return back()->with('error', 'This book has already been returned.');
        }

        // Calculate fine BEFORE marking as returned (while status is still 'issued')
        $fineAmount = $transaction->calculateFine();
        $overdueDays = $transaction->getOverdueDays();

        // Mark as returned
        $transaction->markAsReturned();

        // Increase book available quantity
        $transaction->book->increaseQuantity();

        // Create fine if overdue
        if ($fineAmount > 0) {
            $fine = Fine::create([
                'transaction_id' => $transaction->id,
                'member_id' => $transaction->member_id,
                'amount' => $fineAmount,
                'overdue_days' => $overdueDays,
                'paid' => false,
            ]);

            // Update member's total fines
            $transaction->member->increment('total_fines', $fine->amount);

            $message = 'Book returned. Overdue fine: $' . number_format($fineAmount, 2);
        } else {
            $message = 'Book returned successfully.';
        }

        return redirect()->route('admin.transactions.show', $transaction)
            ->with('success', $message);
    }

    /**
     * Get overdue transactions.
     */
    public function overdue()
    {
        $transactions = Transaction::overdue()
            ->with(['member.user', 'book'])
            ->paginate(20);

        return view('admin.transactions.overdue', compact('transactions'));
    }
}
