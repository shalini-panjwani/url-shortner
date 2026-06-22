<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sembark URL Shortener')</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 14px;
            color: #222;
            background: #f4f4f4;
        }
        a { color: #1a5fb4; }
        .topbar {
            background: #2c3e50;
            color: #fff;
            padding: 12px 0;
        }
        .topbar a { color: #fff; text-decoration: none; }
        .topbar a:hover { text-decoration: underline; }
        .container {
            max-width: 1000px;
            margin: 0 auto;
            padding: 0 16px;
        }
        .topbar-inner {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }
        .brand { font-weight: bold; font-size: 16px; }
        .nav-links a { margin-left: 14px; }
        .user-info { font-size: 13px; color: #ddd; }
        .main {
            max-width: 1000px;
            margin: 24px auto;
            padding: 0 16px 40px;
        }
        .page-title {
            margin: 0 0 16px;
            font-size: 22px;
        }
        .actions {
            margin-bottom: 20px;
        }
        .btn {
            display: inline-block;
            padding: 8px 14px;
            border: 1px solid #ccc;
            background: #fff;
            color: #222;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
            border-radius: 3px;
        }
        .btn:hover { background: #f0f0f0; }
        .btn-primary {
            background: #1a5fb4;
            border-color: #1a5fb4;
            color: #fff;
        }
        .btn-primary:hover { background: #144a8c; }
        .panel {
            background: #fff;
            border: 1px solid #ddd;
            padding: 16px;
            margin-bottom: 20px;
        }
        .panel h2 {
            margin: 0 0 12px;
            font-size: 16px;
        }
        .alert-success {
            background: #e8f5e9;
            border: 1px solid #a5d6a7;
            color: #2e7d32;
            padding: 10px 12px;
            margin-bottom: 16px;
        }
        .alert-error {
            background: #ffebee;
            border: 1px solid #ef9a9a;
            color: #c62828;
            padding: 10px 12px;
            margin-bottom: 16px;
        }
        .alert-info {
            background: #e3f2fd;
            border: 1px solid #90caf9;
            color: #1565c0;
            padding: 10px 12px;
            margin-bottom: 16px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px 10px;
            text-align: left;
        }
        th { background: #f9f9f9; }
        .form-group { margin-bottom: 14px; }
        .form-group label {
            display: block;
            margin-bottom: 4px;
            font-weight: bold;
        }
        .form-group input,
        .form-group select {
            width: 100%;
            max-width: 420px;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 3px;
        }
        .form-note {
            color: #666;
            font-size: 13px;
            margin-bottom: 16px;
        }
        .login-box {
            max-width: 380px;
            margin: 60px auto;
            background: #fff;
            border: 1px solid #ddd;
            padding: 24px;
        }
        .login-box h1 {
            margin: 0 0 20px;
            font-size: 20px;
            text-align: center;
        }
    </style>
</head>
<body>
    @auth
        <div class="topbar">
            <div class="container topbar-inner">
                <div class="brand">Sembark URL Shortener</div>
                <div class="nav-links">
                    @if(auth()->user()->isSuperAdmin())
                        <a href="{{ route('clients.index') }}">Clients</a>
                        <a href="{{ route('clients.create') }}">Invite Client</a>
                    @elseif(auth()->user()->role === \App\Enums\UserRole::Admin)
                        <a href="{{ route('team.index') }}">Team</a>
                        <a href="{{ route('team.create') }}">Invite Member</a>
                        <a href="{{ route('short-urls.create') }}">Generate URL</a>
                    @else
                        <a href="{{ route('short-urls.index') }}">Short URLs</a>
                    @endif

                    @if(auth()->user()->canCreateShortUrls())
                        <a href="{{ route('short-urls.create') }}" class="btn btn-primary" style="margin-left:14px;">+ Generate Short URL</a>
                    @endif
                </div>
                <div class="user-info">
                    {{ auth()->user()->name }} ({{ auth()->user()->role->label() }})
                    <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                        @csrf
                        <button type="submit" class="btn" style="margin-left:8px;">Logout</button>
                    </form>
                </div>
            </div>
        </div>
    @endauth

    <div class="@auth main @else @endauth">
        @auth
            <h1 class="page-title">@yield('heading', 'Dashboard')</h1>
        @endauth

        @if(session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="alert-error">
                <ul style="margin:0; padding-left:18px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </div>
</body>
</html>
