@extends('layouts.app')

@section('heading', 'Invite Team Member')

@section('content')
    <div class="actions">
        <a href="{{ route('team.index') }}" class="btn">&larr; Back to Team</a>
    </div>

    <div class="panel">
        <p class="form-note">Select whether the invited user should be an <strong>Admin</strong> or <strong>Member</strong>.</p>

        <form method="POST" action="{{ route('team.store') }}">
            @csrf

            <div class="form-group">
                <label for="name">Name</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required>
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required>
            </div>

            <div class="form-group">
                <label for="role">Role</label>
                <select id="role" name="role" required>
                    @foreach($roles as $role)
                        <option value="{{ $role->value }}" @selected(old('role', 'member') === $role->value)>
                            {{ $role->label() }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>

            <div class="form-group">
                <label for="password_confirmation">Confirm Password</label>
                <input type="password" id="password_confirmation" name="password_confirmation" required>
            </div>

            <button type="submit" class="btn btn-primary">Send Invitation</button>
        </form>
    </div>
@endsection
