<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\BookController as AdminBooks;
use App\Http\Controllers\Admin\MemberController as AdminMembers;
use App\Http\Controllers\Admin\TransactionController as AdminTransactions;
use App\Http\Controllers\Admin\FineController as AdminFines;
use App\Http\Controllers\Admin\BookRequestController as AdminBookRequests;
use App\Http\Controllers\Member\DashboardController as MemberDashboard;
use App\Http\Controllers\Member\BookController as MemberBooks;
use App\Http\Controllers\Member\TransactionController as MemberTransactions;
use App\Http\Controllers\Member\ProfileController as MemberProfile;
use App\Http\Controllers\Member\BookRequestController as MemberBookRequests;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Public routes
Route::get('/', function () {
    return redirect()->route('login');
});

// Authentication routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
});

Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// Redirect authenticated users to appropriate dashboard
Route::get('/dashboard', function () {
    if (auth()->user()->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('member.dashboard');
})->middleware('auth')->name('dashboard');

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');
    
    // Book Management
    Route::resource('books', AdminBooks::class);
    
    // Member Management
    Route::post('members/{member}/update-status', [AdminMembers::class, 'updateStatus'])->name('members.updateStatus');
    Route::post('members/{member}/renew', [AdminMembers::class, 'renewMembership'])->name('members.renew');
    Route::resource('members', AdminMembers::class);
    
    // Transaction Management
    Route::get('transactions/overdue', [AdminTransactions::class, 'overdue'])->name('transactions.overdue');
    Route::post('transactions/return/{transaction}', [AdminTransactions::class, 'return'])->name('transactions.return');
    Route::resource('transactions', AdminTransactions::class)->except(['edit', 'update', 'destroy']);
    
    // Fine Management
    Route::post('fines/{fine}/pay', [AdminFines::class, 'markAsPaid'])->name('fines.pay');
    Route::post('fines/pay-member', [AdminFines::class, 'payMemberFines'])->name('fines.pay-member');
    Route::get('fines', [AdminFines::class, 'index'])->name('fines.index');
    
    // Book Request Management
    Route::get('book-requests', [AdminBookRequests::class, 'index'])->name('book-requests.index');
    Route::post('book-requests/{bookRequest}/process', [AdminBookRequests::class, 'process'])->name('book-requests.process');
});

/*
|--------------------------------------------------------------------------
| Member Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'member'])->prefix('member')->name('member.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [MemberDashboard::class, 'index'])->name('dashboard');
    
    // Book Search & Browse
    Route::get('books', [MemberBooks::class, 'index'])->name('books.index');
    Route::get('books/{book}', [MemberBooks::class, 'show'])->name('books.show');
    
    // Book Request
    Route::post('book-requests', [MemberBookRequests::class, 'store'])->name('book-requests.store');
    
    // Transaction History
    Route::get('transactions', [MemberTransactions::class, 'index'])->name('transactions.index');
    Route::get('transactions/current', [MemberTransactions::class, 'currentLoans'])->name('transactions.current');
    
    // Profile Management
    Route::get('profile', [MemberProfile::class, 'show'])->name('profile.show');
    Route::get('profile/edit', [MemberProfile::class, 'edit'])->name('profile.edit');
    Route::put('profile', [MemberProfile::class, 'update'])->name('profile.update');
    Route::put('profile/password', [MemberProfile::class, 'changePassword'])->name('profile.password');
});
