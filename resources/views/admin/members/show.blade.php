@extends('layouts.admin')

@section('title', 'Member Details')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Member Details</h2>
    <div>
        <a href="{{ route('admin.members.edit', $member) }}" class="btn btn-warning">
            <i class="bi bi-pencil"></i> Edit
        </a>
        <a href="{{ route('admin.members.index') }}" class="btn btn-secondary">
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

<div class="row">
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Member Information</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th>Member ID:</th>
                        <td><strong>{{ $member->member_id }}</strong></td>
                    </tr>
                    <tr>
                        <th>Name:</th>
                        <td>{{ $member->user->name }}</td>
                    </tr>
                    <tr>
                        <th>Email:</th>
                        <td>{{ $member->user->email }}</td>
                    </tr>
                    <tr>
                        <th>Phone:</th>
                        <td>{{ $member->phone ?: 'N/A' }}</td>
                    </tr>
                    <tr>
                        <th>Address:</th>
                        <td>{{ $member->address ?: 'N/A' }}</td>
                    </tr>
                    <tr>
                        <th>Member Since:</th>
                        <td>{{ $member->membership_date->format('M d, Y') }}</td>
                    </tr>
                    <tr>
                        <th>Membership Expiry:</th>
                        <td>
                            @if($member->expiry_date)
                                {{ $member->expiry_date->format('M d, Y') }}
                                @if($member->isExpired())
                                    <span class="badge bg-danger ms-2">EXPIRED</span>
                                @elseif($member->expiry_date->diffInDays(now()) <= 30)
                                    <span class="badge bg-warning ms-2">Expiring Soon</span>
                                @endif
                            @else
                                <span class="text-muted">Not set</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Status:</th>
                        <td>
                            @if($member->status === 'active')
                                <span class="badge bg-success">Active</span>
                            @elseif($member->status === 'suspended')
                                <span class="badge bg-danger">Suspended</span>
                            @else
                                <span class="badge bg-secondary">Expired</span>
                            @endif
                        </td>
                    </tr>
                </table>

                @if($member->status === 'suspended')
                    <form action="{{ route('admin.members.updateStatus', $member) }}" method="POST" class="mt-3">
                        @csrf
                        <input type="hidden" name="status" value="active">
                        <button type="submit" class="btn btn-success w-100">
                            <i class="bi bi-check-circle"></i> Activate Member
                        </button>
                    </form>
                @else
                    <form action="{{ route('admin.members.updateStatus', $member) }}" method="POST" class="mt-3" onsubmit="return confirm('Suspend this member?')">
                        @csrf
                        <input type="hidden" name="status" value="suspended">
                        <button type="submit" class="btn btn-danger w-100">
                            <i class="bi bi-x-circle"></i> Suspend Member
                        </button>
                    </form>
                @endif
            </div>
        </div>

        <!-- Membership Renewal Card -->
        <div class="card mt-3">
            <div class="card-header">
                <h5 class="mb-0">Membership Renewal</h5>
            </div>
            <div class="card-body">
                @if($member->expiry_date)
                    <p class="text-muted mb-2">Current Expiry: <strong>{{ $member->expiry_date->format('M d, Y') }}</strong></p>
                @else
                    <p class="text-muted mb-2">No expiry date set</p>
                @endif
                
                <form action="{{ route('admin.members.renew', $member) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Renew for:</label>
                        <select name="years" class="form-select" required>
                            <option value="1">1 Year</option>
                            <option value="2">2 Years</option>
                            <option value="3">3 Years</option>
                            <option value="5">5 Years</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-arrow-clockwise"></i> Renew Membership
                    </button>
                </form>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header">
                <h5 class="mb-0">Statistics</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <h6 class="text-muted">Current Loans</h6>
                    <h3>{{ $activeLoans }}</h3>
                </div>
                <div class="mb-3">
                    <h6 class="text-muted">Total Fines</h6>
                    <h3 class="{{ $member->total_fines > 0 ? 'text-danger' : 'text-success' }}">
                        ${{ number_format($member->total_fines, 2) }}
                    </h3>
                </div>
                <div class="mb-3">
                    <h6 class="text-muted">Unpaid Fines</h6>
                    @php
                        $unpaidFines = $member->unpaidFines()->get();
                        $unpaidCount = $unpaidFines->count();
                        $unpaidAmount = $unpaidFines->sum('amount');
                    @endphp
                    <h3 class="{{ $unpaidCount > 0 ? 'text-danger' : 'text-success' }}">
                        {{ $unpaidCount }} fine(s) - ${{ number_format($unpaidAmount, 2) }}
                    </h3>
                    @if($unpaidCount > 0)
                        <div class="alert alert-warning mt-2 mb-0">
                            <i class="bi bi-exclamation-triangle"></i> 
                            <strong>Cannot borrow books</strong> until fines are paid.
                        </div>
                    @endif
                </div>
                <div class="mb-3">
                    <h6 class="text-muted">Overdue Books</h6>
                    @php
                        $overdueBooks = $member->transactions()
                            ->where('status', 'issued')
                            ->where('due_date', '<', now())
                            ->with('book')
                            ->get();
                        $overdueCount = $overdueBooks->count();
                    @endphp
                    <h3 class="{{ $overdueCount > 0 ? 'text-danger' : 'text-success' }}">
                        {{ $overdueCount }} book(s)
                    </h3>
                    @if($overdueCount > 0)
                        <div class="alert alert-danger mt-2 mb-0">
                            <i class="bi bi-exclamation-triangle"></i> 
                            <strong>Cannot borrow books</strong> until overdue books are returned.
                            <ul class="mb-0 mt-2">
                                @foreach($overdueBooks as $overdue)
                                    <li>{{ $overdue->book->title }} ({{ now()->diffInDays($overdue->due_date) }} days late)</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>
                <div>
                    <h6 class="text-muted">Can Borrow Books?</h6>
                    @if($member->canBorrow())
                        <span class="badge bg-success fs-6">
                            <i class="bi bi-check-circle"></i> Yes
                        </span>
                    @else
                        <span class="badge bg-danger fs-6">
                            <i class="bi bi-x-circle"></i> No
                        </span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <!-- Current Loans -->
        <div class="card mb-3">
            <div class="card-header">
                <h5 class="mb-0">Current Loans</h5>
            </div>
            <div class="card-body">
                @if($activeLoans > 0)
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Book</th>
                                    <th>Issue Date</th>
                                    <th>Due Date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($member->activeLoans as $transaction)
                                    <tr>
                                        <td>{{ $transaction->book->title }}</td>
                                        <td>{{ $transaction->issue_date->format('M d, Y') }}</td>
                                        <td>{{ $transaction->due_date->format('M d, Y') }}</td>
                                        <td>
                                            @if($transaction->isOverdue())
                                                <span class="badge bg-danger">Overdue</span>
                                            @else
                                                <span class="badge bg-success">Active</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted mb-0">No active loans</p>
                @endif
            </div>
        </div>

        <!-- Borrowing History -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Borrowing History</h5>
            </div>
            <div class="card-body">
                @if($member->transactions->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-sm table-hover">
                            <thead>
                                <tr>
                                    <th>Book</th>
                                    <th>Issue Date</th>
                                    <th>Due Date</th>
                                    <th>Return Date</th>
                                    <th>Status</th>
                                    <th>Fine</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($member->transactions()->latest()->limit(20)->get() as $transaction)
                                    <tr>
                                        <td>{{ $transaction->book->title }}</td>
                                        <td>{{ $transaction->issue_date->format('M d, Y') }}</td>
                                        <td>{{ $transaction->due_date->format('M d, Y') }}</td>
                                        <td>
                                            @if($transaction->return_date)
                                                {{ $transaction->return_date->format('M d, Y') }}
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($transaction->status === 'issued')
                                                <span class="badge bg-primary">Issued</span>
                                            @elseif($transaction->status === 'returned')
                                                <span class="badge bg-success">Returned</span>
                                            @else
                                                <span class="badge bg-danger">Overdue</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($transaction->fine_amount > 0)
                                                <span class="text-danger">${{ number_format($transaction->fine_amount, 2) }}</span>
                                            @else
                                                <span class="text-muted">$0.00</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted mb-0">No borrowing history</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
