@extends('layouts.member')

@section('title', $book->title)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Book Details</h2>
    <a href="{{ route('member.books.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Back to Books
    </a>
</div>

<div class="row">
    <div class="col-md-4">
        @if($book->cover_image)
            <img src="{{ asset('storage/'.$book->cover_image) }}" class="img-fluid rounded shadow" alt="{{ $book->title }}">
        @else
            <div class="card bg-secondary text-white d-flex align-items-center justify-content-center" style="height: 400px;">
                <i class="bi bi-book" style="font-size: 6rem;"></i>
            </div>
        @endif

        <div class="card mt-3">
            <div class="card-body text-center">
                @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif

                @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif

                @php
                    $member = auth()->user()->member;
                    $hasPendingRequest = \App\Models\BookRequest::where('member_id', $member->id)
                        ->where('book_id', $book->id)
                        ->where('status', 'pending')
                        ->exists();
                @endphp

                @if($hasPendingRequest)
                    <div class="alert alert-warning">
                        <i class="bi bi-clock"></i> You have a pending request for this book. Please wait for admin approval.
                    </div>
                @elseif($book->isAvailable())
                    <h4 class="text-success mb-3">
                        <i class="bi bi-check-circle-fill"></i> Available
                    </h4>
                    <p class="mb-2">
                        <strong>{{ $book->available_quantity }}</strong> of <strong>{{ $book->total_quantity }}</strong> copies available
                    </p>
                    <form action="{{ route('member.book-requests.store') }}" method="POST" onsubmit="return confirm('Are you sure you want to request this book?');" class="mt-3">
                        @csrf
                        <input type="hidden" name="book_id" value="{{ $book->id }}">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="bi bi-hand-index"></i> Request This Book
                        </button>
                    </form>
                    <p class="text-muted mt-2 small">Your request will be reviewed by an administrator</p>
                @else
                    <h4 class="text-danger mb-3">
                        <i class="bi bi-x-circle-fill"></i> Not Available
                    </h4>
                    <p class="text-muted">All copies are currently borrowed</p>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0">{{ $book->title }}</h4>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th width="30%">Author:</th>
                        <td>{{ $book->author }}</td>
                    </tr>
                    <tr>
                        <th>ISBN:</th>
                        <td>{{ $book->isbn }}</td>
                    </tr>
                    <tr>
                        <th>Category:</th>
                        <td><span class="badge bg-info">{{ $book->category }}</span></td>
                    </tr>
                    @if($book->publisher)
                    <tr>
                        <th>Publisher:</th>
                        <td>{{ $book->publisher }}</td>
                    </tr>
                    @endif
                    @if($book->publication_year)
                    <tr>
                        <th>Publication Year:</th>
                        <td>{{ $book->publication_year }}</td>
                    </tr>
                    @endif
                    <tr>
                        <th>Total Copies:</th>
                        <td>{{ $book->total_quantity }}</td>
                    </tr>
                    <tr>
                        <th>Available Copies:</th>
                        <td>
                            @if($book->available_quantity > 0)
                                <span class="badge bg-success">{{ $book->available_quantity }}</span>
                            @else
                                <span class="badge bg-danger">0</span>
                            @endif
                        </td>
                    </tr>
                </table>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header">
                <h5 class="mb-0">Borrowing Information</h5>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-md-4">
                        <h3 class="text-primary">{{ config('library.loan_period_days') }}</h3>
                        <p class="text-muted mb-0">Days Loan Period</p>
                    </div>
                    <div class="col-md-4">
                        <h3 class="text-warning">${{ config('library.fine_per_day') }}</h3>
                        <p class="text-muted mb-0">Fine Per Day (Overdue)</p>
                    </div>
                    <div class="col-md-4">
                        <h3 class="text-info">{{ config('library.max_books_per_member') }}</h3>
                        <p class="text-muted mb-0">Max Books Per Member</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
