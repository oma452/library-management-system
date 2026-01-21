<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    /**
     * Display member's borrowing history.
     */
    public function index()
    {
        $member = auth()->user()->member;

        $transactions = $member->transactions()
            ->with('book')
            ->latest()
            ->paginate(15);

        return view('member.transactions.index', compact('transactions'));
    }

    /**
     * Display current loans.
     */
    public function currentLoans()
    {
        $member = auth()->user()->member;

        $currentLoans = $member->activeLoans()
            ->with('book')
            ->get();

        $overdueCount = $member->overdueLoans()->count();
        $totalFines = $member->total_fines;

        return view('member.transactions.current', compact('currentLoans', 'overdueCount', 'totalFines'));
    }
}
