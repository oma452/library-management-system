@extends('layouts.admin')

@section('title', 'Overdue Books')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Overdue Books</h2>
    <a href="{{ route('admin.transactions.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> All Transactions
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if($transactions->count() > 0)
    <div class="alert alert-danger">
        <i class="bi bi-exclamation-triangle-fill"></i>
        <strong>{{ $transactions->count() }} overdue book(s)</strong> - Please follow up with members to return these books.
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Member</th>
                            <th>Book</th>
                            <th>Issue Date</th>
                            <th>Due Date</th>
                            <th>Days Overdue</th>
                            <th>Fine Amount</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($transactions as $transaction)
                            <tr>
                                <td>
                                    <strong>{{ $transaction->member->user->name }}</strong><br>
                                    <small class="text-muted">{{ $transaction->member->member_id }}</small>
                                </td>
                                <td>
                                    <strong>{{ $transaction->book->title }}</strong><br>
                                    <small class="text-muted">{{ $transaction->book->isbn }}</small>
                                </td>
                                <td>{{ $transaction->issue_date->format('M d, Y') }}</td>
                                <td>{{ $transaction->due_date->format('M d, Y') }}</td>
                                <td>
                                    @php
                                        $daysOverdue = abs(now()->diffInDays($transaction->due_date, false));
                                    @endphp
                                    <span class="badge bg-danger">{{ $daysOverdue }} days</span>
                                </td>
                                <td>
                                    @php
                                        $fineAmount = $transaction->calculateFine();
                                    @endphp
                                    <span class="text-danger fw-bold">${{ number_format($fineAmount, 2) }}</span>
                                </td>
                                <td>
                                    <form action="{{ route('admin.transactions.return', $transaction) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-success" onclick="return confirm('Mark this book as returned?')">
                                            <i class="bi bi-check-circle"></i> Return
                                        </button>
                                    </form>
                                    <a href="{{ route('admin.members.show', $transaction->member) }}" class="btn btn-sm btn-info">
                                        <i class="bi bi-person"></i> View Member
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="table-danger">
                            <td colspan="5" class="text-end"><strong>Total Fines:</strong></td>
                            <td colspan="2">
                                <strong class="text-danger fs-5">
                                    ${{ number_format($transactions->sum(fn($t) => $t->calculateFine()), 2) }}
                                </strong>
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    <!-- Pagination -->
    <div class="d-flex justify-content-center mt-3">
        {{ $transactions->links() }}
    </div>
@else
    <div class="alert alert-success text-center">
        <i class="bi bi-check-circle-fill"></i> 
        <strong>Great!</strong> No overdue books at this time.
    </div>
@endif
@endsection
