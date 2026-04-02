@extends('layouts.app')

@section('content')
    <h1>Register</h1>
    <p class="muted">Every new registration is automatically assigned the member role.</p>

    <form method="POST" action="{{ route('register.submit') }}">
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

        <button type="submit">Register</button>
        <a href="{{ route('login') }}" class="button secondary">Back to login</a>
    </form>
@endsection
