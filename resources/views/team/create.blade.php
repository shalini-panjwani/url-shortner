@extends('layouts.app')

@section('heading', 'Invite Team Member')

@section('content')
    <p><a href="{{ route('team.index') }}">&larr; Back to Team</a></p>

    <form method="POST" action="{{ route('team.store') }}">
        @csrf

        <div>
            <label for="name">Name</label><br>
            <input type="text" id="name" name="name" value="{{ old('name') }}" required>
        </div>
        <br>

        <div>
            <label for="email">Email</label><br>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required>
        </div>
        <br>

        <div>
            <label for="role">Role</label><br>
            <select id="role" name="role" required>
                <option value="member" @selected(old('role', 'member') === 'member')>Member</option>
            </select>
        </div>
        <br>

        <button type="submit">Send Invitation</button>
    </form>
@endsection
