@extends('layouts.admin')

@section('title', 'Admin Dashboard')

@section('content')
<div class="max-w-7xl mx-auto">
    {{-- Welcome Section --}}
    <div class="mb-8 flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-5xl font-black tracking-tight text-rose-950">Halo, <span class="text-red-600 underline decoration-rose-200">Admin!</span></h1>
            <p class="mt-2 ml-1 text-xs font-black uppercase tracking-[0.18em] text-rose-900/45">Dashboard Overview • Carnival Indonesia</p>
        </div>
        <div class="flex items-center gap-3 rounded-2xl border border-rose-50 bg-white p-2 shadow-sm">
            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-red-600 text-white shadow-lg shadow-red-200">
                📅
            </div>
            <div class="pr-4">
                <p class="text-[10px] font-black uppercase leading-none text-rose-900/40">Hari Ini</p>
                <p class="text-sm font-black leading-tight text-rose-950">{{ date('d M Y') }}</p>
            </div>
        </div>
    </div>

    {{-- Stats Grid --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
        <div class="relative group">
            <div class="absolute inset-0 translate-x-1 translate-y-2 rounded-[2rem] bg-rose-950 transition-transform duration-300 group-hover:translate-x-0.5 group-hover:translate-y-1"></div>
            <div class="relative overflow-hidden rounded-[2rem] border-2 border-rose-950 bg-white p-8 transition-transform duration-300 group-hover:-translate-y-1">
                <div class="mb-4 flex items-center justify-between">
                    <span class="rounded-2xl bg-rose-50 p-3 text-2xl">🎪</span>
                    <span class="text-[10px] font-black uppercase tracking-[0.16em] text-rose-900/30">Live Events</span>
                </div>
                <p class="text-4xl font-black text-rose-950 leading-none mb-1">{{ $festivals }}</p>
                <p class="text-xs font-bold uppercase tracking-tighter text-rose-900/50">Total Festival Aktif</p>
            </div>
        </div>

        <div class="relative group">
            <div class="absolute inset-0 translate-x-1 translate-y-2 rounded-[2rem] bg-red-600 transition-transform duration-300 group-hover:translate-x-0.5 group-hover:translate-y-1"></div>
            <div class="relative overflow-hidden rounded-[2rem] border-2 border-red-600 bg-white p-8 transition-transform duration-300 group-hover:-translate-y-1">
                <div class="mb-4 flex items-center justify-between">
                    <span class="rounded-2xl bg-red-50 p-3 text-2xl">🎫</span>
                    <span class="text-[10px] font-black uppercase tracking-[0.16em] text-red-900/30">Ticket Sales</span>
                </div>
                <p class="text-4xl font-black text-red-600 leading-none mb-1">{{ $orders }}</p>
                <p class="text-xs font-bold uppercase tracking-tighter text-rose-900/50">Total Order Tiket</p>
            </div>
        </div>

        <div class="relative group">
            <div class="absolute inset-0 translate-x-1 translate-y-2 rounded-[2rem] bg-amber-400 transition-transform duration-300 group-hover:translate-x-0.5 group-hover:translate-y-1"></div>
            <div class="relative overflow-hidden rounded-[2rem] border-2 border-amber-400 bg-white p-8 transition-transform duration-300 group-hover:-translate-y-1">
                <div class="mb-4 flex items-center justify-between">
                    <span class="rounded-2xl bg-amber-50 p-3 text-2xl">🍔</span>
                    <span class="text-[10px] font-black uppercase tracking-[0.16em] text-amber-900/30">Food & Beverage</span>
                </div>
                <p class="text-4xl font-black text-amber-600 leading-none mb-1">{{ $foodOrders }}</p>
                <p class="text-xs font-bold uppercase tracking-tighter text-rose-900/50">Total Pesanan Tenant</p>
            </div>
        </div>
    </div>

    {{-- Quick Actions --}}
    <div class="rounded-[2rem] border border-rose-100 bg-rose-50 p-10">
        <h2 class="mb-8 flex items-center gap-3 text-2xl font-black tracking-tight text-rose-950">
            <span class="h-1 w-10 rounded-full bg-red-600"></span>
            Aksi Cepat
        </h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <a href="{{ route('admin.festivals.create') }}" class="flex flex-col items-center justify-center rounded-[1.75rem] border border-rose-100 bg-white p-6 transition-all group hover:border-red-500 hover:shadow-xl hover:shadow-red-200/40">
                <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-full bg-red-50 text-xl text-red-600 transition-transform group-hover:scale-110">✨</div>
                <span class="text-center text-sm font-black uppercase tracking-tighter text-rose-950">Buat Festival Baru</span>
            </a>

            <a href="{{ route('admin.festivals.index') }}" class="flex flex-col items-center justify-center rounded-[1.75rem] border border-rose-100 bg-white p-6 transition-all group hover:border-rose-950 hover:shadow-xl hover:shadow-rose-950/20">
                <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-full bg-rose-50 text-xl text-rose-950 transition-transform group-hover:scale-110">⚙️</div>
                <span class="text-center text-sm font-black uppercase tracking-tighter text-rose-950">Kelola Semua Acara</span>
            </a>
        </div>
    </div>
</div>
@endsection
