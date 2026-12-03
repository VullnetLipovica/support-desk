<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Relay | Support, in sync')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <header class="topbar">
        <a class="brand" href="{{ route('home') }}"><img class="brand-logo" src="{{ asset('images/relay.svg') }}" alt="Relay"></a>
        <nav class="nav-links" aria-label="Main navigation">
            @auth
                <a href="{{ route('tickets.index') }}">Workspace</a>
                @if (auth()->user()->role === 'customer')<a class="button button-small" href="{{ route('tickets.create') }}">New ticket <span aria-hidden="true">+</span></a>@endif
                <span class="nav-user">{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">@csrf<button class="nav-button" type="submit">Log out</button></form>
            @else
                <a href="{{ route('login') }}">Log in</a>
                <a class="button button-small" href="{{ route('register') }}">Get support</a>
            @endauth
        </nav>
    </header>
    <main>
        @if (session('success'))
            <div class="flash" role="status">{{ session('success') }}</div>
        @endif
        @yield('content')
    </main>
    <footer class="footer"><img class="brand-logo" src="{{ asset('images/relay.svg') }}" alt="Relay"><span>Better conversations. Better outcomes.</span><span>© {{ date('Y') }} Relay Support</span></footer>
</body>
</html>
