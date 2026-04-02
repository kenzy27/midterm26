@extends('layouts.app')

@section('content')
    <div class="card">
        <h1>Registered Members</h1>
        <p class="muted">Visible to admins and librarians only.</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Username</th>
                <th>Email</th>
                <th>Role</th>
            </tr>
        </thead>
        <tbody>
            @forelse($members as $member)
                <tr>
                    <td>{{ $member->name }}</td>
                    <td>{{ $member->username }}</td>
                    <td>{{ $member->email }}</td>
                    <td><span class="badge">{{ $member->role?->name }}</span></td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="muted">No members registered yet.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="pagination">{{ $members->links() }}</div>
@endsection
