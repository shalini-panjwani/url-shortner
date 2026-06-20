@extends('layouts.app')

@section('heading', 'Invite New Client')

@section('content')
    <p><a href="{{ route('clients.index') }}">&larr; Back to Clients</a></p>

    <p>The invited user will be created as <strong>Admin</strong> for the new company.</p>

    <form method="POST" action="{{ route('clients.store') }}">
        @csrf

        <div>
            <label for="company_name">Company Name</label><br>
            <input type="text" id="company_name" name="company_name" value="{{ old('company_name') }}" required>
        </div>
        <br>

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

        <button type="submit">Send Invitation</button>
    </form>
@endsection
