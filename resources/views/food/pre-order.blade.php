@extends('layouts.app')

@section('title', 'Pre-order Makanan')

@section('content')
{{-- Container Utama dengan Latar Belakang Pink --}}
<div class="min-h-screen bg-gradient-to-br from-rose-50 via-pink-100 to-rose-50 py-12 px-6">
    <div class="max-w-4xl mx-auto">

        {{-- Header Section --}}
        <div class="mb-10 text-center md:text-left">
            <h1 class="text-4xl md:text-5xl font-black text-rose-950 mb-3 tracking-tight">
                Pre-order <span class="text-red-600">Makanan</span>
            </h1>
            <div class="flex items-center justify-center md:justify-start gap-2">
                <span class="bg-red-100 text-red-600 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-widest">Festival</span>
                <p class="text-rose-900 font-bold text-lg">{{ $festival->title }}</p>
            </div>
            <div class="w-24 h-1.5 bg-red-500 mt-6 rounded-full mx-auto md:mx-0"></div>
        </div>

        @if($festival->tenants->isEmpty())
            <div class="bg-white/60 backdrop-blur-md rounded-[2.5rem] shadow-xl p-16 text-center border border-white">
                <div class="text-6xl mb-6">🏪</div>
                <h3 class="text-2xl font-bold text-rose-950">Belum Ada Tenant</h3>
                <p class="text-rose-900/60 mt-2">Nantikan kehadiran tenant kuliner favorit Anda segera!</p>
            </div>
        @else
            <form method="POST" action="{{ route('food.checkout', $festival->festival_id) }}">
                @csrf

                <div class="space-y-8">
                    @foreach($festival->tenants as $tenant)
                        @if($tenant->menus->where('is_available', true)->isNotEmpty())
                            {{-- Tenant Card --}}
                            <div class="bg-white rounded-[2.5rem] shadow-sm border border-rose-100 overflow-hidden hover:shadow-xl transition-all duration-300">
                                <div class="p-8 md:p-10">
                                    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
                                        <div>
                                            <h3 class="text-2xl font-black text-rose-950 leading-tight">
                                                {{ $tenant->tenant_name }}
                                            </h3>
                                            <p class="text-rose-600 font-bold flex items-center gap-2 mt-1">
                                                <span class="text-lg">📍</span> Booth: {{ $tenant->booth_number }}
                                            </p>
                                        </div>
                                        <div class="bg-rose-50 px-4 py-2 rounded-2xl border border-rose-100">
                                            <span class="text-xs font-black text-rose-800 uppercase tracking-widest">Menu Tersedia</span>
                                        </div>
                                    </div>

                                    <div class="space-y-4">
                                        @foreach($tenant->menus->where('is_available', true) as $index => $menu)
                                            <div class="flex items-center justify-between bg-rose-50/30 p-5 rounded-3xl border border-rose-50 hover:border-rose-200 transition-colors">
                                                <div class="flex-1">
                                                    <p class="text-lg font-bold text-rose-950 mb-1">{{ $menu->menu_name }}</p>
                                                    <p class="text-red-600 font-black">Rp {{ number_format($menu->price, 0, ',', '.') }}</p>
                                                </div>
                                                <div class="flex items-center space-x-3 bg-white p-2 rounded-2xl shadow-inner border border-rose-100">
                                                    <input type="hidden" name="menus[{{ $index }}][menu_id]" value="{{ $menu->menu_id }}">
                                                    <label class="text-[10px] font-black text-rose-900/40 uppercase px-2">Qty</label>
                                                    <input type="number" name="menus[{{ $index }}][quantity]"
                                                           min="0" value="0"
                                                           class="w-16 bg-transparent text-center font-bold text-rose-950 focus:outline-none focus:ring-0 border-none">
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>

                {{-- Footer Sticky Checkout --}}
                @if($festival->tenants->flatMap->menus->where('is_available', true)->isEmpty())
                    <div class="bg-white rounded-[2.5rem] shadow-md p-12 text-center border border-rose-100 mt-8">
                        <p class="text-rose-950 font-bold">Maaf, saat ini belum ada menu yang dapat dipesan.</p>
                    </div>
                @else
                    <div class="mt-12 flex flex-col sm:flex-row justify-end gap-4">
                        <a href="{{ route('festivals.show', $festival->festival_id) }}"
                           class="flex-1 sm:flex-none text-center bg-white text-rose-600 border-2 border-rose-100 font-bold py-4 px-10 rounded-2xl hover:bg-rose-50 transition-all shadow-sm">
                            Batal
                        </a>
                        <button type="submit" class="flex-1 sm:flex-none bg-red-600 text-white font-black py-4 px-12 rounded-2xl hover:bg-red-700 transition-all shadow-lg shadow-red-200 hover:-translate-y-1">
                            Lanjut ke Checkout 🛒
                        </button>
                    </div>
                @endif
            </form>
        @endif
    </div>
</div>
@endsection
