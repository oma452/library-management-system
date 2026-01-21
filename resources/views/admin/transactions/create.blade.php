@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Issue Book</h2>
        <a href="{{ route('admin.transactions.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Back to Transactions
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.transactions.store') }}" method="POST">
                @csrf

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="member_id" class="form-label">Member <span class="text-danger">*</span></label>
                        <select class="form-select @error('member_id') is-invalid @enderror" 
                                id="member_id" 
                                name="member_id" 
                                required>
                            <option value="">Select Member</option>
                            @foreach($members as $member)
                                @php
                                    $hasUnpaidFines = $member->unpaidFines()->exists();
                                    $hasOverdueBooks = $member->transactions()
                                        ->where('status', 'issued')
                                        ->where('due_date', '<', now())
                                        ->exists();
                                    $canBorrow = $member->canBorrow();
                                @endphp
                                <option value="{{ $member->id }}" 
                                        {{ old('member_id') == $member->id ? 'selected' : '' }}
                                        {{ !$canBorrow ? 'disabled' : '' }}>
                                    {{ $member->member_id }} - {{ $member->user->name }} ({{ $member->user->email }})
                                    @if($hasOverdueBooks)
                                        🔴 HAS OVERDUE BOOKS
                                    @elseif($hasUnpaidFines)
                                        ⚠️ HAS UNPAID FINES
                                    @elseif($member->status !== 'active')
                                        [{{ strtoupper($member->status) }}]
                                    @endif
                                </option>
                            @endforeach
                        </select>
                        @error('member_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Search by membership ID or name</small>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="book_id" class="form-label">Book <span class="text-danger">*</span></label>
                        <select class="form-select @error('book_id') is-invalid @enderror" 
                                id="book_id" 
                                name="book_id" 
                                required>
                            <option value="">Select Book</option>
                            @foreach($books as $book)
                                <option value="{{ $book->id }}" 
                                        {{ old('book_id') == $book->id ? 'selected' : '' }}
                                        {{ $book->available_quantity == 0 ? 'disabled' : '' }}>
                                    {{ $book->title }} - {{ $book->author }} 
                                    (Available: {{ $book->available_quantity }})
                                </option>
                            @endforeach
                        </select>
                        @error('book_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Only books with available copies are shown</small>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="issue_date" class="form-label">Issue Date <span class="text-danger">*</span></label>
                        <input type="date" 
                               class="form-control @error('issue_date') is-invalid @enderror" 
                               id="issue_date" 
                               name="issue_date" 
                               value="{{ old('issue_date', date('Y-m-d')) }}" 
                               required>
                        @error('issue_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="due_date" class="form-label">Due Date <span class="text-danger">*</span></label>
                        <input type="date" 
                               class="form-control @error('due_date') is-invalid @enderror" 
                               id="due_date" 
                               name="due_date" 
                               value="{{ old('due_date', date('Y-m-d', strtotime('+14 days'))) }}" 
                               required>
                        @error('due_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Default: 14 days from issue date</small>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="notes" class="form-label">Notes</label>
                    <textarea class="form-control @error('notes') is-invalid @enderror" 
                              id="notes" 
                              name="notes" 
                              rows="3">{{ old('notes') }}</textarea>
                    @error('notes')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <small class="text-muted">Optional notes about this transaction</small>
                </div>

                <div class="alert alert-info">
                    <i class="bi bi-info-circle"></i>
                    <strong>Note:</strong> Make sure the member's status is active and the book has available copies before issuing.
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.transactions.index') }}" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">Issue Book</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Auto-calculate due date when issue date changes
    document.getElementById('issue_date').addEventListener('change', function() {
        const issueDate = new Date(this.value);
        const dueDate = new Date(issueDate);
        dueDate.setDate(dueDate.getDate() + 14);
        
        const dueDateInput = document.getElementById('due_date');
        if (!dueDateInput.value || confirm('Update due date to 14 days from issue date?')) {
            dueDateInput.value = dueDate.toISOString().split('T')[0];
        }
    });
</script>
@endpush
@endsection
