@extends('layouts.app')

@section('title', 'Checkout Tiket')

@section('content')
{{-- Container Utama dengan Latar Belakang Pink --}}
<div class="min-h-screen bg-gradient-to-br from-rose-50 via-pink-100 to-rose-50 py-16 px-6">
    <div class="max-w-2xl mx-auto">

        {{-- Tombol Kembali --}}
        <a href="{{ route('festivals.show', $festival->festival_id) }}" class="inline-flex items-center gap-2 text-rose-600 font-bold mb-6 hover:gap-3 transition-all">
            <span>←</span> Kembali ke Detail
        </a>

        <div class="bg-white rounded-[2.5rem] shadow-2xl shadow-rose-200/50 overflow-hidden border border-white">
            {{-- Header Checkout --}}
            <div class="bg-rose-950 p-8 text-center">
                <h2 class="text-3xl font-black text-white">Konfirmasi <span class="text-red-500">Tiket</span></h2>
                <p class="text-rose-200/70 text-sm mt-2">Selesaikan pembayaran untuk mengamankan slot Anda</p>
            </div>

            <div class="p-8 md:p-10">
                {{-- Info Festival (Ringkasan) --}}
                <div class="mb-8 p-6 bg-rose-50/50 rounded-3xl border border-rose-100">
                    <h3 class="text-xl font-black text-rose-950 mb-3">{{ $festival->title }}</h3>
                    <div class="space-y-2 text-sm font-medium text-rose-900/70">
                        <p class="flex items-center gap-2"><span>📍</span> {{ $festival->location }}</p>
                        <p class="flex items-center gap-2"><span>📅</span> {{ $festival->start_date->format('d M Y') }} - {{ $festival->end_date->format('d M Y') }}</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('festivals.checkout', $festival->festival_id) }}">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        {{-- Jenis Tiket --}}
                        <div>
                            <label class="block text-xs font-black text-rose-950 uppercase tracking-widest mb-2 px-1">Jenis Tiket</label>
                            <div class="w-full px-5 py-4 bg-rose-50/30 border border-rose-100 rounded-2xl text-rose-900 font-bold">
                                {{ $ticket->ticket_name }}
                            </div>
                        </div>

                        {{-- Harga Satuan --}}
                        <div>
                            <label class="block text-xs font-black text-rose-950 uppercase tracking-widest mb-2 px-1">Harga Satuan</label>
                            <div class="w-full px-5 py-4 bg-rose-50/30 border border-rose-100 rounded-2xl text-rose-900 font-bold">
                                Rp {{ number_format($ticket->price, 0, ',', '.') }}
                            </div>
                        </div>
                    </div>

                    {{-- Input Jumlah --}}
                    <div class="mb-8">
                        <label for="quantity" class="block text-xs font-black text-rose-950 uppercase tracking-widest mb-2 px-1">Jumlah Tiket</label>
                        <div class="relative">
                            <input type="number" name="quantity" id="quantity" min="1" max="{{ $ticket->quota }}" value="1"
                                   class="w-full px-5 py-4 border-2 border-rose-100 rounded-2xl focus:ring-4 focus:ring-rose-200 focus:border-red-500 transition-all font-bold text-rose-950 @error('quantity') border-red-500 @enderror"
                                   required>
                            <span class="absolute right-4 top-1/2 -translate-y-1/2 text-xs font-bold text-rose-400 bg-rose-50 px-3 py-1 rounded-full border border-rose-100">
                                Sisa: {{ $ticket->quota }}
                            </span>
                        </div>
                        @error('quantity')
                            <p class="text-red-500 text-xs font-bold mt-2 ml-1">⚠️ {{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Total Harga Banner --}}
                    <div class="mb-10 p-8 bg-gradient-to-r from-red-600 to-rose-500 rounded-[2rem] text-white shadow-lg shadow-red-200">
                        <div class="flex justify-between items-center">
                            <span class="text-sm font-bold uppercase tracking-widest opacity-80">Total Pembayaran</span>
                            <span class="text-3xl font-black" id="total-price">
                                Rp {{ number_format($ticket->price, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>

                    {{-- Tombol Aksi --}}
                    <div class="flex flex-col sm:flex-row gap-4">
                        <button type="submit" class="flex-1 bg-rose-950 text-white font-black py-5 rounded-2xl hover:bg-black transition-all shadow-xl hover:-translate-y-1">
                            Bayar Sekarang 💳
                        </button>
                        <a href="{{ route('festivals.show', $festival->festival_id) }}"
                           class="flex-1 text-center bg-white text-rose-600 border-2 border-rose-100 font-bold py-5 rounded-2xl hover:bg-rose-50 transition-all shadow-sm">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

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
