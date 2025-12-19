<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Carnival Indonesia</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-rose-50/50 min-h-screen flex items-center justify-center p-6 relative overflow-hidden">

    <div class="absolute top-[-10%] left-[-10%] w-[40%] h-[40%] bg-red-100/50 rounded-full blur-[120px]"></div>
    <div class="absolute bottom-[-10%] right-[-10%] w-[40%] h-[40%] bg-rose-200/50 rounded-full blur-[120px]"></div>

    <div class="max-w-md w-full relative z-10">
        {{-- Logo & Judul --}}
        <div class="text-center mb-10">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-rose-950 rounded-2xl shadow-xl mb-4">
                <span class="text-3xl">🔑</span>
            </div>
            <h2 class="text-3xl font-black text-rose-950 tracking-tighter">
                ADMIN<span class="text-red-600">PANEL</span>
            </h2>
            <p class="text-rose-900/40 text-xs font-bold uppercase tracking-widest mt-2">Silakan masuk untuk mengelola festival</p>
        </div>

        {{-- Card Login --}}
        <div class="bg-white rounded-[2.5rem] shadow-2xl shadow-rose-200/50 p-10 border border-white">
            <form method="POST" action="{{ route('admin.login') }}" class="space-y-6">
                @csrf

                {{-- Input Email --}}
                <div>
                    <label for="email" class="block text-xs font-black text-rose-950 uppercase tracking-widest mb-2 ml-1">Email Administrator</label>
                    <div class="relative">
                        <input type="email" name="email" id="email" value="{{ old('email') }}"
                               class="w-full px-5 py-4 bg-rose-50/50 border border-rose-100 rounded-2xl focus:ring-4 focus:ring-red-500/10 focus:border-red-500 outline-none transition-all font-medium text-rose-950 @error('email') border-red-500 @enderror"
                               placeholder="admin@carnival.id"
                               required autofocus>
                    </div>
                    @error('email')
                        <p class="text-red-500 text-[10px] font-bold mt-2 ml-1 uppercase tracking-tighter">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Input Password --}}
                <div>
                    <label for="password" class="block text-xs font-black text-rose-950 uppercase tracking-widest mb-2 ml-1">Kata Sandi</label>
                    <input type="password" name="password" id="password"
                           class="w-full px-5 py-4 bg-rose-50/50 border border-rose-100 rounded-2xl focus:ring-4 focus:ring-red-500/10 focus:border-red-500 outline-none transition-all font-medium text-rose-950 @error('password') border-red-500 @enderror"
                           placeholder="••••••••"
                           required>
                    @error('password')
                        <p class="text-red-500 text-[10px] font-bold mt-2 ml-1 uppercase tracking-tighter">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Tombol Login --}}
                <button type="submit" class="w-full bg-rose-950 text-black font-black py-4 rounded-2xl hover:bg-black transition-all shadow-lg hover:-translate-y-1 active:scale-95 flex items-center justify-center gap-2">
                    Masuk ke Dashboard
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd" />
                    </svg>
                </button>
            </form>
        </div>

        {{-- Footer --}}
        <div class="text-center mt-8">
            <a href="{{ route('home') }}" class="text-sm font-bold text-rose-900/40 hover:text-red-600 transition">
                ← Kembali ke Beranda Utama
            </a>
        </div>
    </div>
</body>
</html>
