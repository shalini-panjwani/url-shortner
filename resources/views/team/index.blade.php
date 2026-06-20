@extends('layouts.app')

@section('heading', 'Team Dashboard')

@section('content')
    <p>
        <a href="{{ route('team.create') }}">Invite Team Member</a>
    </p>

    <h2>Team Members</h2>
    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Total Generated URLs</th>
                <th>Total URL Hits</th>
            </tr>
        </thead>
        <tbody>
            @foreach($members as $member)
                <tr>
                    <td>{{ $member['user']->name }}</td>
                    <td>{{ $member['user']->email }}</td>
                    <td>{{ $member['user']->role->label() }}</td>
                    <td>{{ $member['total_urls'] }}</td>
                    <td>{{ $member['total_hits'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <h2>Short URLs (outside your company)</h2>
    @include('short-urls.partials.table', ['shortUrls' => $shortUrls])
@endsection
