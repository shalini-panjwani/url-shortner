@extends('layouts.app')

@section('heading', 'Generate Short URL')

@section('content')
    <div class="actions">
        <a href="{{ route('short-urls.index') }}" class="btn">&larr; Back to Short URLs</a>
    </div>

    <div class="panel">
        <form method="POST" action="{{ route('short-urls.store') }}">
            @csrf

            <div class="form-group">
                <label for="long_url">Long URL</label>
                <input type="url" id="long_url" name="long_url" value="{{ old('long_url') }}" placeholder="https://example.com/page" required>
            </div>

            <button type="submit" class="btn btn-primary">Generate</button>
        </form>
    </div>
@endsection
