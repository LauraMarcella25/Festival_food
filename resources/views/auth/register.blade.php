@extends('layouts.app')

@section('title', 'Register')

@section('content')
<div class="min-h-[80vh] flex flex-col justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md mx-auto w-full">
        {{-- Header Section --}}
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-red-600 rounded-[1.5rem] shadow-xl shadow-red-200 -rotate-6 mb-4">
                <span class="text-3xl">✨</span>
            </div>
            <h2 class="text-4xl font-black text-rose-950 tracking-tighter">Gabung <span class="text-red-600">Carnival!</span></h2>
            <p class="text-rose-900/40 text-[10px] font-black uppercase tracking-[0.2em] mt-2">Buat akun untuk mulai berburu kuliner</p>
        </div>

        {{-- Register Card --}}
        <div class="bg-black rounded-[3rem] shadow-2xl shadow-rose-200/50 p-10 border border-black relative overflow-hidden">
            {{-- Decorative Accent --}}
            <div class="absolute bottom-0 left-0 w-24 h-24 bg-rose-50 rounded-full -ml-12 -mb-12"></div>

            <form method="POST" action="{{ route('register') }}" class="relative space-y-5">
                @csrf

                {{-- Name Field --}}
                <div>
                    <label for="name" class="block text-[10px] font-black text-rose-950 uppercase tracking-widest mb-2 ml-1">Nama Lengkap</label>
                    <div class="relative">
                        <span class="absolute left-5 top-1/2 -translate-y-1/2 text-lg"></span>
                        <input type="text" name="name" id="name" value="{{ old('name') }}"
                               class="w-full pl-14 pr-6 py-4 bg-rose-50/50 border border-rose-100 rounded-2xl focus:ring-4 focus:ring-red-500/10 focus:border-red-500 outline-none transition-all font-semibold text-rose-950 @error('name') border-red-500 @enderror"
                               placeholder="Nama lengkap Anda" required autofocus>
                    </div>
                    @error('name')
                        <p class="text-red-500 text-[10px] font-bold mt-2 ml-1 uppercase">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Email Field --}}
                <div>
                    <label for="email" class="block text-[10px] font-black text-rose-950 uppercase tracking-widest mb-2 ml-1">Alamat Email</label>
                    <div class="relative">
                        <span class="absolute left-5 top-1/2 -translate-y-1/2 text-lg"></span>
                        <input type="email" name="email" id="email" value="{{ old('email') }}"
                               class="w-full pl-14 pr-6 py-4 bg-rose-50/50 border border-rose-100 rounded-2xl focus:ring-4 focus:ring-red-500/10 focus:border-red-500 outline-none transition-all font-semibold text-rose-950 @error('email') border-red-500 @enderror"
                               placeholder="email@anda.com" required>
                    </div>
                    @error('email')
                        <p class="text-red-500 text-[10px] font-bold mt-2 ml-1 uppercase">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Password Grid --}}
                <div class="grid grid-cols-1 gap-5">
                    <div>
                        <label for="password" class="block text-[10px] font-black text-rose-950 uppercase tracking-widest mb-2 ml-1">Kata Sandi</label>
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

                    <div>
                        <label for="password_confirmation" class="block text-[10px] font-black text-rose-950 uppercase tracking-widest mb-2 ml-1">Ulangi Sandi</label>
                        <div class="relative">
                            <span class="absolute left-5 top-1/2 -translate-y-1/2 text-lg"></span>
                            <input type="password" name="password_confirmation" id="password_confirmation"
                                   class="w-full pl-14 pr-6 py-4 bg-rose-50/50 border border-rose-100 rounded-2xl focus:ring-4 focus:ring-red-500/10 focus:border-red-500 outline-none transition-all font-semibold text-rose-950"
                                   placeholder="••••••••" required>
                        </div>
                    </div>
                </div>

                {{-- Submit Button --}}
                <div class="pt-2">
                    <button type="submit" class="w-full bg-rose-100 text-black font-black py-5 rounded-2xl hover:bg-rose-200 transition-all shadow-xl hover:-translate-y-1 active:scale-95 flex items-center justify-center gap-2">
                    Daftar Sekarang <span class="text-xl">🎟️</span>
                </button>
                </div>
            </form>
        </div>

        {{-- Footer Link --}}
        <p class="mt-8 text-center text-sm font-bold text-rose-900/40 uppercase tracking-widest">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="text-red-600 hover:text-rose-950 transition-colors underline decoration-2 underline-offset-4">Masuk Disini</a>
        </p>
    </div>
</div>
@endsection
