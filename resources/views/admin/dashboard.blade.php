@extends('layouts.admin')

@section('title', 'Admin Dashboard')

@section('content')
<h1 class="page-title">Dashboard</h1>

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-md-4 mb-3">
        <div class="card stat-card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Total Books</h6>
                        <h2 class="mb-0">{{ $stats['total_books'] }}</h2>
                        <small class="text-success">{{ $stats['available_books'] }} Available</small>
                    </div>
                    <div class="text-primary" style="font-size: 3rem; opacity: 0.2;">
                        <i class="bi bi-book"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="card stat-card success">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Active Members</h6>
                        <h2 class="mb-0">{{ $stats['total_members'] }}</h2>
                        <small class="text-muted">Registered Members</small>
                    </div>
                    <div class="text-success" style="font-size: 3rem; opacity: 0.2;">
                        <i class="bi bi-people"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="card stat-card warning">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Active Loans</h6>
                        <h2 class="mb-0">{{ $stats['active_loans'] }}</h2>
                        <small class="text-danger">{{ $stats['overdue_loans'] }} Overdue</small>
                    </div>
                    <div class="text-warning" style="font-size: 3rem; opacity: 0.2;">
                        <i class="bi bi-arrow-left-right"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Recent Transactions -->
    <div class="col-md-7 mb-4">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-clock-history"></i> Recent Transactions</span>
                <a href="{{ route('admin.transactions.index') }}" class="btn btn-sm btn-primary">View All</a>
            </div>
            <div class="card-body">
                @if($recentTransactions->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Member</th>
                                    <th>Book</th>
                                    <th>Issue Date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentTransactions as $transaction)
                                <tr>
                                    <td>{{ $transaction->member->user->name }}</td>
                                    <td>{{ Str::limit($transaction->book->title, 30) }}</td>
                                    <td>{{ $transaction->issue_date->format('M d, Y') }}</td>
                                    <td>
                                        @if($transaction->status === 'issued')
                                            <span class="badge bg-primary">Issued</span>
                                        @elseif($transaction->status === 'returned')
                                            <span class="badge bg-success">Returned</span>
                                        @else
                                            <span class="badge badge-overdue">Overdue</span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted text-center py-3">No recent transactions</p>
                @endif
            </div>
        </div>
    </div>

    <!-- Overdue Books Alert -->
    <div class="col-md-5 mb-4">
        <div class="card border-danger">
            <div class="card-header bg-danger text-white">
                <i class="bi bi-exclamation-triangle"></i> Overdue Books
            </div>
            <div class="card-body">
                @if($overdueBooks->count() > 0)
                    <div style="max-height: 400px; overflow-y: auto;">
                        @foreach($overdueBooks as $overdue)
                        <div class="alert alert-warning mb-2">
                            <strong>{{ $overdue->member->user->name }}</strong><br>
                            <small>{{ Str::limit($overdue->book->title, 40) }}</small><br>
                            <small class="text-danger">
                                Due: {{ $overdue->due_date->format('M d, Y') }} 
                                ({{ $overdue->due_date->diffForHumans() }})
                            </small>
                        </div>
                        @endforeach
                    </div>
                    <a href="{{ route('admin.transactions.overdue') }}" class="btn btn-sm btn-danger w-100 mt-2">
                        View All Overdue
                    </a>
                @else
                    <p class="text-muted text-center py-3">No overdue books</p>
                @endif
            </div>
        </div>

        <!-- Unpaid Fines -->
        <div class="card border-warning mt-3">
            <div class="card-header bg-warning">
                <i class="bi bi-cash"></i> Unpaid Fines
            </div>
            <div class="card-body text-center">
                <h3 class="mb-0">${{ number_format($stats['total_fines'], 2) }}</h3>
                <small class="text-muted">Total Outstanding</small>
                <a href="{{ route('admin.fines.index') }}" class="btn btn-sm btn-warning w-100 mt-3">
                    Manage Fines
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-lightning"></i> Quick Actions
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-md-3 mb-3">
                        <a href="{{ route('admin.books.create') }}" class="btn btn-outline-primary w-100">
                            <i class="bi bi-plus-circle"></i><br>Add New Book
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="{{ route('admin.members.create') }}" class="btn btn-outline-success w-100">
                            <i class="bi bi-person-plus"></i><br>Add New Member
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="{{ route('admin.transactions.create') }}" class="btn btn-outline-info w-100">
                            <i class="bi bi-book-half"></i><br>Issue Book
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="{{ route('admin.transactions.overdue') }}" class="btn btn-outline-danger w-100">
                            <i class="bi bi-exclamation-triangle"></i><br>View Overdue
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
