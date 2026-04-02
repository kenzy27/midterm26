@extends('layouts.app')

@section('content')
    <h1>Login</h1>
    <p class="muted">Use your username and password to access the library system.</p>

    <form method="POST" action="{{ route('login.submit') }}">
        @csrf

        <div class="flash" style="background:#f8f1e6;border-color:#d8c8ac;color:#6c5b45;">
            Password must be at least 8 characters and include a capital letter and a special character.
        </div>

        <div class="field">
            <label for="username">Username</label>
            <input id="username" name="username" type="text" value="{{ old('username') }}" required autofocus>
            @error('username')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div class="field">
            <label for="password">Password</label>
            <input id="password" name="password" type="password" required>
            @error('password')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div class="field">
            <label>
                <input type="checkbox" name="remember" value="1" style="width:auto;">
                Remember me
            </label>
        </div>

        <button type="submit">Login</button>
        <a href="{{ route('register') }}" class="button secondary">Create member account</a>
    </form>
@endsection
