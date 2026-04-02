@extends('layouts.app')

@section('content')
    <div class="card">
        <h1>Create Librarian Account</h1>
        <p class="muted">Only admins can add librarian accounts from the system interface.</p>

        <form method="POST" action="{{ route('librarians.store') }}">
            @csrf

            <div class="flash" style="background:#f8f1e6;border-color:#d8c8ac;color:#6c5b45;">
                Password must be at least 8 characters and include a capital letter and a special character.
            </div>

            <div class="field">
                <label for="name">Full Name</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" required>
                @error('name') <div class="error-text">{{ $message }}</div> @enderror
            </div>

            <div class="field">
                <label for="username">Username</label>
                <input id="username" name="username" type="text" value="{{ old('username') }}" required>
                @error('username') <div class="error-text">{{ $message }}</div> @enderror
            </div>

            <div class="field">
                <label for="email">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required>
                @error('email') <div class="error-text">{{ $message }}</div> @enderror
            </div>

            <div class="field">
                <label for="password">Password</label>
                <input id="password" name="password" type="password" required>
                @error('password') <div class="error-text">{{ $message }}</div> @enderror
            </div>

            <div class="field">
                <label for="password_confirmation">Confirm Password</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required>
            </div>

            <button type="submit">Create Librarian</button>
        </form>
    </div>
@endsection
