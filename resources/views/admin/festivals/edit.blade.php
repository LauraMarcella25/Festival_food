@extends('layouts.admin')

@section('title', 'Edit Festival')

@section('content')
<div class="mx-auto max-w-4xl">
    {{-- Header Section --}}
    <div class="mb-6 flex items-center justify-between gap-4">
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.festivals.index') }}" class="flex h-10 w-10 items-center justify-center rounded-xl border border-rose-100 bg-white shadow-sm transition hover:bg-rose-50">
                <span class="text-rose-950 font-bold">←</span>
            </a>
            <div>
                <h2 class="text-3xl font-black tracking-tight text-rose-950">Edit <span class="text-red-600">Festival</span></h2>
                <p class="mt-2 text-xs font-bold uppercase tracking-[0.16em] text-rose-900/45">Perbarui detail acara "{{ $festival->title }}"</p>
            </div>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.festivals.update', $festival->festival_id) }}" class="space-y-7">
        @csrf
        @method('PUT')

        <div class="rounded-[2rem] border border-white bg-white p-10 shadow-2xl shadow-rose-200/40">
            <div class="space-y-7">

                {{-- Nama Festival --}}
                <div>
                          <label for="title" class="mb-3 ml-1 block text-xs font-black uppercase tracking-[0.18em] text-rose-950">Nama Festival *</label>
                    <input type="text" name="title" id="title" value="{{ old('title', $festival->title) }}"
                              class="w-full rounded-2xl border border-rose-100 bg-rose-50/50 px-6 py-4 font-semibold text-rose-950 outline-none transition-all focus:border-red-500 focus:ring-4 focus:ring-red-500/10 @error('title') border-red-500 @enderror"
                           required>
                    @error('title')
                        <p class="text-red-500 text-[10px] font-bold mt-2 ml-1 uppercase">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Deskripsi --}}
                <div>
                    <label for="description" class="mb-3 ml-1 block text-xs font-black uppercase tracking-[0.18em] text-rose-950">Deskripsi Acara *</label>
                    <textarea name="description" id="description" rows="5"
                              class="w-full rounded-2xl border border-rose-100 bg-rose-50/50 px-6 py-4 font-medium text-rose-950 outline-none transition-all focus:border-red-500 focus:ring-4 focus:ring-red-500/10 @error('description') border-red-500 @enderror"
                              required>{{ old('description', $festival->description) }}</textarea>
                    @error('description')
                        <p class="text-red-500 text-[10px] font-bold mt-2 ml-1 uppercase">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Lokasi --}}
                <div>
                          <label for="location" class="mb-3 ml-1 block text-xs font-black uppercase tracking-[0.18em] text-rose-950">📍 Lokasi *</label>
                    <input type="text" name="location" id="location" value="{{ old('location', $festival->location) }}"
                              class="w-full rounded-2xl border border-rose-100 bg-rose-50/50 px-6 py-4 font-semibold text-rose-950 outline-none transition-all focus:border-red-500 focus:ring-4 focus:ring-red-500/10 @error('location') border-red-500 @enderror"
                           required>
                    @error('location')
                        <p class="text-red-500 text-[10px] font-bold mt-2 ml-1 uppercase">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Grid Tanggal --}}
                <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                    <div>
                        <label for="start_date" class="mb-3 ml-1 block text-xs font-black uppercase tracking-[0.18em] text-rose-950">Tanggal Mulai *</label>
                        <input type="date" name="start_date" id="start_date" value="{{ old('start_date', $festival->start_date->format('Y-m-d')) }}"
                               class="w-full rounded-2xl border border-rose-100 bg-rose-50/50 px-6 py-4 font-semibold text-rose-950 outline-none transition-all focus:border-red-500 focus:ring-4 focus:ring-red-500/10 @error('start_date') border-red-500 @enderror"
                               required>
                    </div>

                    <div>
                        <label for="end_date" class="mb-3 ml-1 block text-xs font-black uppercase tracking-[0.18em] text-rose-950">Tanggal Selesai *</label>
                        <input type="date" name="end_date" id="end_date" value="{{ old('end_date', $festival->end_date->format('Y-m-d')) }}"
                               class="w-full rounded-2xl border border-rose-100 bg-rose-50/50 px-6 py-4 font-semibold text-rose-950 outline-none transition-all focus:border-red-500 focus:ring-4 focus:ring-red-500/10 @error('end_date') border-red-500 @enderror"
                               required>
                    </div>
                </div>

                {{-- Harga & Tiket --}}
                <div class="border-t border-rose-50 pt-6">
                    <div class="mb-6">
                        <label for="ticket_price" class="mb-3 ml-1 block text-xs font-black uppercase tracking-[0.18em] text-rose-950">Harga Tiket (Rp)</label>
                        <div class="relative">
                            <span class="absolute left-6 top-1/2 -translate-y-1/2 font-black text-rose-300">Rp</span>
                            <input type="number" name="ticket_price" id="ticket_price"
                                   value="{{ old('ticket_price', $festival->tickets->first()->price ?? 0) }}"
                                   min="0" step="1000"
                                   class="w-full rounded-2xl border border-rose-100 bg-rose-50/30 pl-14 pr-6 py-4 font-black text-rose-950 outline-none transition-all focus:border-red-500 focus:ring-4 focus:ring-red-500/10 @error('ticket_price') border-red-500 @enderror"
                                   required>
                        </div>
                        <p class="mt-2 ml-1 text-[10px] font-bold uppercase tracking-tight text-rose-900/45 italic">* Ketik 0 jika acara GRATIS</p>
                    </div>

                    {{-- Detail Tiket Berbasis JS --}}
                    <div id="ticket-details" class="{{ ($festival->tickets->first()->price ?? 0) > 0 ? '' : 'hidden' }} animate-in fade-in slide-in-from-top-4 duration-300">
                        <div class="grid grid-cols-1 gap-5 rounded-[1.75rem] border border-rose-100 bg-rose-50/30 p-6 md:grid-cols-2">
                            <div>
                                <label for="ticket_name" class="mb-3 ml-1 block text-xs font-black uppercase tracking-[0.18em] text-rose-950">Nama Jenis Tiket</label>
                                <input type="text" name="ticket_name" id="ticket_name"
                                       value="{{ old('ticket_name', $festival->tickets->first()->ticket_name ?? 'Tiket Reguler') }}"
                                       class="w-full rounded-xl border border-rose-100 bg-white px-6 py-3 font-semibold outline-none shadow-sm focus:border-red-500">
                            </div>

                            <div>
                                <label for="ticket_quota" class="mb-3 ml-1 block text-xs font-black uppercase tracking-[0.18em] text-rose-950">Kuota Tersedia</label>
                                <input type="number" name="ticket_quota" id="ticket_quota"
                                       value="{{ old('ticket_quota', $festival->tickets->first()->quota ?? 1000) }}"
                                       min="1"
                                       class="w-full rounded-xl border border-rose-100 bg-white px-6 py-3 font-semibold outline-none shadow-sm focus:border-red-500">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Action Buttons --}}
        <div class="flex flex-col gap-4 md:flex-row">
            <button type="submit" class="flex-1 rounded-2xl bg-rose-950 py-5 font-black text-white shadow-xl transition-all hover:-translate-y-1 hover:bg-black active:scale-95">
                Perbarui Festival 💾
            </button>
            <a href="{{ route('admin.festivals.index') }}" class="rounded-2xl border border-rose-100 bg-white px-10 py-5 text-center font-black text-rose-900 transition-all hover:bg-rose-50">
                Batalkan
            </a>
        </div>
    </form>
</div>

@push('scripts')
<script>
    const priceInput = document.getElementById('ticket_price');
    const ticketDetails = document.getElementById('ticket-details');

    function checkPrice() {
        const price = parseFloat(priceInput.value) || 0;
        if (price > 0) {
            ticketDetails.classList.remove('hidden');
        } else {
            ticketDetails.classList.add('hidden');
        }
    }

    priceInput.addEventListener('input', checkPrice);
    // Jalankan pengecekan awal saat halaman dimuat
    window.addEventListener('load', checkPrice);
</script>
@endpush
@endsection
