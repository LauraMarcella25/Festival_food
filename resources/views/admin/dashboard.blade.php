@extends('layouts.admin')

@section('title', 'Admin Dashboard')

@section('content')
<div class="max-w-7xl mx-auto">
    {{-- Welcome Section --}}
    <div class="mb-10 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-5xl font-black text-rose-950 tracking-tighter italic">Halo, <span class="text-red-600 underline decoration-rose-200">Admin!</span></h1>
            <p class="text-rose-900/50 font-bold uppercase tracking-[0.2em] text-xs mt-2 ml-1">Dashboard Overview • Carnival Indonesia</p>
        </div>
        <div class="flex items-center gap-3 bg-white p-2 rounded-2xl shadow-sm border border-rose-50">
            <div class="w-10 h-10 bg-red-600 rounded-xl flex items-center justify-center text-white shadow-lg shadow-red-200">
                📅
            </div>
            <div class="pr-4">
                <p class="text-[10px] font-black text-rose-900/40 uppercase leading-none">Hari Ini</p>
                <p class="text-sm font-black text-rose-950 leading-tight">{{ date('d M Y') }}</p>
            </div>
        </div>
    </div>

    {{-- Stats Grid --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
        <div class="relative group">
            <div class="absolute inset-0 bg-rose-950 rounded-[2.5rem] translate-y-2 translate-x-1 group-hover:translate-y-1 group-hover:translate-x-0.5 transition-transform duration-300"></div>
            <div class="relative bg-white border-2 border-rose-950 rounded-[2.5rem] p-8 overflow-hidden transition-transform duration-300 group-hover:-translate-y-1">
                <div class="flex items-center justify-between mb-4">
                    <span class="p-3 bg-rose-50 rounded-2xl text-2xl">🎪</span>
                    <span class="text-[10px] font-black text-rose-900/30 uppercase tracking-widest">Live Events</span>
                </div>
                <p class="text-4xl font-black text-rose-950 leading-none mb-1">{{ $festivals }}</p>
                <p class="text-xs font-bold text-rose-900/50 uppercase tracking-tighter italic">Total Festival Aktif</p>
            </div>
        </div>

        <div class="relative group">
            <div class="absolute inset-0 bg-red-600 rounded-[2.5rem] translate-y-2 translate-x-1 group-hover:translate-y-1 group-hover:translate-x-0.5 transition-transform duration-300"></div>
            <div class="relative bg-white border-2 border-red-600 rounded-[2.5rem] p-8 overflow-hidden transition-transform duration-300 group-hover:-translate-y-1">
                <div class="flex items-center justify-between mb-4">
                    <span class="p-3 bg-red-50 rounded-2xl text-2xl">🎫</span>
                    <span class="text-[10px] font-black text-red-900/30 uppercase tracking-widest">Ticket Sales</span>
                </div>
                <p class="text-4xl font-black text-red-600 leading-none mb-1">{{ $orders }}</p>
                <p class="text-xs font-bold text-rose-900/50 uppercase tracking-tighter italic">Total Order Tiket</p>
            </div>
        </div>

        <div class="relative group">
            <div class="absolute inset-0 bg-amber-400 rounded-[2.5rem] translate-y-2 translate-x-1 group-hover:translate-y-1 group-hover:translate-x-0.5 transition-transform duration-300"></div>
            <div class="relative bg-white border-2 border-amber-400 rounded-[2.5rem] p-8 overflow-hidden transition-transform duration-300 group-hover:-translate-y-1">
                <div class="flex items-center justify-between mb-4">
                    <span class="p-3 bg-amber-50 rounded-2xl text-2xl">🍔</span>
                    <span class="text-[10px] font-black text-amber-900/30 uppercase tracking-widest">Food & Beverage</span>
                </div>
                <p class="text-4xl font-black text-amber-600 leading-none mb-1">{{ $foodOrders }}</p>
                <p class="text-xs font-bold text-rose-900/50 uppercase tracking-tighter italic">Total Pesanan Tenant</p>
            </div>
        </div>
    </div>

    {{-- Quick Actions --}}
    <div class="bg-rose-50 rounded-[3rem] p-10 border border-rose-100">
        <h2 class="text-2xl font-black text-rose-950 tracking-tighter mb-8 flex items-center gap-3">
            <span class="w-10 h-1 rounded-full bg-red-600"></span>
            Aksi Cepat
        </h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <a href="{{ route('admin.festivals.create') }}" class="flex flex-col items-center justify-center p-6 bg-white rounded-[2rem] border border-rose-100 hover:border-red-500 hover:shadow-xl hover:shadow-red-200/40 transition-all group">
                <div class="w-12 h-12 bg-red-50 text-red-600 rounded-full flex items-center justify-center text-xl mb-4 group-hover:scale-110 transition-transform">✨</div>
                <span class="text-sm font-black text-rose-950 uppercase tracking-tighter text-center">Buat Festival Baru</span>
            </a>

            <a href="{{ route('admin.festivals.index') }}" class="flex flex-col items-center justify-center p-6 bg-white rounded-[2rem] border border-rose-100 hover:border-rose-950 hover:shadow-xl hover:shadow-rose-950/20 transition-all group">
                <div class="w-12 h-12 bg-rose-50 text-rose-950 rounded-full flex items-center justify-center text-xl mb-4 group-hover:scale-110 transition-transform">⚙️</div>
                <span class="text-sm font-black text-rose-950 uppercase tracking-tighter text-center">Kelola Semua Acara</span>
            </a>
        </div>
    </div>
</div>
@endsection
