@extends('layouts.app')

@section('heading', 'Short URLs')

@section('content')
    @if($canCreate)
        <p><a href="{{ route('short-urls.create') }}">Generate Short URL</a></p>
    @endif

    @include('short-urls.partials.table', ['shortUrls' => $shortUrls])
@endsection
