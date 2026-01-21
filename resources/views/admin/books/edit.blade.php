@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Edit Book</h2>
        <a href="{{ route('admin.books.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Back to Books
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.books.update', $book->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
                        <input type="text" 
                               class="form-control @error('title') is-invalid @enderror" 
                               id="title" 
                               name="title" 
                               value="{{ old('title', $book->title) }}" 
                               required>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="author" class="form-label">Author <span class="text-danger">*</span></label>
                        <input type="text" 
                               class="form-control @error('author') is-invalid @enderror" 
                               id="author" 
                               name="author" 
                               value="{{ old('author', $book->author) }}" 
                               required>
                        @error('author')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="isbn" class="form-label">ISBN <span class="text-danger">*</span></label>
                        <input type="text" 
                               class="form-control @error('isbn') is-invalid @enderror" 
                               id="isbn" 
                               name="isbn" 
                               value="{{ old('isbn', $book->isbn) }}" 
                               required>
                        @error('isbn')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="publisher" class="form-label">Publisher</label>
                        <input type="text" 
                               class="form-control @error('publisher') is-invalid @enderror" 
                               id="publisher" 
                               name="publisher" 
                               value="{{ old('publisher', $book->publisher) }}">
                        @error('publisher')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="category" class="form-label">Category <span class="text-danger">*</span></label>
                        <input type="text" 
                               class="form-control @error('category') is-invalid @enderror" 
                               id="category" 
                               name="category" 
                               value="{{ old('category', $book->category) }}" 
                               required>
                        @error('category')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="publication_year" class="form-label">Publication Year</label>
                        <input type="number" 
                               class="form-control @error('publication_year') is-invalid @enderror" 
                               id="publication_year" 
                               name="publication_year" 
                               value="{{ old('publication_year', $book->publication_year) }}" 
                               min="1800" 
                               max="{{ date('Y') }}">
                        @error('publication_year')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="total_quantity" class="form-label">Total Quantity <span class="text-danger">*</span></label>
                        <input type="number" 
                               class="form-control @error('total_quantity') is-invalid @enderror" 
                               id="total_quantity" 
                               name="total_quantity" 
                               value="{{ old('total_quantity', $book->total_quantity) }}" 
                               min="1" 
                               required>
                        @error('total_quantity')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Current available: {{ $book->available_quantity }}</small>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="cover_image" class="form-label">Cover Image</label>
                        <input type="file" 
                               class="form-control @error('cover_image') is-invalid @enderror" 
                               id="cover_image" 
                               name="cover_image"
                               accept="image/*">
                        @error('cover_image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        @if($book->cover_image)
                            <div class="mt-2">
                                <small class="text-muted d-block mb-1">Current cover:</small>
                                <img src="{{ asset('storage/'.$book->cover_image) }}" 
                                     alt="{{ $book->title }}" 
                                     style="max-width: 200px; max-height: 250px; border-radius: 4px; border: 1px solid #ddd;">
                            </div>
                        @endif
                    </div>
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea class="form-control @error('description') is-invalid @enderror" 
                              id="description" 
                              name="description" 
                              rows="4">{{ old('description', $book->description) }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.books.index') }}" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">Update Book</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
