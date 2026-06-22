@php
    $showClientColumn = $showClientColumn ?? (auth()->user()->role === \App\Enums\UserRole::Admin);
    $columnCount = $showClientColumn ? 6 : 5;
@endphp

<table>
    <thead>
        <tr>
            <th>Short URL</th>
            <th>Long URL</th>
            <th>Hits</th>
            @if($showClientColumn)
                <th>Client</th>
            @endif
            <th>Created By</th>
            <th>Created On</th>
        </tr>
    </thead>
    <tbody>
        @forelse($shortUrls as $shortUrl)
            <tr>
                <td>
                    <a href="{{ route('short-urls.redirect', $shortUrl->code) }}">
                        {{ url('/s/'.$shortUrl->code) }}
                    </a>
                </td>
                <td>{{ $shortUrl->long_url }}</td>
                <td>{{ $shortUrl->hits }}</td>
                @if($showClientColumn)
                    <td>{{ $shortUrl->company->name }}</td>
                @endif
                <td>{{ $shortUrl->user->name }}</td>
                <td>{{ $shortUrl->created_at->format('Y-m-d H:i') }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="{{ $columnCount }}">No short URLs found.</td>
            </tr>
        @endforelse
    </tbody>
</table>

@if(method_exists($shortUrls, 'links'))
    <div style="margin-top:12px;">{{ $shortUrls->links() }}</div>
@endif
