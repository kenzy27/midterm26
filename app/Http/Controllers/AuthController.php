<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLoginForm(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => [
                'required',
                'string',
                Password::min(8)->mixedCase()->symbols(),
            ],
        ], [
            'password.min' => 'Password must be at least 8 characters and include a capital letter and a special character.',
            'password.mixed' => 'Password must be at least 8 characters and include a capital letter and a special character.',
            'password.symbols' => 'Password must be at least 8 characters and include a capital letter and a special character.',
        ]);

        $user = User::with('role')->where('username', $credentials['username'])->first();

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            return back()
                ->withErrors(['username' => 'invalid username or password'])
                ->onlyInput('username');
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    public function showRegisterForm(): View
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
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

        $memberRole = Role::firstOrCreate(
            ['name' => 'member'],
            ['permissions' => ['browse_books', 'borrow_books', 'view_profile']],
        );

        $user = User::create([
            'name' => $validated['name'],
            'username' => $validated['username'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role_id' => $memberRole->id,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard')->with('status', 'Registration successful.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
