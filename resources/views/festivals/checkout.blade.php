@extends('layouts.app')

@section('title', 'Checkout Tiket')

@section('content')
<section class="site-container py-10">
    <a href="{{ route('festivals.show', $festival->festival_id) }}" class="mb-5 inline-flex items-center gap-2 text-xs font-black uppercase tracking-[0.14em] text-rose-600 hover:text-rose-900">← Kembali ke detail</a>

    <div class="mx-auto max-w-3xl overflow-hidden rounded-[2rem] border border-rose-200/50 bg-white/90 shadow-[0_32px_80px_-40px_rgba(190,24,93,0.6)] backdrop-blur-sm">
        <header class="bg-gradient-to-r from-rose-900 via-red-700 to-orange-600 px-7 py-9 text-white sm:px-10">
            <p class="text-[10px] font-black uppercase tracking-[0.2em] text-rose-100/80">Ticket checkout</p>
            <h2 class="mt-3 text-3xl font-black tracking-tight">Konfirmasi Tiket</h2>
            <p class="mt-2 text-sm text-rose-100/85">Selesaikan pembayaran untuk mengamankan slot festival Anda.</p>
        </header>

        <div class="p-7 sm:p-10">
            <div class="mb-7 rounded-2xl border border-rose-200/60 bg-rose-50/40 p-5">
                <h3 class="text-xl font-black tracking-tight text-rose-950">{{ $festival->title }}</h3>
                <div class="mt-3 space-y-1 text-sm text-rose-900/70">
                    <p>📍 {{ $festival->location }}</p>
                    <p>📅 {{ $festival->start_date->format('d M Y') }} - {{ $festival->end_date->format('d M Y') }}</p>
                </div>
            </div>

            <form method="POST" action="{{ route('festivals.checkout', $festival->festival_id) }}" class="space-y-6">
                @csrf

                <div class="grid gap-4 sm:grid-cols-2">
                    <div class="rounded-xl border border-rose-200/60 bg-white p-4">
                        <p class="text-[10px] font-black uppercase tracking-[0.2em] text-rose-400">Jenis tiket</p>
                        <p class="mt-2 font-bold text-rose-950">{{ $ticket->ticket_name }}</p>
                    </div>
                    <div class="rounded-xl border border-rose-200/60 bg-white p-4">
                        <p class="text-[10px] font-black uppercase tracking-[0.2em] text-rose-400">Harga satuan</p>
                        <p class="mt-2 font-bold text-rose-950">Rp {{ number_format($ticket->price, 0, ',', '.') }}</p>
                    </div>
                </div>

                <div>
                    <label for="quantity" class="text-[10px] font-black uppercase tracking-[0.2em] text-rose-500">Jumlah tiket</label>
                    <div class="relative mt-2">
                        <input type="number" name="quantity" id="quantity" min="1" max="{{ $ticket->quota }}" value="1" class="w-full rounded-xl border border-rose-200 bg-white px-4 py-3 font-bold text-rose-950 outline-none transition focus:border-rose-500 focus:ring-4 focus:ring-rose-200/60 @error('quantity') border-red-500 @enderror" required>
                        <span class="absolute right-3 top-1/2 -translate-y-1/2 rounded-full border border-rose-200 bg-rose-50 px-2 py-1 text-[10px] font-black uppercase tracking-[0.1em] text-rose-400">Sisa {{ $ticket->quota }}</span>
                    </div>
                    @error('quantity')
                        <p class="mt-2 text-xs font-bold text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="rounded-2xl bg-rose-950 px-5 py-5 text-white">
                    <div class="flex items-center justify-between gap-4">
                        <span class="text-xs font-black uppercase tracking-[0.2em] text-rose-200">Total pembayaran</span>
                        <span class="text-3xl font-black tracking-tight" id="total-price">Rp {{ number_format($ticket->price, 0, ',', '.') }}</span>
                    </div>
                </div>

                <div class="grid gap-3 sm:grid-cols-2">
                    <button type="submit" class="rounded-xl bg-rose-600 px-4 py-3 text-xs font-black uppercase tracking-[0.18em] text-white transition hover:bg-rose-700">Bayar sekarang</button>
                    <a href="{{ route('festivals.show', $festival->festival_id) }}" class="inline-flex items-center justify-center rounded-xl border border-rose-200 bg-white px-4 py-3 text-xs font-black uppercase tracking-[0.18em] text-rose-700 transition hover:bg-rose-50">Batal</a>
                </div>
            </form>
        </div>
    </div>
</section>

@push('scripts')
<script>
    document.getElementById('quantity').addEventListener('input', function() {
        const quantity = parseInt(this.value) || 0;
        const price = {{ $ticket->price }};
        const total = quantity * price;
        document.getElementById('total-price').textContent = 'Rp ' + total.toLocaleString('id-ID');
    });
</script>
@endpush
@endsection
