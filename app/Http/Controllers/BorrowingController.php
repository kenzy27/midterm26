<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class BorrowingController extends Controller
{
    public function store(Book $book): RedirectResponse
    {
        /** @var User $user */
        $user = auth()->user();

        if ($user->activeBorrowings()->count() >= User::BORROW_LIMIT) {
            return redirect()->route('profile.show')->with('error', 'You have reached your borrowing limit.');
        }

        $result = DB::transaction(function () use ($book, $user) {
            $lockedBook = Book::whereKey($book->id)->lockForUpdate()->firstOrFail();

            if ($lockedBook->copies < 1) {
                return false;
            }

            Borrowing::create([
                'user_id' => $user->id,
                'book_id' => $lockedBook->id,
                'borrowed_at' => now(),
                'due_at' => now()->addDays(14),
            ]);

            $lockedBook->decrement('copies');

            return true;
        });

        if (! $result) {
            return redirect()->route('books.index')->with('error', 'Book Currently Unavailable');
        }

        return redirect()->route('borrowings.index')->with('status', 'Borrow request completed successfully.');
    }

    public function index(): View
    {
        return view('borrowings.index', [
            'borrowings' => Borrowing::with('book')
                ->where('user_id', auth()->id())
                ->latest()
                ->paginate(10),
        ]);
    }

    public function destroy(Borrowing $borrowing): RedirectResponse
    {
        /** @var User $user */
        $user = auth()->user();

        if ($borrowing->user_id !== $user->id) {
            abort(403);
        }

        if ($borrowing->returned_at) {
            return redirect()->route('borrowings.index')->with('error', 'This borrowing has already been returned.');
        }

        DB::transaction(function () use ($borrowing) {
            $lockedBorrowing = Borrowing::with('book')->whereKey($borrowing->id)->lockForUpdate()->firstOrFail();

            if ($lockedBorrowing->returned_at) {
                return;
            }

            $lockedBorrowing->update([
                'returned_at' => now(),
            ]);

            $lockedBorrowing->book()->increment('copies');
        });

        return redirect()->route('borrowings.index')->with('status', 'Book returned successfully.');
    }
}
