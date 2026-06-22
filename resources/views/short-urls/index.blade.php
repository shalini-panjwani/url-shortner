@extends('layouts.app')

@section('heading', 'Short URLs')

@section('content')
    <div class="actions">
        @if($canCreate)
            <a href="{{ route('short-urls.create') }}" class="btn btn-primary">+ Generate Short URL</a>
        @endif
    </div>

    <div class="panel">
        @include('short-urls.partials.table', [
            'shortUrls' => $shortUrls,
            'showClientColumn' => false,
        ])
    </div>
@endsection
