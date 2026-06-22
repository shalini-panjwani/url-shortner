@extends('layouts.app')

@section('heading', 'Clients')

@section('content')
    <div class="actions">
        <a href="{{ route('clients.create') }}" class="btn btn-primary">Invite New Client</a>
    </div>

    <div class="panel">
        <h2>All Clients</h2>
        <table>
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
    </div>

    <div class="panel">
        <h2>All Short URLs</h2>
        @include('short-urls.partials.table', [
            'shortUrls' => $shortUrls,
            'showClientColumn' => true,
        ])
    </div>
@endsection
