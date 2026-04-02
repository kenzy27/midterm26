<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Role;
use App\Models\User;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $user = auth()->user();

        return view('dashboard', [
            'user' => $user,
            'stats' => [
                'books' => Book::count(),
                'members' => User::members()->count(),
                'borrowed' => Borrowing::whereNull('returned_at')->count(),
                'roles' => Role::count(),
            ],
            'recentBooks' => Book::latest()->take(5)->get(),
            'recentBorrowings' => Borrowing::with(['book', 'user'])->latest()->take(5)->get(),
        ]);
    }
}
