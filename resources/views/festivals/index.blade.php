@extends('layouts.app')

@section('title', 'Festival Makanan')

@section('content')
<section class="site-container pt-6 pb-12">
    <div class="relative overflow-hidden rounded-[2.2rem] border border-rose-200/40 bg-gradient-to-br from-rose-950 via-red-700 to-orange-600 px-6 py-12 sm:px-10 sm:py-14 shadow-[0_30px_80px_-30px_rgba(127,29,29,0.75)]">
        <div class="pointer-events-none absolute -right-14 -top-14 h-48 w-48 rounded-full bg-white/10 blur-2xl"></div>
        <div class="pointer-events-none absolute -left-10 bottom-0 h-44 w-44 rounded-full bg-black/20 blur-2xl"></div>
        <div class="relative z-10 grid gap-10 lg:grid-cols-[1.15fr_0.85fr]">
            <div>
                <span class="inline-flex rounded-full border border-white/20 bg-white/10 px-4 py-1 text-[10px] font-black uppercase tracking-[0.24em] text-rose-100">Festival Explorer</span>
                <h1 class="mt-5 max-w-3xl text-4xl font-black leading-[0.95] tracking-tight text-white sm:text-6xl">Temukan festival kuliner paling seru di Indonesia.</h1>
                <p class="mt-5 max-w-2xl text-base leading-8 text-rose-100/80">Lihat agenda festival, booking tiket, dan pre-order tenant favorit tanpa alur yang rumit.</p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="#festivals" class="btn btn-primary">Lihat Festival</a>
                    <a href="#faq" class="btn btn-outline !border-white/40 !bg-white/10 !text-white">FAQ</a>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3 self-end">
                <div class="rounded-2xl border border-white/20 bg-white/10 p-4 backdrop-blur-sm">
                    <p class="text-[10px] font-black uppercase tracking-[0.2em] text-rose-100/70">Destinasi</p>
                    <p class="mt-3 text-2xl font-black text-white">20+</p>
                </div>
                <div class="rounded-2xl border border-white/20 bg-white/10 p-4 backdrop-blur-sm">
                    <p class="text-[10px] font-black uppercase tracking-[0.2em] text-rose-100/70">Event pilihan</p>
                    <p class="mt-3 text-2xl font-black text-white">Premium</p>
                </div>
                <div class="col-span-2 rounded-2xl border border-white/20 bg-black/20 p-4 backdrop-blur-sm">
                    <p class="text-[10px] font-black uppercase tracking-[0.2em] text-rose-100/70">User flow</p>
                    <p class="mt-3 text-lg font-extrabold text-white">Booking tiket + pre-order makanan dalam satu akun.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="site-container pb-16">
    <div class="grid gap-4 md:grid-cols-3">
        @php
            $highlights = [
                ['title' => 'Curated tenants', 'desc' => 'Tenant pilihan dengan menu viral dan lokal terbaik.', 'tag' => 'Food First'],
                ['title' => 'Easy booking', 'desc' => 'Checkout cepat dengan invoice terstruktur.', 'tag' => 'Fast Flow'],
                ['title' => 'Realtime access', 'desc' => 'Riwayat tiket dan makanan tersimpan rapi.', 'tag' => 'No Friction'],
            ];
        @endphp
        @foreach($highlights as $item)
            <article class="rounded-[1.6rem] border border-rose-200/50 bg-white/80 p-6 backdrop-blur-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-xl hover:shadow-rose-200/40">
                <p class="text-[10px] font-black uppercase tracking-[0.2em] text-rose-500">{{ $item['tag'] }}</p>
                <h3 class="mt-4 text-2xl font-black text-rose-950">{{ $item['title'] }}</h3>
                <p class="mt-3 text-sm leading-7 text-rose-900/70">{{ $item['desc'] }}</p>
            </article>
        @endforeach
    </div>
</section>

<section class="site-container pb-20" id="festivals">
    <div class="mb-10 flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
        <div>
            <span class="text-[10px] font-black uppercase tracking-[0.2em] text-rose-500">Festival Lineup</span>
            <h2 class="mt-2 text-4xl font-black tracking-tight text-rose-950 sm:text-5xl">Daftar Festival</h2>
        </div>
        <a href="#faq" class="text-xs font-black uppercase tracking-[0.18em] text-rose-700 hover:text-rose-950">Butuh bantuan? lihat FAQ</a>
    </div>

    <div class="grid grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-3">
        @forelse($festivals as $festival)
            <article class="group overflow-hidden rounded-[1.8rem] border border-rose-200/50 bg-white/85 p-6 backdrop-blur-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-2xl hover:shadow-rose-200/40">
                <div class="flex items-start justify-between gap-3">
                    <div class="inline-flex h-11 w-11 items-center justify-center rounded-xl bg-gradient-to-br from-rose-600 to-orange-500 text-white shadow-lg">🎪</div>
                    <span class="rounded-full px-3 py-1 text-[10px] font-black uppercase tracking-[0.14em] {{ $festival->is_free ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-rose-50 text-rose-700 border border-rose-200' }}">
                        {{ $festival->is_free ? 'Gratis' : 'Berbayar' }}
                    </span>
                </div>

                <h3 class="mt-6 text-2xl font-black leading-tight tracking-tight text-rose-950">{{ $festival->title }}</h3>
                <div class="mt-5 space-y-2 text-sm text-rose-900/70">
                    <p>📍 {{ $festival->location }}</p>
                    <p>📅 {{ $festival->start_date->format('d M') }} - {{ $festival->end_date->format('d M Y') }}</p>
                </div>

                <div class="mt-6 flex items-center justify-between border-t border-rose-100/80 pt-5">
                    <p class="text-lg font-black text-rose-950">
                        {{ $festival->is_free ? 'GRATIS' : 'Rp '.number_format($festival->tickets->first()->price ?? 0, 0, ',', '.') }}
                    </p>
                    <a href="{{ route('festivals.show', $festival) }}" class="text-[11px] font-black uppercase tracking-[0.16em] text-rose-600">Detail</a>
                </div>

                <a href="{{ auth()->check() ? route('festivals.checkout', $festival) : route('login') }}" class="mt-5 inline-flex w-full items-center justify-center rounded-xl bg-rose-950 px-4 py-3 text-xs font-black uppercase tracking-[0.18em] text-white transition hover:bg-rose-800">
                    {{ auth()->check() ? 'Beli Tiket' : 'Login untuk beli' }}
                </a>
            </article>
        @empty
            <div class="col-span-full rounded-[1.8rem] border border-dashed border-rose-300 bg-white/70 py-16 text-center">
                <p class="text-sm font-bold uppercase tracking-[0.18em] text-rose-400">Belum ada festival tersedia</p>
            </div>
        @endforelse
    </div>
</section>

<section class="site-container pb-20" id="faq">
    <div class="rounded-[1.8rem] border border-rose-200/60 bg-white/80 p-6 sm:p-10 backdrop-blur-sm">
        <div class="mb-8">
            <span class="text-[10px] font-black uppercase tracking-[0.2em] text-rose-500">Help Center</span>
            <h2 class="mt-2 text-3xl font-black tracking-tight text-rose-950 sm:text-4xl">Pertanyaan Populer</h2>
        </div>

        <div class="space-y-3">
            @php
                $faqs = [
                    ['q' => 'Bagaimana cara membeli tiket festival?', 'a' => 'Pilih festival, klik beli tiket, tentukan jumlah, dan lanjutkan pembayaran sampai invoice terbit.'],
                    ['q' => 'Bisakah saya pre-order makanan?', 'a' => 'Bisa. Setelah login, buka festival detail dan pilih menu pre-order dari tenant yang tersedia.'],
                    ['q' => 'Metode pembayaran apa yang tersedia?', 'a' => 'Sistem mendukung metode digital umum sesuai integrasi pembayaran yang aktif di aplikasi.']
                ];
            @endphp

            @foreach($faqs as $faq)
                <details class="group overflow-hidden rounded-2xl border border-rose-100 bg-rose-50/40">
                    <summary class="cursor-pointer list-none px-5 py-4 text-sm font-black tracking-wide text-rose-950 flex items-center justify-between">
                        {{ $faq['q'] }}
                        <span class="text-rose-400 transition-transform group-open:rotate-180">⌄</span>
                    </summary>
                    <p class="border-t border-rose-100 px-5 py-4 text-sm leading-7 text-rose-900/70">{{ $faq['a'] }}</p>
                </details>
            @endforeach
        </div>
    </div>
</section>

@endsection
