<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\BookRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookRequestController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'book_id' => 'required|exists:books,id',
        ]);

        $member = Auth::user()->member;
        $book = Book::findOrFail($request->book_id);

        // Check if book is available
        if (!$book->isAvailable()) {
            return redirect()->back()->with('error', 'This book is currently not available.');
        }

        // Check if member already has a pending request for this book
        $existingRequest = BookRequest::where('member_id', $member->id)
            ->where('book_id', $book->id)
            ->where('status', 'pending')
            ->exists();

        if ($existingRequest) {
            return redirect()->back()->with('error', 'You already have a pending request for this book.');
        }

        // Check if member can borrow (no unpaid fines, overdue books, etc.)
        if (!$member->canBorrow()) {
            $reason = '';
            if ($member->status !== 'active') {
                $reason = 'Your membership status is ' . $member->status . '.';
            } elseif ($member->unpaidFines()->exists()) {
                $reason = 'You have unpaid fines. Please clear them before requesting books.';
            } elseif ($member->overdueLoans()->exists()) {
                $reason = 'You have overdue books. Please return them before requesting new books.';
            } elseif ($member->transactions()->where('status', 'issued')->count() >= config('library.max_books_per_member', 5)) {
                $reason = 'You have already borrowed the maximum number of books.';
            }

            return redirect()->back()->with('error', 'You cannot request books at this time. ' . $reason);
        }

        BookRequest::create([
            'member_id' => $member->id,
            'book_id' => $book->id,
            'status' => 'pending',
        ]);

        return redirect()->back()->with('success', 'Book request submitted successfully! It will be processed by an administrator.');
    }
}
