@extends('layouts.app')

@section('title', 'Pre-order Makanan')

@section('content')
<section class="site-container py-10">
    <div class="mb-10">
        <span class="text-[10px] font-black uppercase tracking-[0.2em] text-rose-500">Food pre-order</span>
        <h1 class="mt-2 text-4xl font-black tracking-tight text-rose-950 sm:text-5xl">Pre-order Makanan</h1>
        <p class="mt-3 text-sm text-rose-900/70">Festival: <span class="font-black text-rose-950">{{ $festival->title }}</span></p>
    </div>

    @if($festival->tenants->isEmpty())
        <div class="rounded-[1.8rem] border border-rose-200/50 bg-white/80 p-14 text-center">
            <h3 class="text-2xl font-black tracking-tight text-rose-950">Belum ada tenant</h3>
            <p class="mt-3 text-sm text-rose-900/65">Nantikan tenant kuliner favorit Anda di festival ini.</p>
        </div>
    @else
        <form method="POST" action="{{ route('food.checkout', $festival->festival_id) }}">
            @csrf

            <div class="space-y-6">
                @foreach($festival->tenants as $tenant)
                    @if($tenant->menus->where('is_available', true)->isNotEmpty())
                        <article class="overflow-hidden rounded-[1.8rem] border border-rose-200/50 bg-white/85 p-6 transition-all duration-300 hover:shadow-xl hover:shadow-rose-100/70 sm:p-8">
                            <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
                                <div>
                                    <h3 class="text-2xl font-black tracking-tight text-rose-950">{{ $tenant->tenant_name }}</h3>
                                    <p class="mt-1 text-sm text-rose-900/70">Booth {{ $tenant->booth_number }}</p>
                                </div>
                                <span class="rounded-full border border-rose-200 bg-rose-50 px-3 py-1 text-[10px] font-black uppercase tracking-[0.14em] text-rose-600">menu tersedia</span>
                            </div>

                            <div class="space-y-3">
                                @foreach($tenant->menus->where('is_available', true) as $index => $menu)
                                    <div class="grid items-center gap-3 rounded-xl border border-rose-100/80 bg-rose-50/40 p-4 sm:grid-cols-[1fr_auto]">
                                        <div>
                                            <p class="font-bold text-rose-950">{{ $menu->menu_name }}</p>
                                            <p class="mt-1 text-sm font-black text-rose-700">Rp {{ number_format($menu->price, 0, ',', '.') }}</p>
                                        </div>

                                        <div class="flex items-center gap-2 rounded-xl border border-rose-200 bg-white px-3 py-2">
                                            <input type="hidden" name="menus[{{ $index }}][menu_id]" value="{{ $menu->menu_id }}">
                                            <label class="text-[10px] font-black uppercase tracking-[0.14em] text-rose-400">Qty</label>
                                            <input type="number" name="menus[{{ $index }}][quantity]" min="0" value="0" class="w-14 border-none bg-transparent text-center text-sm font-black text-rose-950 outline-none">
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </article>
                    @endif
                @endforeach
            </div>

            @if($festival->tenants->flatMap->menus->where('is_available', true)->isEmpty())
                <div class="mt-6 rounded-[1.8rem] border border-rose-200/60 bg-white/80 p-10 text-center">
                    <p class="font-bold text-rose-900/75">Saat ini belum ada menu yang bisa dipesan.</p>
                </div>
            @else
                <div class="mt-10 grid gap-3 sm:grid-cols-2">
                    <a href="{{ route('festivals.show', $festival->festival_id) }}" class="inline-flex items-center justify-center rounded-xl border border-rose-200 bg-white px-4 py-3 text-xs font-black uppercase tracking-[0.18em] text-rose-700 transition hover:bg-rose-50">Batal</a>
                    <button type="submit" class="rounded-xl bg-rose-600 px-4 py-3 text-xs font-black uppercase tracking-[0.18em] text-white transition hover:bg-rose-700">Lanjut checkout</button>
                </div>
            @endif
        </form>
    @endif
</section>
@endsection
