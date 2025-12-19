@extends('layouts.app')

@section('title', 'Festival Makanan')

@section('content')

<section class="relative w-full overflow-hidden bg-white">
    <div class="w-full">
        {{-- Banner Image Container tanpa max-width agar full ke pinggir layar --}}
        <div class="relative w-full group">
            {{-- Image dengan w-full (lebar 100%) dan h-auto agar proporsional --}}
            <img src="banner.jpg"
                 alt="Festival Makanan Indonesia Banner"
                 class="w-full h-auto min-h-[300px] object-cover shadow-2xl transition-transform duration-700 group-hover:scale-[1.01]">

            {{-- Overlay halus agar gambar lebih menyatu dengan konten bawah --}}
            <div class="absolute inset-0 bg-gradient-to-t from-white/20 to-transparent"></div>
        </div>
    </div>

    {{-- Container untuk Tombol CTA agar tetap rapi di tengah --}}
    <div class="max-w-6xl mx-auto px-6 -mt-8 md:-mt-12 relative z-20">
        <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
            <a href="#festivals" class="group inline-flex items-center justify-center gap-3 bg-red-600 text-black px-10 py-4 rounded-2xl font-bold text-lg hover:bg-red-700 transition-all shadow-xl hover:-translate-y-1">
                <span>🎪</span>
                <span>Lihat Semua Festival</span>
            </a>
            <a href="#faq" class="inline-flex items-center justify-center gap-2 bg-white text-rose-600 border-2 border-rose-100 px-10 py-4 rounded-2xl font-bold text-lg hover:bg-rose-50 transition shadow-md">
                <span>❓</span>
                <span>FAQ</span>
            </a>
        </div>
    </div>
</section>
{{-- ================= HIGHLIGHT SECTION ================= --}}
<section class="bg-rose-50/50 py-20">
    <div class="max-w-6xl mx-auto px-6 text-center">

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-left">
            @php
                $highlights = [
                    ['icon' => '🍔', 'title' => 'Amazing Culinary', 'desc' => 'Tenant makanan favorit & viral dari seluruh Indonesia', 'tag' => '100+ Tenant Pilihan ✨'],
                    ['icon' => '📍', 'title' => 'Best Location', 'desc' => 'Lokasi strategis & nyaman dengan akses mudah', 'tag' => 'Di Kota-kota Besar 🏙️'],
                    ['icon' => '🎟️', 'title' => 'Best Ticket Price', 'desc' => 'Gratis & harga terjangkau untuk semua kalangan', 'tag' => 'Mulai dari GRATIS! 🎉']
                ];
            @endphp
            @foreach($highlights as $item)
            <div class="bg-white rounded-[2rem] p-8 shadow-sm border border-rose-100 hover:shadow-xl transition-all duration-300 group">
                <div class="w-16 h-16 bg-rose-50 rounded-2xl flex items-center justify-center text-3xl mb-6 group-hover:scale-110 transition-transform">{{ $item['icon'] }}</div>
                <h3 class="text-xl font-bold text-rose-950 mb-3">{{ $item['title'] }}</h3>
                <p class="text-rose-900/60 text-sm mb-6 leading-relaxed">{{ $item['desc'] }}</p>
                <span class="text-[10px] text-red-600 font-black bg-red-50 px-3 py-1.5 rounded-lg tracking-widest uppercase">{{ $item['tag'] }}</span>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ================= FESTIVAL LIST ================= --}}
<section class="max-w-7xl mx-auto px-6 py-24" id="festivals">
    <div class="text-center mb-16">
        <span class="text-red-600 font-black tracking-[0.3em] text-xs uppercase">🔥 Pilihan Terbaik</span>
        <h2 class="text-4xl md:text-5xl font-black text-rose-950 mt-4 tracking-tighter">Daftar Festival</h2>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
        @forelse($festivals as $festival)
        <div class="bg-white rounded-[2.5rem] shadow-sm border border-rose-100 overflow-hidden hover:shadow-2xl transition-all duration-500 group">
            <div class="p-8">
                <div class="flex justify-between items-start mb-6">
                    <div class="w-12 h-12 bg-rose-950 rounded-xl flex items-center justify-center text-xl shadow-lg group-hover:rotate-12 transition-transform">🎪</div>
                    @if($festival->is_free)
                        <span class="bg-emerald-100 text-emerald-700 px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest">Gratis</span>
                    @endif
                </div>

                <h3 class="text-2xl font-black text-rose-950 mb-4 leading-tight">{{ $festival->title }}</h3>

                <div class="space-y-3 mb-8">
                    <p class="flex items-center gap-3 text-rose-900/70 text-sm font-medium">
                        <span class="opacity-50">📍</span> {{ $festival->location }}
                    </p>
                    <p class="flex items-center gap-3 text-rose-900/70 text-sm font-medium">
                        <span class="opacity-50">📅</span> {{ $festival->start_date->format('d M') }} - {{ $festival->end_date->format('d M Y') }}
                    </p>
                </div>

                <div class="flex items-center justify-between pt-6 border-t border-rose-50 mb-6">
                    <span class="font-black text-xl text-rose-950">
                        {{ $festival->is_free ? 'GRATIS' : 'Rp '.number_format($festival->tickets->first()->price ?? 0, 0, ',', '.') }}
                    </span>
                    <a href="{{ route('festivals.show', $festival) }}" class="text-red-600 font-black text-xs uppercase tracking-widest hover:underline">Detail →</a>
                </div>

                <a href="{{ auth()->check() ? route('festivals.checkout', $festival) : route('login') }}"
                   class="block text-center bg-rose-950 text-black py-4 rounded-2xl font-black uppercase tracking-widest text-sm hover:bg-black transition-all shadow-lg active:scale-95">
                    {{ auth()->check() ? 'Beli Tiket Sekarang' : 'Login untuk Beli' }}
                </a>
            </div>
        </div>
        @empty
        <div class="col-span-full text-center py-24 bg-rose-50/50 rounded-[3rem] border-4 border-dashed border-rose-100">
            <span class="text-6xl mb-4 block">🏝️</span>
            <p class="text-rose-900/40 font-black uppercase tracking-widest">Belum ada festival tersedia saat ini.</p>
        </div>
        @endforelse
    </div>
</section>

{{-- ================= FAQ SECTION ================= --}}
<section class="max-w-4xl mx-auto px-6 mb-24" id="faq">
    <div class="text-center mb-16">
        <h2 class="text-4xl font-black text-rose-950 mb-4 tracking-tighter italic">F.A.Q.</h2>
        <div class="w-16 h-1.5 bg-red-600 mx-auto rounded-full mb-6"></div>
        <p class="text-rose-900/50 font-medium uppercase tracking-widest text-sm">Pertanyaan yang sering ditanyakan</p>
    </div>

    <div class="space-y-4">
        @php
            $faqs = [
                ['q' => 'Bagaimana cara membeli tiket festival?', 'a' => 'Pilih festival yang Anda inginkan, klik tombol Beli Tiket, lakukan pembayaran, dan e-tiket akan otomatis muncul di dashboard akun Anda.'],
                ['q' => 'Apakah saya bisa berfoto di area festival?', 'a' => 'Tentu saja! Kami menyediakan banyak spot Instagrammable dan area khusus konten kreator.'],
                ['q' => 'Metode pembayaran apa saja yang tersedia?', 'a' => 'Kami mendukung pembayaran via QRIS, E-Wallet (OVO/Dana), dan Transfer Bank seluruh Indonesia.']
            ];
        @endphp

        @foreach($faqs as $faq)
        <details class="group bg-white border border-rose-100 rounded-[1.5rem] overflow-hidden shadow-sm hover:shadow-md transition-all">
            <summary class="flex items-center justify-between p-6 cursor-pointer list-none font-black text-rose-950 hover:bg-rose-50/30">
                {{ $faq['q'] }}
                <span class="text-red-600 transition-transform group-open:rotate-180 text-xs">▼</span>
            </summary>
            <div class="px-6 pb-6 text-rose-900/60 text-sm leading-relaxed border-t border-rose-50/50 pt-4">
                {{ $faq['a'] }}
            </div>
        </details>
        @endforeach
    </div>
</section>

{{-- ================= BOTTOM CTA ================= --}}
<section class="max-w-6xl mx-auto px-6 mb-24">
    <div class="bg-rose-950 rounded-[3rem] py-20 px-8 text-center shadow-2xl relative overflow-hidden group">
        {{-- Background Decoration --}}
        <div class="absolute top-0 right-0 w-64 h-64 bg-red-600/10 rounded-full blur-3xl group-hover:scale-150 transition-transform duration-1000"></div>

        <div class="relative z-10">
            <h2 class="text-4xl md:text-5xl font-black mb-6 italic text-white tracking-tighter">Siap Berburu Kuliner? 🍽️</h2>
            <p class="text-rose-100/60 text-lg mb-10 max-w-2xl mx-auto font-medium">Daftarkan dirimu sekarang dan jangan lewatkan pengalaman kuliner terbaik tahun ini!</p>
            <a href="#festivals" class="inline-block bg-white text-rose-950 px-12 py-5 rounded-2xl font-black text-lg hover:scale-105 hover:bg-red-50 transition-all shadow-xl">
                MULAI JELAJAHI 🎪
            </a>
        </div>
    </div>
</section>

@endsection
