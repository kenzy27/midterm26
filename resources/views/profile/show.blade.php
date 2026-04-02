@extends('layouts.app')

@section('content')
    <div class="card">
        <h1>My Profile</h1>
        <p><strong>Name:</strong> {{ $user->name }}</p>
        <p><strong>Username:</strong> {{ $user->username }}</p>
        <p><strong>Email:</strong> {{ $user->email }}</p>
        <p><strong>Role:</strong> {{ ucfirst($user->role?->name ?? 'none') }}</p>
    </div>

    <div class="grid grid-2">
        <div class="card">
            <h2>Borrowing Status</h2>
            <p><strong>Borrowing Limit:</strong> {{ \App\Models\User::BORROW_LIMIT }}</p>
            <p><strong>Currently Borrowed:</strong> {{ $activeCount }}</p>
            <p><strong>Remaining:</strong> {{ $remainingLimit }}</p>
        </div>

        <div class="card">
            <h2>Active Borrowed Books</h2>
            @forelse($user->activeBorrowings as $borrowing)
                <p><strong>{{ $borrowing->book->title }}</strong><br><span class="muted">Due {{ $borrowing->due_at->format('Y-m-d') }}</span></p>
            @empty
                <p class="muted">No active borrowed books.</p>
            @endforelse
        </div>
    </div>
@endsection
