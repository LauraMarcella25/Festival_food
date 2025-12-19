<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard') - Admin Panel</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    {{-- Google Fonts untuk kesan premium --}}
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
    @stack('styles')
</head>
<body class="bg-rose-50/50 min-h-screen">
    <nav class="bg-white border-b border-rose-100 sticky top-0 z-50">
        <div class="container mx-auto px-6">
            <div class="flex justify-between items-center h-20">
                {{-- Logo --}}
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 group">
                    <span class="text-2xl group-hover:scale-110 transition-transform">🎪</span>
                    <span class="text-xl font-extrabold tracking-tighter text-rose-950">
                        ADMIN<span class="text-red-600">PANEL</span>
                    </span>
                </a>

                {{-- Nav Links --}}
                <div class="hidden md:flex items-center gap-8">
                    <a href="{{ route('admin.dashboard') }}" 
                       class="text-sm font-bold {{ request()->routeIs('admin.dashboard') ? 'text-red-600' : 'text-rose-900/60 hover:text-red-600' }} transition-colors">
                        Dashboard
                    </a>
                    <a href="{{ route('admin.festivals.index') }}" 
                       class="text-sm font-bold {{ request()->routeIs('admin.*festivals*') ? 'text-red-600' : 'text-rose-900/60 hover:text-red-600' }} transition-colors">
                        Festivals
                    </a>
                </div>

                {{-- User Info & Logout --}}
                <div class="flex items-center gap-6">
                    <div class="hidden sm:flex flex-col items-end">
                        <span class="text-sm font-bold text-rose-950">{{ Auth::guard('admin')->user()->name }}</span>
                        <span class="text-[10px] font-black uppercase tracking-widest text-red-500">Administrator</span>
                    </div>
                    
                    <form action="{{ route('admin.logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" 
                                class="bg-rose-50 hover:bg-red-50 text-red-600 font-bold px-5 py-2.5 rounded-xl border border-rose-100 transition-all flex items-center gap-2 text-sm">
                            <span>Keluar</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                            </svg>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <div class="container mx-auto px-6 mt-6">
        @if(session('success'))
            <div class="bg-emerald-50 border border-emerald-100 text-emerald-700 px-6 py-4 rounded-2xl flex items-center gap-3 animate-fade-in-down">
                <span class="text-xl">✅</span>
                <p class="font-bold text-sm">{{ session('success') }}</p>
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-50 border border-red-100 text-red-700 px-6 py-4 rounded-2xl flex items-center gap-3 animate-fade-in-down">
                <span class="text-xl">⚠️</span>
                <p class="font-bold text-sm">{{ session('error') }}</p>
            </div>
        @endif
    </div>

    <main class="container mx-auto px-6 py-10">
        {{-- Card Container for Content --}}
        <div class="bg-white rounded-[2rem] shadow-sm border border-rose-100 p-8 min-h-[600px]">
            @yield('content')
        </div>
    </main>

    <footer class="container mx-auto px-6 py-8 text-center">
        <p class="text-rose-900/30 text-xs font-bold uppercase tracking-widest">
            &copy; 2025 Festival Indonesia Admin System
        </p>
    </footer>

    @stack('scripts')
</body>
</html>