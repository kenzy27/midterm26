<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'WebSecTest') }}</title>
    <style>
        :root {
            --bg: #f4efe6;
            --panel: #fffdf8;
            --line: #d8c8ac;
            --text: #2d2418;
            --muted: #6c5b45;
            --brand: #8a5a20;
            --brand-dark: #5a3712;
            --danger: #9f2d2d;
            --success: #23643a;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: Georgia, "Times New Roman", serif;
            background: linear-gradient(180deg, #f6f1e8 0%, #ede2cf 100%);
            color: var(--text);
        }
        a { color: inherit; text-decoration: none; }
        .shell { max-width: 1120px; margin: 0 auto; padding: 24px; }
        .topbar, .card, table, .auth-panel { background: var(--panel); border: 1px solid var(--line); border-radius: 18px; box-shadow: 0 12px 30px rgba(77, 51, 18, 0.08); }
        .topbar {
            display: flex; justify-content: space-between; gap: 16px; align-items: center;
            padding: 18px 22px; margin-bottom: 24px;
        }
        .brand { font-size: 1.2rem; font-weight: 700; letter-spacing: 0.04em; }
        .nav { display: flex; gap: 12px; flex-wrap: wrap; align-items: center; }
        .nav a, button, .button {
            border: 1px solid var(--brand);
            background: var(--brand);
            color: #fff8ef;
            padding: 10px 14px;
            border-radius: 12px;
            cursor: pointer;
            font: inherit;
        }
        .nav a.secondary, .button.secondary, button.secondary {
            background: transparent;
            color: var(--brand-dark);
        }
        .card, .auth-panel { padding: 22px; margin-bottom: 20px; }
        .grid { display: grid; gap: 20px; }
        .grid-2 { grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); }
        .stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 16px; }
        .stat { padding: 18px; border-radius: 16px; background: #fbf7f0; border: 1px solid var(--line); }
        .stat strong { display: block; font-size: 1.8rem; margin-top: 10px; }
        .muted { color: var(--muted); }
        .flash { padding: 14px 16px; border-radius: 12px; margin-bottom: 18px; border: 1px solid; }
        .flash.success { color: var(--success); background: #eef9f1; border-color: #abd3b7; }
        .flash.error { color: var(--danger); background: #fff1f1; border-color: #e0b3b3; }
        .field { margin-bottom: 16px; }
        label { display: block; font-weight: 700; margin-bottom: 6px; }
        input {
            width: 100%;
            padding: 12px 14px;
            border-radius: 12px;
            border: 1px solid var(--line);
            background: #fff;
            font: inherit;
        }
        .error-text { color: var(--danger); font-size: 0.92rem; margin-top: 6px; }
        table { width: 100%; border-collapse: collapse; overflow: hidden; }
        th, td { text-align: left; padding: 14px; border-bottom: 1px solid #eadfcf; }
        th { background: #f8f1e6; }
        .badge {
            display: inline-block; padding: 6px 10px; border-radius: 999px;
            background: #f3e3c8; color: var(--brand-dark); font-size: 0.9rem;
        }
        .actions { display: flex; gap: 10px; flex-wrap: wrap; }
        .auth-wrap { min-height: 100vh; display: grid; place-items: center; padding: 24px; }
        .auth-panel { width: min(520px, 100%); }
        .auth-panel h1 { margin-top: 0; }
        .inline { display: inline; }
        .pagination { margin-top: 16px; }
    </style>
</head>
<body>
    @auth
        <div class="shell">
            <div class="topbar">
                <div>
                    <div class="brand">Online Library Management System</div>
                    <div class="muted">Signed in as {{ auth()->user()->name }} ({{ auth()->user()->role?->name ?? 'no role' }})</div>
                </div>
                <div class="nav">
                    <a class="secondary" href="{{ route('dashboard') }}">Dashboard</a>
                    <a class="secondary" href="{{ route('books.index') }}">Books</a>
                    <a class="secondary" href="{{ route('profile.show') }}">Profile</a>
                    @if(auth()->user()->isMember())
                        <a class="secondary" href="{{ route('borrowings.index') }}">My Borrowings</a>
                    @endif
                    @if(auth()->user()->isAdmin() || auth()->user()->isLibrarian())
                        <a class="secondary" href="{{ route('members.index') }}">Members</a>
                    @endif
                    @if(auth()->user()->isAdmin())
                        <a class="secondary" href="{{ route('roles.index') }}">Roles</a>
                        <a class="secondary" href="{{ route('librarians.create') }}">Add Librarian</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit">Logout</button>
                    </form>
                </div>
            </div>

            @if(session('status'))
                <div class="flash success">{{ session('status') }}</div>
            @endif

            @if(session('error'))
                <div class="flash error">{{ session('error') }}</div>
            @endif

            @yield('content')
        </div>
    @else
        <div class="auth-wrap">
            <div class="auth-panel">
                @yield('content')
            </div>
        </div>
    @endauth
</body>
</html>
