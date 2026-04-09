@extends('layouts.app')

@section('title', $festival->title)

@section('content')
<section class="site-container py-10">
    <a href="{{ route('home') }}" class="mb-5 inline-flex items-center gap-2 text-xs font-black uppercase tracking-[0.14em] text-rose-600 hover:text-rose-900">← Kembali ke daftar</a>

    <div class="overflow-hidden rounded-[2rem] border border-rose-200/40 bg-white/85 shadow-[0_30px_80px_-35px_rgba(190,24,93,0.45)] backdrop-blur-sm">
        <header class="relative overflow-hidden bg-gradient-to-br from-rose-900 via-red-700 to-orange-600 px-7 py-12 sm:px-10">
            <div class="absolute -right-14 top-0 h-40 w-40 rounded-full bg-white/10 blur-2xl"></div>
            <div class="absolute -left-16 bottom-0 h-40 w-40 rounded-full bg-black/20 blur-2xl"></div>

            <div class="relative z-10">
                <span class="inline-flex rounded-full border border-white/20 bg-white/10 px-4 py-1 text-[10px] font-black uppercase tracking-[0.2em] text-white">Festival detail</span>
                <h1 class="mt-5 text-4xl font-black leading-tight tracking-tight text-white sm:text-5xl">{{ $festival->title }}</h1>
                <div class="mt-5 flex flex-wrap items-center gap-3 text-sm text-rose-100/90">
                    <span class="rounded-full bg-black/20 px-4 py-2">📍 {{ $festival->location }}</span>
                    <span class="rounded-full bg-black/20 px-4 py-2">📅 {{ $festival->start_date->format('d M') }} - {{ $festival->end_date->format('d M Y') }}</span>
                </div>
            </div>
        </header>

        <div class="grid gap-8 p-7 sm:p-10 lg:grid-cols-[1fr_22rem]">
            <div>
                <h2 class="text-2xl font-black tracking-tight text-rose-950">Tentang Festival</h2>
                <p class="mt-4 text-[15px] leading-8 text-rose-900/75">{{ $festival->description }}</p>

                @if($festival->tenants->isNotEmpty())
                    <h3 class="mt-10 text-xl font-black tracking-tight text-rose-950">Tenant & menu</h3>
                    <div class="mt-5 grid gap-4 md:grid-cols-2">
                        @foreach($festival->tenants as $tenant)
                            <article class="rounded-2xl border border-rose-200/50 bg-rose-50/40 p-5 transition-all duration-300 hover:-translate-y-0.5 hover:shadow-lg hover:shadow-rose-200/40">
                                <div class="flex items-center justify-between gap-3">
                                    <h4 class="text-lg font-black tracking-tight text-rose-950">{{ $tenant->tenant_name }}</h4>
                                    <span class="rounded-full border border-rose-200 bg-white px-3 py-1 text-[10px] font-black uppercase tracking-[0.12em] text-rose-600">Booth {{ $tenant->booth_number }}</span>
                                </div>
                                <div class="mt-4 space-y-2 border-t border-rose-200/70 pt-4 text-sm">
                                    @foreach($tenant->menus as $menu)
                                        <div class="flex items-center justify-between gap-3 text-rose-900/75">
                                            <span>{{ $menu->menu_name }}</span>
                                            <span class="font-bold text-rose-950">Rp {{ number_format($menu->price, 0, ',', '.') }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif
            </div>

            <aside>
                <div class="sticky top-24 rounded-2xl border border-rose-200/60 bg-white p-6 shadow-lg shadow-rose-100/70">
                    <p class="text-[10px] font-black uppercase tracking-[0.2em] text-rose-400">Harga tiket</p>
                    <p class="mt-3 text-4xl font-black tracking-tight {{ $festival->is_free ? 'text-emerald-600' : 'text-rose-950' }}">
                        {{ $festival->is_free ? 'GRATIS' : 'Rp '.number_format($festival->tickets->first()->price ?? 0, 0, ',', '.') }}
                    </p>

                    @auth
                        <div class="mt-6 space-y-3">
                            @if($festival->is_free)
                                <form action="{{ route('festivals.claim-free', $festival->festival_id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="w-full rounded-xl bg-emerald-600 px-4 py-3 text-xs font-black uppercase tracking-[0.18em] text-white transition hover:bg-emerald-700">Ambil tiket gratis</button>
                                </form>
                            @else
                                <a href="{{ route('festivals.checkout', $festival->festival_id) }}" class="inline-flex w-full items-center justify-center rounded-xl bg-rose-950 px-4 py-3 text-xs font-black uppercase tracking-[0.18em] text-white transition hover:bg-rose-800">Beli tiket</a>
                            @endif

                            @if($festival->tenants->isNotEmpty())
                                <a href="{{ route('food.pre-order', $festival->festival_id) }}" class="inline-flex w-full items-center justify-center rounded-xl border border-rose-200 bg-white px-4 py-3 text-xs font-black uppercase tracking-[0.18em] text-rose-700 transition hover:bg-rose-50">Pre-order makanan</a>
                            @endif
                        </div>
                    @else
                        <div class="mt-6 rounded-xl border border-rose-200 bg-rose-50/50 p-4 text-sm leading-7 text-rose-900/75">
                            Login untuk memesan tiket dan mengakses pre-order makanan.
                            <a href="{{ route('login') }}" class="mt-3 inline-block text-xs font-black uppercase tracking-[0.16em] text-rose-700">Login sekarang</a>
                        </div>
                    @endauth
                </div>
            </aside>
        </div>
    </div>
</section>
@endsection
