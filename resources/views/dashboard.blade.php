@extends('layouts.app')

@section('content')
    <div class="card">
        <h1>Dashboard</h1>
        <p class="muted">Secure, role-based online library management for admins, librarians, and members.</p>
    </div>

    <div class="stats">
        <div class="stat">Books<strong>{{ $stats['books'] }}</strong></div>
        <div class="stat">Members<strong>{{ $stats['members'] }}</strong></div>
        <div class="stat">Active Borrows<strong>{{ $stats['borrowed'] }}</strong></div>
        <div class="stat">Roles<strong>{{ $stats['roles'] }}</strong></div>
    </div>

    <div class="grid grid-2" style="margin-top:20px;">
        <div class="card">
            <h2>Recent Books</h2>
            @forelse($recentBooks as $book)
                <p><strong>{{ $book->title }}</strong><br><span class="muted">{{ $book->author }} | Copies: {{ $book->copies }}</span></p>
            @empty
                <p class="muted">No books available.</p>
            @endforelse
        </div>

        <div class="card">
            <h2>Recent Borrowing Activity</h2>
            @forelse($recentBorrowings as $borrowing)
                <p><strong>{{ $borrowing->book->title }}</strong><br><span class="muted">{{ $borrowing->user->name }} borrowed on {{ $borrowing->borrowed_at->format('Y-m-d') }}</span></p>
            @empty
                <p class="muted">No borrowing activity yet.</p>
            @endforelse
        </div>
    </div>
@endsection
