@extends('layouts.app')

@section('heading', 'Team Dashboard')

@section('content')
    <div class="actions">
        <a href="{{ route('short-urls.create') }}" class="btn btn-primary">+ Generate Short URL</a>
        <a href="{{ route('team.create') }}" class="btn">Invite Team Member</a>
    </div>

    <div class="panel">
        <h2>Team Members</h2>
        <table>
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
    </div>

    <div class="panel">
        <h2>Short URLs</h2>
        @include('short-urls.partials.table', [
            'shortUrls' => $companyShortUrls,
            'showClientColumn' => false,
        ])
    </div>
@endsection
