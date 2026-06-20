@extends('layouts.app')

@section('heading', 'Clients')

@section('content')
    <p>
        <a href="{{ route('clients.create') }}">Invite New Client</a>
    </p>

    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>Client Name</th>
                <th>Users</th>
                <th>Total Generated URLs</th>
                <th>Total URL Hits</th>
            </tr>
        </thead>
        <tbody>
            @forelse($clients as $client)
                <tr>
                    <td>{{ $client->name }}</td>
                    <td>{{ $client->users_count }}</td>
                    <td>{{ $client->short_urls_count }}</td>
                    <td>{{ $client->short_urls_sum_hits ?? 0 }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">No clients yet.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
