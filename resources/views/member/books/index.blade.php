@extends('layouts.member')

@section('title', 'Browse Books')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Browse Books</h2>
</div>

<!-- Search Form -->
<div class="card mb-4">
    <div class="card-body">
        <form action="{{ route('member.books.index') }}" method="GET">
            <div class="row g-3">
                <div class="col-md-10">
                    <input type="text" 
                           class="form-control" 
                           name="search" 
                           placeholder="Search by title, author, ISBN, or category..." 
                           value="{{ request('search') }}">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-search"></i> Search
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

@if(request('search'))
    <div class="alert alert-info">
        Showing results for: <strong>{{ request('search') }}</strong>
        <a href="{{ route('member.books.index') }}" class="float-end">Clear Search</a>
    </div>
@endif

<!-- Books Grid -->
<div class="row">
    @forelse($books as $book)
        <div class="col-md-4 mb-4">
            <div class="card h-100" style="cursor: pointer;" onclick="window.location='{{ route('member.books.show', $book) }}'">
                @if($book->cover_image)
                    <img src="{{ asset('storage/'.$book->cover_image) }}" class="card-img-top" alt="{{ $book->title }}" style="height: 250px; object-fit: cover;">
                @else
                    <div class="card-img-top bg-secondary d-flex align-items-center justify-content-center" style="height: 250px;">
                        <i class="bi bi-book" style="font-size: 4rem; color: white;"></i>
                    </div>
                @endif
                
                <div class="card-body">
                    <h5 class="card-title">{{ $book->title }}</h5>
                    <p class="card-text">
                        <strong>Author:</strong> {{ $book->author }}<br>
                        <strong>Category:</strong> <span class="badge bg-info">{{ $book->category }}</span><br>
                        <strong>ISBN:</strong> {{ $book->isbn }}<br>
                        <strong>Publisher:</strong> {{ $book->publisher }}<br>
                        <strong>Year:</strong> {{ $book->publication_year }}
                    </p>
                </div>
                
                <div class="card-footer">
                    @if($book->isAvailable())
                        <span class="badge bg-success">
                            <i class="bi bi-check-circle"></i> Available ({{ $book->available_quantity }}/{{ $book->total_quantity }})
                        </span>
                    @else
                        <span class="badge bg-danger">
                            <i class="bi bi-x-circle"></i> Not Available
                        </span>
                    @endif
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="alert alert-warning text-center">
                <i class="bi bi-exclamation-triangle"></i> 
                @if(request('search'))
                    No books found matching your search.
                @else
                    No books available in the library.
                @endif
            </div>
        </div>
    @endforelse
</div>

<!-- Pagination -->
<div class="d-flex justify-content-center">
    {{ $books->links() }}
</div>
@endsection
