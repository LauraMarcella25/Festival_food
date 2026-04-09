<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', config('app.name', 'Festival Food'))</title>

    <link rel="icon" href="/favicon.ico" sizes="any">
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="auth-shell antialiased">
    <div class="auth-orb auth-orb--one"></div>
    <div class="auth-orb auth-orb--two"></div>
    <div class="auth-orb auth-orb--three"></div>

    <div class="auth-shell-grid">
        <aside class="auth-hero">
            <a href="{{ route('home') }}" class="auth-brand" wire:navigate>
                <span class="auth-brand-mark">🎪</span>
                <span>Carnival Indonesia</span>
            </a>

            <div class="max-w-xl space-y-6">
                <span class="auth-side-kicker">Festival food, ticketing, and pre-order flow</span>
                <h1 class="auth-side-title">@yield('auth_aside_title', 'Masuk sekali, lanjutkan semua pengalaman festival dari satu tempat.')</h1>
                <p class="auth-side-copy">@yield('auth_aside_description', 'Akses tiket, pre-order makanan, dan riwayat pembelian dengan tampilan yang lebih cepat, rapi, dan nyaman dipakai.')</p>
            </div>

            <div class="auth-stat-grid">
                <div class="auth-stat auth-float">
                    <div class="auth-stat-label">Tiket & order</div>
                    <div class="auth-stat-value">One dashboard</div>
                </div>
                <div class="auth-stat auth-float auth-float--delay">
                    <div class="auth-stat-label">Checkout</div>
                    <div class="auth-stat-value">Faster flow</div>
                </div>
            </div>
        </aside>

        <main class="auth-panel">
            <div class="auth-card">
                <div class="auth-card-head">
                    <span class="auth-kicker">@yield('auth_kicker', 'Welcome')</span>
                    <h2 class="auth-title">@yield('auth_title', 'Masuk ke akun Anda')</h2>
                    <p class="auth-description">@yield('auth_description', 'Kelola tiket, makanan, dan riwayat pesanan dalam satu alur yang lebih nyaman.')</p>
                </div>

                @if (session('success'))
                    <div class="auth-alert auth-alert--success">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="auth-alert auth-alert--error">
                        {{ session('error') }}
                    </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>

    @stack('scripts')
</body>
</html>