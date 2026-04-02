@extends('layouts.app')

@section('content')
    <div class="card">
        <h1>My Borrowed Books</h1>
        <p class="muted">All books borrowed by the current logged-in member account.</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Book</th>
                <th>Borrowed At</th>
                <th>Due At</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($borrowings as $borrowing)
                <tr>
                    <td>{{ $borrowing->book->title }}</td>
                    <td>{{ $borrowing->borrowed_at->format('Y-m-d') }}</td>
                    <td>{{ $borrowing->due_at->format('Y-m-d') }}</td>
                    <td>
                        @if($borrowing->returned_at)
                            Returned
                        @else
                            <span class="badge">Active</span>
                        @endif
                    </td>
                    <td>
                        @if(! $borrowing->returned_at)
                            <form method="POST" action="{{ route('borrowings.destroy', $borrowing) }}" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="secondary">Return</button>
                            </form>
                        @else
                            <span class="muted">Completed</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="muted">No borrowed books yet.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="pagination">{{ $borrowings->links() }}</div>
@endsection
