@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="min-h-[80vh] flex flex-col justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md mx-auto w-full">
        {{-- Branding/Logo Section --}}
        <div class="text-center mb-10">
            <div class="inline-flex items-center justify-center w-20 h-20 bg-rose-950 rounded-[2rem] shadow-xl shadow-rose-200 rotate-3 mb-4">
                <span class="text-4xl">🎡</span>
            </div>
            <h2 class="text-4xl font-black text-rose-950 tracking-tighter">Selamat <span class="text-red-600">Datang!</span></h2>
            <p class="text-rose-900/40 text-xs font-bold uppercase tracking-[0.2em] mt-2">Masuk untuk menjelajahi festival</p>
        </div>

        {{-- Login Card --}}
        <div class="bg-white rounded-[3rem] shadow-2xl shadow-rose-200/50 p-10 border border-white relative overflow-hidden">
            {{-- Decorative Accent --}}
            <div class="absolute top-0 right-0 w-32 h-32 bg-rose-50 rounded-full -mr-16 -mt-16"></div>

            <form method="POST" action="{{ route('login') }}" class="relative space-y-6">
                @csrf

                {{-- Email Field --}}
                <div>
                    <label for="email" class="block text-[10px] font-black text-rose-950 uppercase tracking-widest mb-2 ml-1">Alamat Email</label>
                    <div class="relative">
                        <span class="absolute left-5 top-1/2 -translate-y-1/2 text-lg"></span>
                        <input type="email" name="email" id="email" value="{{ old('email') }}"
                               class="w-full pl-14 pr-6 py-4 bg-rose-50/50 border border-rose-100 rounded-2xl focus:ring-4 focus:ring-red-500/10 focus:border-red-500 outline-none transition-all font-semibold text-rose-950 @error('email') border-red-500 @enderror"
                               placeholder="email@anda.com" required autofocus>
                    </div>
                    @error('email')
                        <p class="text-red-500 text-[10px] font-bold mt-2 ml-1 uppercase">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Password Field --}}
                <div>
                    <div class="flex justify-between items-center mb-2 ml-1">
                        <label for="password" class="block text-[10px] font-black text-rose-950 uppercase tracking-widest">Kata Sandi</label>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="text-[10px] font-black text-rose-900/40 uppercase hover:text-red-600 transition-colors">Lupa Password?</a>
                        @endif
                    </div>
                    <div class="relative">
                        <span class="absolute left-5 top-1/2 -translate-y-1/2 text-lg"></span>
                        <input type="password" name="password" id="password"
                               class="w-full pl-14 pr-6 py-4 bg-rose-50/50 border border-rose-100 rounded-2xl focus:ring-4 focus:ring-red-500/10 focus:border-red-500 outline-none transition-all font-semibold text-rose-950 @error('password') border-red-500 @enderror"
                               placeholder="••••••••" required>
                    </div>
                    @error('password')
                        <p class="text-red-500 text-[10px] font-bold mt-2 ml-1 uppercase">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Remember Me --}}
                <div class="flex items-center ml-1">
                    <label class="relative flex items-center cursor-pointer group">
                        <input type="checkbox" name="remember" class="sr-only peer">
                        <div class="w-5 h-5 border-2 border-rose-200 rounded-lg bg-white peer-checked:bg-red-600 peer-checked:border-red-600 transition-all flex items-center justify-center">
                            <svg class="w-3 h-3 text-white scale-0 peer-checked:scale-100 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="4" d="M5 13l4 4L19 7"></path></svg>
                        </div>
                        <span class="ml-3 text-xs font-black text-rose-900/60 uppercase tracking-tighter">Ingat Saya</span>
                    </label>
                </div>

                {{-- Submit Button --}}
                <button type="submit" class="w-full bg-rose-950 text-black font-black py-5 rounded-2xl hover:bg-white transition-all shadow-xl hover:-translate-y-1 active:scale-95 flex items-center justify-center gap-2">
                    Masuk Sekarang <span class="text-xl"></span>
                </button>
            </form>
        </div>

        {{-- Footer Link --}}
        <p class="mt-8 text-center text-sm font-bold text-rose-900/40 uppercase tracking-widest">
            Belum punya akun?
            <a href="{{ route('register') }}" class="text-red-600 hover:text-rose-950 transition-colors underline decoration-2 underline-offset-4">Daftar Gratis</a>
        </p>
    </div>
</div>
@endsection
