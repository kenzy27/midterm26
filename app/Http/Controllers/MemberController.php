<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class MemberController extends Controller
{
    public function index(): View
    {
        return view('members.index', [
            'members' => User::with('role')->members()->orderBy('name')->paginate(10),
        ]);
    }

    public function createLibrarian(): View
    {
        return view('members.create');
    }

    public function storeLibrarian(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', 'unique:users,username'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => [
                'required',
                'confirmed',
                Password::min(8)->mixedCase()->symbols(),
            ],
        ], [
            'password.min' => 'Password must be at least 8 characters and include a capital letter and a special character.',
            'password.mixed' => 'Password must be at least 8 characters and include a capital letter and a special character.',
            'password.symbols' => 'Password must be at least 8 characters and include a capital letter and a special character.',
        ]);

        $librarianRole = Role::firstOrCreate(
            ['name' => 'librarian'],
            ['permissions' => ['view_members', 'manage_books']],
        );

        User::create([
            'name' => $validated['name'],
            'username' => $validated['username'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role_id' => $librarianRole->id,
        ]);

        return redirect()->route('members.index')->with('status', 'Librarian account created successfully.');
    }
}
