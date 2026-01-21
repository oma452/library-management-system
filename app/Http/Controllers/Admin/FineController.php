<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Fine;
use Illuminate\Http\Request;

class FineController extends Controller
{
    /**
     * Display a listing of fines.
     */
    public function index(Request $request)
    {
        $query = Fine::with(['member.user', 'transaction.book']);

        // Filter by payment status
        if ($request->filled('status')) {
            if ($request->status === 'paid') {
                $query->paid();
            } elseif ($request->status === 'unpaid') {
                $query->unpaid();
            }
        }

        // Search by member
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('member.user', function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $fines = $query->latest()->paginate(20);

        $stats = [
            'total_unpaid' => Fine::unpaid()->sum('amount'),
            'total_paid' => Fine::paid()->sum('amount'),
            'count_unpaid' => Fine::unpaid()->count(),
        ];

        return view('admin.fines.index', compact('fines', 'stats'));
    }

    /**
     * Mark a fine as paid.
     */
    public function markAsPaid(Fine $fine)
    {
        if ($fine->paid) {
            return back()->with('error', 'This fine has already been paid.');
        }

        $fine->markAsPaid();

        return back()->with('success', 'Fine marked as paid successfully.');
    }

    /**
     * Mark multiple fines as paid for a member.
     */
    public function payMemberFines(Request $request)
    {
        $validated = $request->validate([
            'member_id' => ['required', 'exists:members,id'],
        ]);

        $fines = Fine::where('member_id', $validated['member_id'])
            ->unpaid()
            ->get();

        if ($fines->isEmpty()) {
            return back()->with('error', 'No unpaid fines found for this member.');
        }

        $totalAmount = $fines->sum('amount');

        foreach ($fines as $fine) {
            $fine->markAsPaid();
        }

        return back()->with('success', "All fines paid. Total amount: $" . number_format($totalAmount, 2));
    }
}
