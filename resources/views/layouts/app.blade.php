<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sembark URL Shortener')</title>
</head>
<body>
    @auth
        <header>
            <h1>@yield('heading', 'Dashboard')</h1>
            <p>
                Logged in as {{ auth()->user()->name }} ({{ auth()->user()->role->label() }})
                |
                <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit">Logout</button>
                </form>
            </p>
            <nav>
                @if(auth()->user()->isSuperAdmin())
                    <a href="{{ route('clients.index') }}">Clients</a>
                @elseif(auth()->user()->role === \App\Enums\UserRole::Admin)
                    <a href="{{ route('team.index') }}">Team</a>
                @else
                    <a href="{{ route('short-urls.index') }}">Short URLs</a>
                @endif
            </nav>
            <hr>
        </header>
    @endauth

    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    @if($errors->any())
        <ul style="color: red;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    @yield('content')
</body>
</html>
