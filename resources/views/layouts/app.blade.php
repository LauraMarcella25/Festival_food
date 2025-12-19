<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Festival Makanan') - Carnival Indonesia</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        .animate-fade-in {
            animation: fadeIn 0.5s ease-out;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
    @stack('styles')
</head>
<body class="bg-rose-50/30 text-rose-950 antialiased">

    {{-- Top Navbar --}}
    <nav class="bg-white/90 backdrop-blur-xl border-b border-rose-100 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="flex justify-between items-center h-20"> {{-- Tinggi dikurangi dari 24 ke 20 --}}

                {{-- Bagian Kiri: Logo --}}
                <a href="{{ route('home') }}" class="flex items-center gap-3 group"> {{-- Gap dikurangi dari 5 ke 3 --}}
                    <div class="w-12 h-12 bg-gradient-to-br from-red-600 to-rose-500 rounded-xl flex items-center justify-center shadow-xl shadow-red-200 group-hover:rotate-12 transition-transform duration-500">
                        <span class="text-2xl">🎪</span>
                    </div>
                    <div class="flex flex-col">
                        <span class="text-xl font-black leading-none tracking-tighter text-rose-950">CARNIVAL</span>
                        <span class="text-[9px] font-black uppercase tracking-[0.3em] text-red-600 mt-1">Indonesia</span>
                    </div>
                </a>

                {{-- Bagian Kanan: Navigasi & User Actions --}}
                <div class="hidden lg:flex items-center gap-8"> {{-- Jarak antar grup dikurangi dari 16 ke 8 --}}
                    @auth
                        {{-- Navigasi Utama --}}
                        <div class="flex items-center gap-6 border-r border-rose-100 pr-8"> {{-- Jarak antar link dikurangi dari 10 ke 6 --}}
                            <a href="{{ route('tickets.my-tickets') }}" class="text-[11px] font-black uppercase tracking-[0.1em] text-rose-950/50 hover:text-red-600 transition-all duration-300">Tiket Saya</a>
                            <a href="{{ route('orders.history') }}" class="text-[11px] font-black uppercase tracking-[0.1em] text-rose-950/50 hover:text-red-600 transition-all duration-300">Riwayat Tiket</a>
                            <a href="{{ route('food.history') }}" class="text-[11px] font-black uppercase tracking-[0.1em] text-rose-950/50 hover:text-red-600 transition-all duration-300">Makanan</a>
                        </div>

                        {{-- User Profile & Logout --}}
                        <div class="flex items-center gap-6 pl-2"> {{-- Gap dikurangi dari 10 ke 6 --}}
                            <div class="flex flex-col items-end">
                                <p class="text-[9px] font-black text-rose-300 uppercase leading-none mb-1 tracking-widest text-right">Selamat Datang,</p>
                                <p class="text-sm font-black text-rose-950 leading-none tracking-tight">{{ Auth::user()->name }}</p>
                            </div>

                            <form action="{{ route('logout') }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="group flex items-center gap-2 bg-rose-50 text-red-600 px-4 py-2.5 rounded-xl hover:bg-rose-950 hover:text-white transition-all duration-500 shadow-sm">
                                    <span class="text-[10px] font-black uppercase tracking-widest">Logout</span>
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 transition-transform group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                    </svg>
                                </button>
                            </form>
                        </div>
                    @else
                        {{-- Tamu (Login & Register) --}}
                        <div class="flex items-center gap-16"> {{-- Jarak antar grup diperbesar --}}

    {{-- Link Login --}}
<div class="flex items-center gap-24"> {{-- Gap diperlebar secara signifikan menjadi 24 --}}

    {{-- Link Login --}}
    <a href="{{ route('login') }}"
       class="text-xs font-black text-black hover:text-red-950 active:text-red-900 transition-all duration-300 uppercase tracking-[0.4em]">
        Login
    </a>

    {{-- Link Daftar Sekarang (Tanpa Kotak) --}}
    <a href="{{ route('register') }}"
       class="text-xs font-black text-black hover:text-red-950 active:text-red-900 transition-all duration-300 uppercase tracking-[0.4em]">
        Daftar Sekarang
    </a>

</div>

                    @endauth
                </div>

                {{-- Mobile Menu Button --}}
                <div class="lg:hidden">
                    <button class="p-2.5 bg-rose-50 rounded-lg text-rose-950">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </nav>

    {{-- Alert Notifications --}}
    <div class="max-w-7xl mx-auto px-6 lg:px-8 mt-6">
        @if(session('success'))
            <div class="bg-emerald-50 border border-emerald-100 text-emerald-700 px-6 py-4 rounded-2xl flex items-center gap-4 animate-fade-in shadow-sm">
                <div class="w-8 h-8 bg-emerald-500 text-white rounded-full flex items-center justify-center text-xs">✓</div>
                <p class="font-black text-[11px] uppercase tracking-wider">{{ session('success') }}</p>
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-50 border border-red-100 text-red-700 px-6 py-4 rounded-2xl flex items-center gap-4 animate-fade-in shadow-sm">
                <div class="w-8 h-8 bg-red-600 text-white rounded-full flex items-center justify-center text-xs italic">!</div>
                <p class="font-black text-[11px] uppercase tracking-wider">{{ session('error') }}</p>
            </div>
        @endif
    </div>

    {{-- Main Content --}}
    <main class="min-h-screen">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="bg-rose-950 text-white mt-24 py-16 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-64 h-64 bg-red-600/10 rounded-full -mr-32 -mt-32"></div>

        <div class="max-w-7xl mx-auto px-8 lg:px-12">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-12">
                <div class="flex flex-col gap-6">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-red-600 rounded-2xl flex items-center justify-center text-2xl shadow-lg shadow-red-900/20">
                            <span>🎪</span>
                        </div>
                        <span class="text-3xl font-black tracking-tighter italic">CARNIVAL</span>
                    </div>
                    <p class="max-w-xs text-rose-200/40 text-sm font-medium leading-relaxed">Pusat festival kuliner terbesar dan paling meriah di seluruh pelosok Indonesia.</p>
                </div>

                <div class="flex flex-wrap gap-x-12 gap-y-6 text-rose-200/60 text-[10px] font-black uppercase tracking-[0.2em]">
                    <a href="#" class="hover:text-red-500 transition-colors">Tentang Kami</a>
                    <a href="#" class="hover:text-red-500 transition-colors">Bantuan</a>
                    <a href="#" class="hover:text-red-500 transition-colors">Syarat & Kebijakan</a>
                </div>
            </div>

            <div class="mt-20 pt-10 border-t border-white/5 flex flex-col md:flex-row justify-between items-center gap-6">
                <p class="text-rose-200/20 text-[10px] font-bold uppercase tracking-widest">&copy; {{ date('Y') }} CARNIVAL INDONESIA. ALL RIGHTS RESERVED.</p>
                <div class="flex gap-6 text-rose-200/30">
                    <span class="text-[10px] font-black italic tracking-tighter">Made with ❤️ for Foodies</span>
                </div>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
