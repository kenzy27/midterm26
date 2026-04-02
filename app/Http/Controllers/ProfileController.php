<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function show(): View
    {
        /** @var User $user */
        $user = auth()->user()->load(['role', 'activeBorrowings.book']);
        $activeCount = $user->activeBorrowings->count();

        return view('profile.show', [
            'user' => $user,
            'activeCount' => $activeCount,
            'remainingLimit' => max(User::BORROW_LIMIT - $activeCount, 0),
        ]);
    }
}
