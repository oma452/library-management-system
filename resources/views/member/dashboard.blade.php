@extends('layouts.member')

@section('title', 'Member Dashboard')

@section('content')
<h1 class="page-title">Welcome, {{ auth()->user()->name }}!</h1>

<!-- Member Info & Stats -->
<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card stat-card">
            <div class="card-body text-center">
                <i class="bi bi-bookmark text-primary" style="font-size: 2rem;"></i>
                <h3 class="mt-2 mb-0">{{ $stats['active_loans'] }}</h3>
                <small class="text-muted">Current Loans</small>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card stat-card danger">
            <div class="card-body text-center">
                <i class="bi bi-exclamation-triangle text-danger" style="font-size: 2rem;"></i>
                <h3 class="mt-2 mb-0">{{ $stats['overdue_loans'] }}</h3>
                <small class="text-muted">Overdue Books</small>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card stat-card warning">
            <div class="card-body text-center">
                <i class="bi bi-cash text-warning" style="font-size: 2rem;"></i>
                <h3 class="mt-2 mb-0">${{ number_format($stats['total_fines'], 2) }}</h3>
                <small class="text-muted">Total Fines</small>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card stat-card success">
            <div class="card-body text-center">
                <i class="bi bi-book text-success" style="font-size: 2rem;"></i>
                <h3 class="mt-2 mb-0">{{ $stats['books_borrowed'] }}</h3>
                <small class="text-muted">Total Borrowed</small>
            </div>
        </div>
    </div>
</div>

<!-- Alerts -->
@if($overdueLoans->count() > 0)
<div class="alert alert-danger">
    <h5><i class="bi bi-exclamation-triangle"></i> You have {{ $overdueLoans->count() }} overdue book(s)</h5>
    <p class="mb-0">Please return them as soon as possible to avoid additional fines.</p>
</div>
@endif

@if($unpaidFines->count() > 0)
<div class="alert alert-warning">
    <h5><i class="bi bi-cash"></i> You have unpaid fines totaling ${{ number_format($unpaidFines->sum('amount'), 2) }}</h5>
    <p class="mb-0">Please pay your fines at the library desk to continue borrowing books.</p>
</div>
@endif

<div class="row">
    <!-- Current Loans -->
    <div class="col-md-8 mb-4">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-bookmark"></i> Current Loans</span>
                <a href="{{ route('member.transactions.current') }}" class="btn btn-sm btn-primary">View All</a>
            </div>
            <div class="card-body">
                @if($currentLoans->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Book</th>
                                    <th>Author</th>
                                    <th>Issue Date</th>
                                    <th>Due Date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($currentLoans as $loan)
                                <tr>
                                    <td>{{ Str::limit($loan->book->title, 30) }}</td>
                                    <td>{{ $loan->book->author }}</td>
                                    <td>{{ $loan->issue_date->format('M d, Y') }}</td>
                                    <td>{{ $loan->due_date->format('M d, Y') }}</td>
                                    <td>
                                        @if($loan->isOverdue())
                                            <span class="badge badge-overdue">
                                                Overdue ({{ $loan->getOverdueDays() }} days)
                                            </span>
                                        @else
                                            <span class="badge bg-success">
                                                Due in {{ $loan->due_date->diffInDays(now()) }} days
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="bi bi-book" style="font-size: 4rem; color: #ddd;"></i>
                        <p class="text-muted mt-3">You don't have any active loans</p>
                        <a href="{{ route('member.books.index') }}" class="btn btn-primary">
                            <i class="bi bi-search"></i> Browse Books
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Quick Links -->
    <div class="col-md-4 mb-4">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-lightning"></i> Quick Links
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('member.books.index') }}" class="btn btn-outline-primary">
                        <i class="bi bi-search"></i> Search Books
                    </a>
                    <a href="{{ route('member.transactions.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-clock-history"></i> Borrowing History
                    </a>
                    <a href="{{ route('member.profile.show') }}" class="btn btn-outline-info">
                        <i class="bi bi-person"></i> My Profile
                    </a>
                </div>
            </div>
        </div>

        <!-- Member Info -->
        <div class="card mt-3">
            <div class="card-header">
                <i class="bi bi-info-circle"></i> Member Information
            </div>
            <div class="card-body">
                <p><strong>Member ID:</strong><br>{{ auth()->user()->member->member_id }}</p>
                <p><strong>Member Since:</strong><br>{{ auth()->user()->member->membership_date->format('M d, Y') }}</p>
                <p><strong>Status:</strong><br>
                    <span class="badge bg-success">{{ ucfirst(auth()->user()->member->status) }}</span>
                </p>
                <hr>
                <small class="text-muted">
                    <i class="bi bi-info-circle"></i> You can borrow up to 5 books at a time
                </small>
            </div>
        </div>
    </div>
</div>
@endsection
