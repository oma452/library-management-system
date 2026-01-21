<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BookRequest;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookRequestController extends Controller
{
    public function index()
    {
        $requests = BookRequest::with(['member.user', 'book'])
            ->pending()
            ->latest()
            ->paginate(20);

        return view('admin.book-requests.index', compact('requests'));
    }

    public function process(Request $request, BookRequest $bookRequest)
    {
        $request->validate([
            'action' => 'required|in:approve,deny',
        ]);

        if ($bookRequest->status !== 'pending') {
            return redirect()->back()->with('error', 'This request has already been processed.');
        }

        DB::beginTransaction();
        try {
            if ($request->action === 'approve') {
                // Check if member can still borrow
                if (!$bookRequest->member->canBorrow()) {
                    return redirect()->back()->with('error', 'Member cannot borrow books at this time.');
                }

                // Check if book is still available
                if (!$bookRequest->book->isAvailable()) {
                    return redirect()->back()->with('error', 'Book is no longer available.');
                }

                // Create transaction
                $issueDate = now();
                $dueDate = $issueDate->copy()->addDays((int) config('library.loan_period_days', 14));

                $transaction = Transaction::create([
                    'member_id' => $bookRequest->member_id,
                    'book_id' => $bookRequest->book_id,
                    'issue_date' => $issueDate,
                    'due_date' => $dueDate,
                    'status' => 'issued',
                ]);

                // Update book availability
                $bookRequest->book->decrement('available_quantity');

                // Update request status
                $bookRequest->update([
                    'status' => 'approved',
                    'processed_at' => now(),
                ]);

                DB::commit();
                return redirect()->back()->with('success', 'Book request approved and issued successfully!');
            } else {
                // Deny request
                $bookRequest->update([
                    'status' => 'denied',
                    'processed_at' => now(),
                ]);

                DB::commit();
                return redirect()->back()->with('success', 'Book request denied.');
            }
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Error processing request: ' . $e->getMessage());
        }
    }
}
