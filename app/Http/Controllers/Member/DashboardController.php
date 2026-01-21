<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Show member dashboard.
     */
    public function index()
    {
        $member = auth()->user()->member;

        $stats = [
            'active_loans' => $member->activeLoans()->count(),
            'overdue_loans' => $member->overdueLoans()->count(),
            'total_fines' => $member->total_fines,
            'books_borrowed' => $member->transactions()->count(),
        ];

        $currentLoans = $member->activeLoans()
            ->with('book')
            ->get();

        $overdueLoans = $member->overdueLoans()
            ->with('book')
            ->get();

        $unpaidFines = $member->unpaidFines()
            ->with('transaction.book')
            ->get();

        return view('member.dashboard', compact('stats', 'currentLoans', 'overdueLoans', 'unpaidFines'));
    }
}
