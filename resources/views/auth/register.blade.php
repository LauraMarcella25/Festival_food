@extends('layouts.auth')

@section('title', 'Register')

@section('auth_kicker', 'Gabung sekarang')
@section('auth_title', 'Buat akun baru')
@section('auth_description', 'Simpan data tiket, pre-order makanan, dan riwayat pesanan dalam satu akun yang lebih rapi.')
@section('auth_aside_title', 'Daftar sekali, pakai terus untuk semua kebutuhan festival Anda.')
@section('auth_aside_description', 'Registrasi yang lebih sederhana membantu Anda masuk lebih cepat dan melanjutkan ke checkout tanpa langkah yang terasa berat.')

@section('content')
<form method="POST" action="{{ route('register') }}" class="auth-form">
    @csrf

    <div class="auth-field">
        <label for="name" class="auth-label">Nama lengkap</label>
        <div class="auth-input-wrap">
            <span class="auth-icon">☺</span>
            <input
                type="text"
                name="name"
                id="name"
                value="{{ old('name') }}"
                class="auth-input auth-input--icon @error('name') auth-input--error @enderror"
                placeholder="Nama lengkap Anda"
                required
                autofocus
            >
        </div>
        @error('name')
            <p class="auth-error">{{ $message }}</p>
        @enderror
    </div>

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
            >
        </div>
        @error('email')
            <p class="auth-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="grid gap-5 sm:grid-cols-2 items-start">
        <div class="auth-field self-start">
            <label for="password" class="auth-label">Kata sandi</label>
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

        <div class="auth-field self-start">
            <label for="password_confirmation" class="auth-label">Ulangi sandi</label>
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
                    name="password_confirmation"
                    id="password_confirmation"
                    class="auth-input auth-input--icon"
                    placeholder="••••••••"
                    required
                >
            </div>
        </div>
    </div>

    <div class="auth-help-row">
        <span class="text-xs font-medium text-rose-900/40">Minimal 8 karakter</span>
        <span class="text-xs font-medium text-rose-900/40">Satu akun untuk semua fitur</span>
    </div>

    <button type="submit" class="auth-button">
        Daftar Sekarang
    </button>
</form>

<p class="auth-footer">
    Sudah punya akun?
    <a href="{{ route('login') }}" class="auth-link">Masuk di sini</a>
</p>
@endsection
