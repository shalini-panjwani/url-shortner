@extends('layouts.app')

@section('heading', 'Generate Short URL')

@section('content')
    <p><a href="{{ route('short-urls.index') }}">&larr; Back to Short URLs</a></p>

    <form method="POST" action="{{ route('short-urls.store') }}">
        @csrf

        <div>
            <label for="long_url">Long URL</label><br>
            <input type="url" id="long_url" name="long_url" value="{{ old('long_url') }}" required style="width: 400px;">
        </div>
        <br>

        <button type="submit">Generate</button>
    </form>
@endsection
