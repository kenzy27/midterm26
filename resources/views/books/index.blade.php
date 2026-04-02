@extends('layouts.app')

@section('content')
    <div class="card">
        <div class="actions" style="justify-content:space-between;">
            <div>
                <h1>Library Catalogue</h1>
                <p class="muted">Title, author, ISBN, and copy count for every book record.</p>
            </div>
            @if(auth()->user()->isAdmin() || auth()->user()->isLibrarian())
                <div><a href="{{ route('books.create') }}" class="button">Add Book</a></div>
            @endif
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Title</th>
                <th>Author</th>
                <th>ISBN</th>
                <th>Copies</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($books as $book)
                <tr>
                    <td>{{ $book->title }}</td>
                    <td>{{ $book->author }}</td>
                    <td>{{ $book->isbn }}</td>
                    <td>
                        {{ $book->copies }}
                        @if($book->copies < 1)
                            <span class="badge">Unavailable</span>
                        @endif
                    </td>
                    <td class="actions">
                        @if(auth()->user()->isMember())
                            <form method="POST" action="{{ route('borrowings.store', $book) }}" class="inline">
                                @csrf
                                <button type="submit">Borrow</button>
                            </form>
                        @endif

                        @if(auth()->user()->isAdmin() || auth()->user()->isLibrarian())
                            <a href="{{ route('books.edit', $book) }}" class="button secondary">Edit</a>
                            <form method="POST" action="{{ route('books.destroy', $book) }}" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="secondary">Delete</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="muted">No books found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="pagination">{{ $books->links() }}</div>
@endsection
