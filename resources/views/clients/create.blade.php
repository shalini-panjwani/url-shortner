@extends('layouts.app')

@section('heading', 'Invite New Client')

@section('content')
    <div class="actions">
        <a href="{{ route('clients.index') }}" class="btn">&larr; Back to Clients</a>
    </div>

    <div class="panel">
        <p class="form-note">The invited user will be created as <strong>Admin</strong> for the new company.</p>

        <form method="POST" action="{{ route('clients.store') }}">
            @csrf

            <div class="form-group">
                <label for="company_name">Company Name</label>
                <input type="text" id="company_name" name="company_name" value="{{ old('company_name') }}" required>
            </div>

            <div class="form-group">
                <label for="name">Name</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required>
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required>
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
