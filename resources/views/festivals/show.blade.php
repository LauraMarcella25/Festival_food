@extends('layouts.app')

@section('title', $festival->title)

@section('content')
{{-- Container Utama dengan Background Pink Lembut --}}
<div class="min-h-screen bg-gradient-to-br from-rose-50 via-pink-100 to-rose-50 py-12 px-6">
    <div class="max-w-5xl mx-auto">

        {{-- Tombol Kembali --}}
        <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-rose-600 font-bold mb-8 hover:gap-4 transition-all group">
            <span class="bg-black p-2 rounded-full shadow-sm group-hover:bg-rose-50">←</span> Kembali ke Jelajah
        </a>

        <div class="bg-black rounded-[3rem] shadow-2xl shadow-rose-200/50 overflow-hidden border border-black">

            {{-- Header Area dengan Overlay Warna --}}
            <div class="relative bg-rose-950 p-8 md:p-16 text-center overflow-hidden">
                {{-- Efek Dekoratif --}}
                <div class="absolute top-0 right-0 w-64 h-64 bg-red-500/20 rounded-full blur-3xl"></div>
                <div class="absolute bottom-0 left-0 w-64 h-64 bg-pink-500/20 rounded-full blur-3xl"></div>

                <div class="relative z-10">
                    <span class="inline-block bg-red-600 text-black text-xs font-black px-4 py-1.5 rounded-full uppercase tracking-[0.2em] mb-6 shadow-lg shadow-red-900/50">
                        Festival Kuliner
                    </span>
                    <h1 class="text-4xl md:text-6xl font-black text-black mb-6 leading-tight tracking-tighter">
                        {{ $festival->title }}
                    </h1>

                    <div class="flex flex-wrap justify-center items-center gap-6 text-rose-100 font-medium">
                        <div class="flex items-center gap-2 bg-black/10 px-4 py-2 rounded-2xl backdrop-blur-md">
                            <span class="text-xl">📍</span> {{ $festival->location }}
                        </div>
                        <div class="flex items-center gap-2 bg-black/10 px-4 py-2 rounded-2xl backdrop-blur-md">
                            <span class="text-xl">📅</span> {{ $festival->start_date->format('d M') }} - {{ $festival->end_date->format('d M Y') }}
                        </div>
                    </div>
                </div>
            </div>

            <div class="p-8 md:p-16">
                {{-- Section Deskripsi & Tiket --}}
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">

                    {{-- Kiri: Deskripsi --}}
                    <div class="lg:col-span-2">
                        <h2 class="text-2xl font-black text-rose-950 mb-4 flex items-center gap-3">
                            <span class="w-8 h-1.5 bg-red-500 rounded-full"></span>
                            Tentang Festival
                        </h2>
                        <p class="text-rose-900/70 leading-loose text-lg mb-10">
                            {{ $festival->description }}
                        </p>

                        @if($festival->tenants->isNotEmpty())
                            <h2 class="text-2xl font-black text-rose-950 mb-6 flex items-center gap-3">
                                <span class="w-8 h-1.5 bg-red-500 rounded-full"></span>
                                Daftar Tenant & Menu 🍽️
                            </h2>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                @foreach($festival->tenants as $tenant)
                                    <div class="group bg-rose-50/50 border border-rose-100 rounded-[2rem] p-6 hover:bg-black hover:shadow-xl hover:shadow-rose-100 transition-all duration-300">
                                        <div class="flex justify-between items-start mb-4">
                                            <h3 class="text-xl font-bold text-rose-950">{{ $tenant->tenant_name }}</h3>
                                            <span class="bg-rose-100 text-rose-600 text-[10px] font-black px-3 py-1 rounded-full uppercase">Booth {{ $tenant->booth_number }}</span>
                                        </div>

                                        @if($tenant->menus->isNotEmpty())
                                            <div class="space-y-3 pt-4 border-t border-rose-100/50">
                                                @foreach($tenant->menus as $menu)
                                                    <div class="flex justify-between items-center">
                                                        <span class="text-sm font-medium text-rose-900/60">{{ $menu->menu_name }}</span>
                                                        <span class="text-sm font-black text-rose-950 italic">Rp {{ number_format($menu->price, 0, ',', '.') }}</span>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    {{-- Kanan: Card Harga & Action --}}
                    <div class="lg:col-span-1">
                        <div class="sticky top-8 bg-black border border-rose-100 rounded-[2.5rem] p-8 shadow-xl shadow-rose-200/30 text-center">
                            <p class="text-rose-900/40 font-bold uppercase tracking-widest text-xs mb-2">Harga Tiket</p>
                            <div class="mb-8">
                                @if($festival->is_free)
                                    <span class="text-4xl font-black text-green-600 italic">GRATIS!</span>
                                @else
                                    <span class="text-4xl font-black text-rose-950">
                                        Rp {{ number_format($festival->tickets->first()->price ?? 0, 0, ',', '.') }}
                                    </span>
                                @endif
                            </div>

                            @auth
                                <div class="space-y-4">
                                    @if($festival->is_free)
                                        <form action="{{ route('festivals.claim-free', $festival->festival_id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="w-full bg-green-600 text-black font-black py-4 rounded-2xl hover:bg-green-700 transition-all shadow-lg shadow-green-100 hover:-translate-y-1">
                                                Ambil Tiket Gratis
                                            </button>
                                        </form>
                                    @else
                                        <a href="{{ route('festivals.checkout', $festival->festival_id) }}"
                                           class="block w-full bg-red-600 text-black font-black py-4 rounded-2xl hover:bg-red-700 transition-all shadow-lg shadow-red-100 hover:-translate-y-1">
                                            Beli Tiket Sekarang
                                        </a>
                                    @endif

                                    @if($festival->tenants->isNotEmpty())
                                        <a href="{{ route('food.pre-order', $festival->festival_id) }}"
                                           class="block w-full bg-rose-950 text-black font-black py-4 rounded-2xl hover:bg-black transition-all shadow-lg">
                                            Pre-order Makanan
                                        </a>
                                    @endif
                                </div>
                            @else
                                <div class="bg-rose-50 rounded-2xl p-6 border border-rose-100">
                                    <p class="text-rose-900/70 text-sm leading-relaxed mb-4">
                                        Silakan login untuk memesan tiket dan pre-order makanan favorit Anda.
                                    </p>
                                    <a href="{{ route('login') }}" class="inline-block text-red-600 font-black hover:underline">
                                        Login Sekarang →
                                    </a>
                                </div>
                            @endauth

                            <div class="mt-8 pt-8 border-t border-rose-50">
                                <p class="text-[10px] text-rose-900/30 font-bold uppercase tracking-widest">Ajak Temanmu & Bergabung!</p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection
