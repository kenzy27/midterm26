@extends('layouts.app')

@section('content')
    <div class="card">
        <h1>Roles and Permissions</h1>
        <p class="muted">Admin-only visibility for all defined roles in the system.</p>
    </div>

    <div class="grid grid-2">
        @foreach($roles as $role)
            <div class="card">
                <h2>{{ ucfirst($role->name) }}</h2>
                <div class="actions">
                    @foreach($role->permissions as $permission)
                        <span class="badge">{{ $permission }}</span>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
@endsection
