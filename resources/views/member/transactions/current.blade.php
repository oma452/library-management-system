@extends('layouts.member')

@section('title', 'Current Loans')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>My Current Loans</h2>
</div>

@if($currentLoans->count() > 0)
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Book</th>
                            <th>ISBN</th>
                            <th>Issue Date</th>
                            <th>Due Date</th>
                            <th>Days Remaining</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($currentLoans as $transaction)
                            <tr>
                                <td>
                                    <strong>{{ $transaction->book->title }}</strong><br>
                                    <small class="text-muted">by {{ $transaction->book->author }}</small>
                                </td>
                                <td>{{ $transaction->book->isbn }}</td>
                                <td>{{ $transaction->issue_date->format('M d, Y') }}</td>
                                <td>{{ $transaction->due_date->format('M d, Y') }}</td>
                                <td>
                                    @php
                                        $daysRemaining = now()->diffInDays($transaction->due_date, false);
                                    @endphp
                                    @if($daysRemaining > 0)
                                        <span class="badge bg-success">{{ $daysRemaining }} days</span>
                                    @elseif($daysRemaining == 0)
                                        <span class="badge bg-warning">Due Today</span>
                                    @else
                                        <span class="badge bg-danger">{{ abs($daysRemaining) }} days overdue</span>
                                    @endif
                                </td>
                                <td>
                                    @if($transaction->status === 'issued')
                                        <span class="badge bg-primary">Issued</span>
                                    @elseif($transaction->status === 'overdue')
                                        <span class="badge bg-danger">
                                            <i class="bi bi-exclamation-triangle"></i> Overdue
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @if($overdueCount > 0)
        <div class="alert alert-danger mt-3">
            <i class="bi bi-exclamation-triangle-fill"></i>
            <strong>Warning!</strong> You have {{ $overdueCount }} overdue book(s). Please return them as soon as possible to avoid additional fines.
        </div>
    @endif

    @if($totalFines > 0)
        <div class="alert alert-warning mt-3">
            <i class="bi bi-currency-dollar"></i>
            <strong>Outstanding Fines:</strong> ${{ number_format($totalFines, 2) }}
        </div>
    @endif
@else
    <div class="alert alert-info text-center">
        <i class="bi bi-info-circle"></i> You don't have any books currently borrowed.
        <br>
        <a href="{{ route('member.books.index') }}" class="btn btn-primary mt-3">
            <i class="bi bi-search"></i> Browse Books
        </a>
    </div>
@endif

<!-- Loan Limits Info -->
<div class="card mt-4">
    <div class="card-header">
        <h5 class="mb-0">Loan Information</h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-4">
                <div class="text-center">
                    <h3 class="text-primary">{{ $currentLoans->count() }}/{{ config('library.max_books_per_member') }}</h3>
                    <p class="text-muted mb-0">Books Borrowed</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="text-center">
                    <h3 class="text-success">{{ config('library.loan_period_days') }}</h3>
                    <p class="text-muted mb-0">Days Loan Period</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="text-center">
                    <h3 class="text-warning">${{ config('library.fine_per_day') }}</h3>
                    <p class="text-muted mb-0">Fine Per Day</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
