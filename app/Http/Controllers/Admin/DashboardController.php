<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Member;
use App\Models\Transaction;
use App\Models\Fine;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Show admin dashboard.
     */
    public function index()
    {
        $stats = [
            'total_books' => Book::count(),
            'available_books' => Book::where('available_quantity', '>', 0)->count(),
            'total_members' => Member::where('status', 'active')->count(),
            'active_loans' => Transaction::where('status', 'issued')->count(),
            'overdue_loans' => Transaction::overdue()->count(),
            'total_fines' => Fine::unpaid()->sum('amount'),
        ];

        $recentTransactions = Transaction::with(['member.user', 'book'])
            ->latest()
            ->take(10)
            ->get();

        $overdueBooks = Transaction::overdue()
            ->with(['member.user', 'book'])
            ->get();

        return view('admin.dashboard', compact('stats', 'recentTransactions', 'overdueBooks'));
    }
}
