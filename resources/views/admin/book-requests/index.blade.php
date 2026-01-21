@extends('layouts.admin')

@section('title', 'Book Requests')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Book Requests</h2>
</div>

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

<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Pending Requests</h5>
    </div>
    <div class="card-body">
        @if($requests->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Request ID</th>
                        <th>Member</th>
                        <th>Book</th>
                        <th>Requested On</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($requests as $request)
                    <tr>
                        <td>#{{ $request->id }}</td>
                        <td>
                            <a href="{{ route('admin.members.show', $request->member) }}">
                                {{ $request->member->user->name }}
                            </a>
                            <br>
                            <small class="text-muted">{{ $request->member->member_id }}</small>
                        </td>
                        <td>
                            <strong>{{ $request->book->title }}</strong>
                            <br>
                            <small class="text-muted">by {{ $request->book->author }}</small>
                            <br>
                            <small>
                                <span class="badge bg-{{ $request->book->available_quantity > 0 ? 'success' : 'danger' }}">
                                    {{ $request->book->available_quantity }} / {{ $request->book->total_quantity }} Available
                                </span>
                            </small>
                        </td>
                        <td>
                            {{ $request->created_at->format('M d, Y') }}
                            <br>
                            <small class="text-muted">{{ $request->created_at->diffForHumans() }}</small>
                        </td>
                        <td>
                            <div class="btn-group" role="group">
                                <form action="{{ route('admin.book-requests.process', $request) }}" method="POST" class="d-inline">
                                    @csrf
                                    <input type="hidden" name="action" value="approve">
                                    <button type="submit" 
                                            class="btn btn-sm btn-success" 
                                            onclick="return confirm('Approve this request and issue the book to {{ $request->member->user->name }}?')"
                                            {{ !$request->book->isAvailable() || !$request->member->canBorrow() ? 'disabled' : '' }}>
                                        <i class="bi bi-check-circle"></i> Approve
                                    </button>
                                </form>
                                
                                <form action="{{ route('admin.book-requests.process', $request) }}" method="POST" class="d-inline">
                                    @csrf
                                    <input type="hidden" name="action" value="deny">
                                    <button type="submit" 
                                            class="btn btn-sm btn-danger" 
                                            onclick="return confirm('Deny this book request?')">
                                        <i class="bi bi-x-circle"></i> Deny
                                    </button>
                                </form>
                            </div>
                            
                            @if(!$request->book->isAvailable())
                                <div class="text-danger small mt-1">
                                    <i class="bi bi-exclamation-triangle"></i> Book not available
                                </div>
                            @endif
                            
                            @if(!$request->member->canBorrow())
                                <div class="text-danger small mt-1">
                                    <i class="bi bi-exclamation-triangle"></i> Member cannot borrow
                                    @if($request->member->status !== 'active')
                                        (Status: {{ $request->member->status }})
                                    @elseif($request->member->unpaidFines()->exists())
                                        (Has unpaid fines)
                                    @elseif($request->member->overdueLoans()->exists())
                                        (Has overdue books)
                                    @endif
                                </div>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $requests->links() }}
        </div>
        @else
        <div class="text-center py-4">
            <i class="bi bi-inbox text-muted" style="font-size: 3rem;"></i>
            <p class="text-muted mt-2">No pending book requests</p>
        </div>
        @endif
    </div>
</div>
@endsection
