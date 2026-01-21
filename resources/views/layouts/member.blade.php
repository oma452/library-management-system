@extends('layouts.app')

@section('sidebar')
<nav class="col-md-3 col-lg-2 d-md-block sidebar">
    <div class="position-sticky">
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('member.dashboard') ? 'active' : '' }}" href="{{ route('member.dashboard') }}">
                    <i class="bi bi-house-door"></i> Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('member.books.*') ? 'active' : '' }}" href="{{ route('member.books.index') }}">
                    <i class="bi bi-search"></i> Search Books
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('member.transactions.current') ? 'active' : '' }}" href="{{ route('member.transactions.current') }}">
                    <i class="bi bi-bookmark"></i> Current Loans
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('member.transactions.index') ? 'active' : '' }}" href="{{ route('member.transactions.index') }}">
                    <i class="bi bi-clock-history"></i> Borrowing History
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('member.profile.*') ? 'active' : '' }}" href="{{ route('member.profile.show') }}">
                    <i class="bi bi-person"></i> My Profile
                </a>
            </li>
        </ul>
    </div>
</nav>
@endsection
