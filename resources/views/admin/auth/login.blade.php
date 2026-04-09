@extends('layouts.auth')

@section('title', 'Admin Login')
@section('auth_kicker', 'Admin access')
@section('auth_title', 'Masuk ke panel admin')
@section('auth_description', 'Kelola festival, tenant, dan data operasional dari dashboard admin yang lebih rapi dan nyaman.')
@section('auth_aside_title', 'Panel admin yang lebih fokus dan lebih cepat dipakai.')
@section('auth_aside_description', 'Desain baru ini mengurangi noise visual dan memberi ruang yang lebih jelas untuk tindakan admin penting.')

@section('content')
<form method="POST" action="{{ route('admin.login') }}" class="auth-form">
    @csrf

    <div class="auth-field">
        <label for="email" class="auth-label">Email administrator</label>
        <div class="auth-input-wrap">
            <span class="auth-icon">✉</span>
            <input
                type="email"
                name="email"
                id="email"
                value="{{ old('email') }}"
                class="auth-input auth-input--icon @error('email') auth-input--error @enderror"
                placeholder="admin@carnival.id"
                required
                autofocus
            >
        </div>
        @error('email')
            <p class="auth-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="auth-field">
        <label for="password" class="auth-label">Kata sandi</label>
        <div class="auth-input-wrap">
            <span class="auth-icon">◌</span>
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

    <button type="submit" class="auth-button">
        Masuk ke Dashboard
    </button>
</form>

<p class="auth-footer">
    <a href="{{ route('home') }}" class="auth-link">Kembali ke beranda utama</a>
</p>
@endsection
