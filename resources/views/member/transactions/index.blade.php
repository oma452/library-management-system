@extends('layouts.member')

@section('title', 'Borrowing History')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>My Borrowing History</h2>
</div>

@if($transactions->count() > 0)
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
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
                        @foreach($transactions as $transaction)
                            <tr>
                                <td>
                                    <strong>{{ $transaction->book->title }}</strong><br>
                                    <small class="text-muted">by {{ $transaction->book->author }}</small>
                                </td>
                                <td>{{ $transaction->issue_date->format('M d, Y') }}</td>
                                <td>{{ $transaction->due_date->format('M d, Y') }}</td>
                                <td>
                                    @if($transaction->return_date)
                                        {{ $transaction->return_date->format('M d, Y') }}
                                    @else
                                        <span class="badge bg-primary">Not Returned</span>
                                    @endif
                                </td>
                                <td>
                                    @if($transaction->status === 'issued')
                                        <span class="badge bg-primary">Issued</span>
                                    @elseif($transaction->status === 'returned')
                                        <span class="badge bg-success">Returned</span>
                                    @elseif($transaction->status === 'overdue')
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
        </div>
    </div>

    <!-- Pagination -->
    <div class="d-flex justify-content-center mt-3">
        {{ $transactions->links() }}
    </div>
@else
    <div class="alert alert-info text-center">
        <i class="bi bi-info-circle"></i> You haven't borrowed any books yet.
        <br>
        <a href="{{ route('member.books.index') }}" class="btn btn-primary mt-3">
            <i class="bi bi-search"></i> Browse Books
        </a>
    </div>
@endif
@endsection
