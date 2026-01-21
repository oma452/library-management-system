@extends('layouts.admin')

@section('title', 'Transaction Details')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Transaction Details</h2>
    <div>
        @if($transaction->status === 'issued')
            <form action="{{ route('admin.transactions.return', $transaction) }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-success" onclick="return confirm('Mark this book as returned?')">
                    <i class="bi bi-check-circle"></i> Return Book
                </button>
            </form>
        @endif
        <a href="{{ route('admin.transactions.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Back
        </a>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="row">
    <div class="col-md-4">
        <div class="card mb-3">
            <div class="card-header">
                <h5 class="mb-0">Transaction Information</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless mb-0">
                    <tr>
                        <th>Transaction ID:</th>
                        <td><strong>#{{ $transaction->id }}</strong></td>
                    </tr>
                    <tr>
                        <th>Status:</th>
                        <td>
                            @if($transaction->status === 'issued')
                                @if($transaction->isOverdue())
                                    <span class="badge bg-danger">Overdue</span>
                                @else
                                    <span class="badge bg-warning text-dark">Issued</span>
                                @endif
                            @else
                                <span class="badge bg-success">Returned</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Issue Date:</th>
                        <td>{{ $transaction->issue_date->format('M d, Y') }}</td>
                    </tr>
                    <tr>
                        <th>Due Date:</th>
                        <td>{{ $transaction->due_date->format('M d, Y') }}</td>
                    </tr>
                    <tr>
                        <th>Return Date:</th>
                        <td>
                            @if($transaction->return_date)
                                {{ $transaction->return_date->format('M d, Y') }}
                            @else
                                <span class="text-muted">Not returned yet</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Loan Period:</th>
                        <td>{{ $transaction->issue_date->diffInDays($transaction->due_date) }} days</td>
                    </tr>
                    @if($transaction->status === 'issued' && !$transaction->return_date)
                        <tr>
                            <th>Days Remaining:</th>
                            <td>
                                @php
                                    $daysRemaining = (int) now()->diffInDays($transaction->due_date, false);
                                @endphp
                                @if($daysRemaining < 0)
                                    <span class="badge bg-danger">{{ abs($daysRemaining) }} days overdue</span>
                                @elseif($daysRemaining == 0)
                                    <span class="badge bg-warning">Due today</span>
                                @else
                                    <span class="badge bg-success">{{ $daysRemaining }} days remaining</span>
                                @endif
                            </td>
                        </tr>
                    @endif
                    @if($transaction->fine_amount > 0)
                        <tr>
                            <th>Fine Amount:</th>
                            <td><span class="text-danger fw-bold">${{ number_format($transaction->fine_amount, 2) }}</span></td>
                        </tr>
                    @endif
                </table>

                @if($transaction->notes)
                    <hr>
                    <h6>Notes:</h6>
                    <p class="text-muted mb-0">{{ $transaction->notes }}</p>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card mb-3">
            <div class="card-header">
                <h5 class="mb-0">Member Information</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless mb-0">
                    <tr>
                        <th>Member ID:</th>
                        <td>{{ $transaction->member->member_id }}</td>
                    </tr>
                    <tr>
                        <th>Name:</th>
                        <td>{{ $transaction->member->user->name }}</td>
                    </tr>
                    <tr>
                        <th>Email:</th>
                        <td>{{ $transaction->member->user->email }}</td>
                    </tr>
                    <tr>
                        <th>Phone:</th>
                        <td>{{ $transaction->member->phone ?: 'N/A' }}</td>
                    </tr>
                    <tr>
                        <th>Status:</th>
                        <td>
                            @if($transaction->member->status === 'active')
                                <span class="badge bg-success">Active</span>
                            @else
                                <span class="badge bg-danger">Suspended</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Active Loans:</th>
                        <td>{{ $transaction->member->activeLoans()->count() }}</td>
                    </tr>
                    <tr>
                        <th>Total Fines:</th>
                        <td class="{{ $transaction->member->total_fines > 0 ? 'text-danger' : 'text-success' }}">
                            ${{ number_format($transaction->member->total_fines, 2) }}
                        </td>
                    </tr>
                </table>
                <div class="mt-3">
                    <a href="{{ route('admin.members.show', $transaction->member) }}" class="btn btn-sm btn-info w-100">
                        <i class="bi bi-person"></i> View Member Details
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card mb-3">
            <div class="card-header">
                <h5 class="mb-0">Book Information</h5>
            </div>
            <div class="card-body">
                @if($transaction->book->cover_image)
                    <img src="{{ asset('storage/' . $transaction->book->cover_image) }}" 
                         alt="{{ $transaction->book->title }}" 
                         class="img-fluid rounded mb-3">
                @endif
                
                <table class="table table-borderless mb-0">
                    <tr>
                        <th>Title:</th>
                        <td>{{ $transaction->book->title }}</td>
                    </tr>
                    <tr>
                        <th>Author:</th>
                        <td>{{ $transaction->book->author }}</td>
                    </tr>
                    <tr>
                        <th>ISBN:</th>
                        <td>{{ $transaction->book->isbn }}</td>
                    </tr>
                    <tr>
                        <th>Category:</th>
                        <td>{{ $transaction->book->category }}</td>
                    </tr>
                    <tr>
                        <th>Rack Number:</th>
                        <td>{{ $transaction->book->rack_number ?: 'N/A' }}</td>
                    </tr>
                    <tr>
                        <th>Available:</th>
                        <td>{{ $transaction->book->available_quantity }} / {{ $transaction->book->total_quantity }}</td>
                    </tr>
                </table>
                <div class="mt-3">
                    <a href="{{ route('admin.books.show', $transaction->book) }}" class="btn btn-sm btn-info w-100">
                        <i class="bi bi-book"></i> View Book Details
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

@if($transaction->fine && $transaction->fine_amount > 0)
    <div class="card">
        <div class="card-header bg-danger text-white">
            <h5 class="mb-0">Fine Information</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-3">
                    <h6 class="text-muted">Fine Amount</h6>
                    <h3 class="text-danger">${{ number_format($transaction->fine_amount, 2) }}</h3>
                </div>
                <div class="col-md-3">
                    <h6 class="text-muted">Days Overdue</h6>
                    <h3>{{ $transaction->isOverdue() ? abs(now()->diffInDays($transaction->due_date, false)) : 0 }}</h3>
                </div>
                <div class="col-md-3">
                    <h6 class="text-muted">Fine Status</h6>
                    <h3>
                        @if($transaction->fine && $transaction->fine->status === 'paid')
                            <span class="badge bg-success">Paid</span>
                        @else
                            <span class="badge bg-danger">Unpaid</span>
                        @endif
                    </h3>
                </div>
                @if($transaction->fine && $transaction->fine->status === 'unpaid')
                    <div class="col-md-3">
                        <form action="{{ route('admin.fines.update', $transaction->fine) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="status" value="paid">
                            <button type="submit" class="btn btn-success w-100" onclick="return confirm('Mark this fine as paid?')">
                                <i class="bi bi-check-circle"></i> Mark as Paid
                            </button>
                        </form>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endif
@endsection
