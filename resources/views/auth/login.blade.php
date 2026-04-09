@extends('layouts.auth')

@section('title', 'Login')

@section('auth_kicker', 'Akses cepat')
@section('auth_title', 'Masuk ke akun Anda')
@section('auth_description', 'Kelola tiket, pre-order makanan, dan riwayat transaksi tanpa kehilangan alur.')
@section('auth_aside_title', 'Satu akun untuk tiket, makanan, dan status pesanan.')
@section('auth_aside_description', 'Masuk dan lanjutkan pengalaman festival dari tempat terakhir Anda berhenti. Tampilan baru ini dibuat lebih fokus, lebih lembut, dan lebih cepat dipindai.')

@section('content')
<form method="POST" action="{{ route('login') }}" class="auth-form">
    @csrf

    <div class="auth-field">
        <label for="email" class="auth-label">Alamat email</label>
        <div class="auth-input-wrap">
            <span class="auth-icon">✉</span>
            <input
                type="email"
                name="email"
                id="email"
                value="{{ old('email') }}"
                class="auth-input auth-input--icon @error('email') auth-input--error @enderror"
                placeholder="email@anda.com"
                required
                autofocus
            >
        </div>
        @error('email')
            <p class="auth-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="auth-field">
        <div class="flex items-center justify-between gap-4">
            <label for="password" class="auth-label">Kata sandi</label>
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="auth-link text-[11px] uppercase tracking-[0.22em]">Lupa password?</a>
            @endif
        </div>
        <div class="auth-input-wrap">
            <span class="auth-icon auth-icon--svg" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 11V8a5 5 0 10-10 0v3" />
                    <rect x="5" y="11" width="14" height="10" rx="2" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 15.5v2.5" />
                </svg>
            </span>
            <input
                type="password"
                name="password"
                id="password"
                class="auth-input auth-input--icon @error('password') auth-input--error @enderror"
                placeholder="••••••••"
                required
            >
        </div>
        @error('password')
            <p class="auth-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="auth-help-row">
        <label class="auth-checkbox">
            <input type="checkbox" name="remember" class="size-4 rounded border-rose-200 text-rose-600 focus:ring-rose-300">
            <span>Ingat saya</span>
        </label>
        <span class="text-xs font-medium text-rose-900/40">Login aman dan cepat</span>
    </div>

    <button type="submit" class="auth-button">
        Masuk Sekarang
    </button>
</form>

<p class="auth-footer">
    Belum punya akun?
    <a href="{{ route('register') }}" class="auth-link">Daftar gratis</a>
</p>
@endsection
