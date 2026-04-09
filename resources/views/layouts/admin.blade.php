<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard') - Admin Panel</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="admin-shell antialiased">
    <header class="admin-header sticky top-0 z-50">
        <div class="site-container py-4">
            <div class="admin-nav">
                <a href="{{ route('admin.dashboard') }}" class="site-brand">
                    <span class="site-brand__mark">🧭</span>
                    <span class="site-brand__text">
                        <strong>Admin Panel</strong>
                        <small>Carnival Ops</small>
                    </span>
                </a>

                <nav class="site-links hidden md:flex">
                    <a href="{{ route('admin.dashboard') }}" class="site-link {{ request()->routeIs('admin.dashboard') ? 'site-link--active' : '' }}">Dashboard</a>
                    <a href="{{ route('admin.festivals.index') }}" class="site-link {{ request()->routeIs('admin.*festivals*') ? 'site-link--active' : '' }}">Festivals</a>
                </nav>

                <div class="site-actions">
                    <div class="site-user hidden sm:block">
                        <small>Administrator</small>
                        <strong>{{ Auth::guard('admin')->user()->name }}</strong>
                    </div>
                    <form action="{{ route('admin.logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-outline">Keluar</button>
                    </form>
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
        <div class="site-container py-10">
            <section class="admin-content">
                @yield('content')
            </section>
        </div>
    </main>

    @stack('scripts')
</body>
</html>