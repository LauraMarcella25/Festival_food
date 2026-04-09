<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Festival Makanan') - Carnival Indonesia</title>
    <link rel="icon" href="/favicon.ico" sizes="any">
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="site-shell antialiased">
    <div class="site-shell__noise"></div>

    <header class="site-header sticky top-0 z-50">
        <div class="site-container py-4">
            <div class="site-nav">
                <a href="{{ route('home') }}" class="site-brand">
                    <span class="site-brand__mark">🎪</span>
                    <span class="site-brand__text">
                        <strong>Carnival</strong>
                        <small>Indonesia</small>
                    </span>
                </a>

                <nav class="site-links hidden lg:flex">
                    <a href="{{ route('home') }}" class="site-link {{ request()->routeIs('home') ? 'site-link--active' : '' }}">Festival</a>
                    @auth
                        <a href="{{ route('tickets.my-tickets') }}" class="site-link {{ request()->routeIs('tickets.*') ? 'site-link--active' : '' }}">Tiket Saya</a>
                        <a href="{{ route('orders.history') }}" class="site-link {{ request()->routeIs('orders.*') ? 'site-link--active' : '' }}">Riwayat</a>
                        <a href="{{ route('food.history') }}" class="site-link {{ request()->routeIs('food.history') ? 'site-link--active' : '' }}">Makanan</a>
                    @endauth
                </nav>

                <div class="site-actions">
                    @auth
                        <div class="site-user hidden sm:block">
                            <small>Signed in as</small>
                            <strong>{{ Auth::user()->name }}</strong>
                        </div>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-outline">Logout</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-ghost">Login</a>
                        <a href="{{ route('register') }}" class="btn btn-primary">Daftar</a>
                    @endauth
                </div>
            </div>
        </div>
    </header>

    <div class="site-container mt-6 space-y-3">
        @if(session('success'))
            <div class="flash flash-success">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="flash flash-error">{{ session('error') }}</div>
        @endif
    </div>

    <main class="site-main">
        @yield('content')
    </main>

    <footer class="site-footer mt-20">
        <div class="site-container py-14">
            <div class="site-footer__grid">
                <div>
                    <div class="site-brand mb-5">
                        <span class="site-brand__mark">🍜</span>
                        <span class="site-brand__text">
                            <strong>Carnival</strong>
                            <small>Food Festivals</small>
                        </span>
                    </div>
                    <p class="site-footer__copy">Platform festival kuliner Indonesia untuk tiket, pre-order tenant, dan pengalaman event yang lebih rapi.</p>
                </div>
                <div class="site-footer__links">
                    <a href="{{ route('home') }}">Festival</a>
                    <a href="{{ route('login') }}">Login</a>
                    <a href="{{ route('register') }}">Daftar</a>
                </div>
            </div>
            <p class="site-footer__meta">© {{ date('Y') }} Carnival Indonesia. Built for better event journeys.</p>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
