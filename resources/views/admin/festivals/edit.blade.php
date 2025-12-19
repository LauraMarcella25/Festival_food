@extends('layouts.admin')

@section('title', 'Edit Festival')

@section('content')
<div class="max-w-4xl mx-auto">
    {{-- Header Section --}}
    <div class="mb-8 flex items-center justify-between">
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.festivals.index') }}" class="w-10 h-10 bg-white border border-rose-100 rounded-xl flex items-center justify-center hover:bg-rose-50 transition shadow-sm">
                <span class="text-rose-950 font-bold">←</span>
            </a>
            <div>
                <h2 class="text-3xl font-black text-rose-950 tracking-tighter">Edit <span class="text-red-600">Festival</span></h2>
                <p class="text-rose-900/40 text-xs font-bold uppercase tracking-widest mt-1">Perbarui detail acara "{{ $festival->title }}"</p>
            </div>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.festivals.update', $festival->festival_id) }}" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="bg-white rounded-[2.5rem] shadow-2xl shadow-rose-200/40 p-10 border border-white">
            <div class="space-y-8">

                {{-- Nama Festival --}}
                <div>
                    <label for="title" class="block text-xs font-black text-rose-950 uppercase tracking-widest mb-3 ml-1">Nama Festival *</label>
                    <input type="text" name="title" id="title" value="{{ old('title', $festival->title) }}"
                           class="w-full px-6 py-4 bg-rose-50/50 border border-rose-100 rounded-2xl focus:ring-4 focus:ring-red-500/10 focus:border-red-500 outline-none transition-all font-semibold text-rose-950 @error('title') border-red-500 @enderror"
                           required>
                    @error('title')
                        <p class="text-red-500 text-[10px] font-bold mt-2 ml-1 uppercase">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Deskripsi --}}
                <div>
                    <label for="description" class="block text-xs font-black text-rose-950 uppercase tracking-widest mb-3 ml-1">Deskripsi Acara *</label>
                    <textarea name="description" id="description" rows="5"
                              class="w-full px-6 py-4 bg-rose-50/50 border border-rose-100 rounded-2xl focus:ring-4 focus:ring-red-500/10 focus:border-red-500 outline-none transition-all font-medium text-rose-950 @error('description') border-red-500 @enderror"
                              required>{{ old('description', $festival->description) }}</textarea>
                    @error('description')
                        <p class="text-red-500 text-[10px] font-bold mt-2 ml-1 uppercase">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Lokasi --}}
                <div>
                    <label for="location" class="block text-xs font-black text-rose-950 uppercase tracking-widest mb-3 ml-1">📍 Lokasi *</label>
                    <input type="text" name="location" id="location" value="{{ old('location', $festival->location) }}"
                           class="w-full px-6 py-4 bg-rose-50/50 border border-rose-100 rounded-2xl focus:ring-4 focus:ring-red-500/10 focus:border-red-500 outline-none transition-all font-semibold text-rose-950 @error('location') border-red-500 @enderror"
                           required>
                    @error('location')
                        <p class="text-red-500 text-[10px] font-bold mt-2 ml-1 uppercase">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Grid Tanggal --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="start_date" class="block text-xs font-black text-rose-950 uppercase tracking-widest mb-3 ml-1">Tanggal Mulai *</label>
                        <input type="date" name="start_date" id="start_date" value="{{ old('start_date', $festival->start_date->format('Y-m-d')) }}"
                               class="w-full px-6 py-4 bg-rose-50/50 border border-rose-100 rounded-2xl focus:ring-4 focus:ring-red-500/10 focus:border-red-500 outline-none transition-all font-semibold text-rose-950 @error('start_date') border-red-500 @enderror"
                               required>
                    </div>

                    <div>
                        <label for="end_date" class="block text-xs font-black text-rose-950 uppercase tracking-widest mb-3 ml-1">Tanggal Selesai *</label>
                        <input type="date" name="end_date" id="end_date" value="{{ old('end_date', $festival->end_date->format('Y-m-d')) }}"
                               class="w-full px-6 py-4 bg-rose-50/50 border border-rose-100 rounded-2xl focus:ring-4 focus:ring-red-500/10 focus:border-red-500 outline-none transition-all font-semibold text-rose-950 @error('end_date') border-red-500 @enderror"
                               required>
                    </div>
                </div>

                {{-- Harga & Tiket --}}
                <div class="pt-6 border-t border-rose-50">
                    <div class="mb-6">
                        <label for="ticket_price" class="block text-xs font-black text-rose-950 uppercase tracking-widest mb-3 ml-1">Harga Tiket (Rp)</label>
                        <div class="relative">
                            <span class="absolute left-6 top-1/2 -translate-y-1/2 font-bold text-rose-300">Rp</span>
                            <input type="number" name="ticket_price" id="ticket_price"
                                   value="{{ old('ticket_price', $festival->tickets->first()->price ?? 0) }}"
                                   min="0" step="1000"
                                   class="w-full pl-14 pr-6 py-4 bg-rose-50/30 border border-rose-100 rounded-2xl focus:ring-4 focus:ring-red-500/10 focus:border-red-500 outline-none transition-all font-black text-rose-950 @error('ticket_price') border-red-500 @enderror"
                                   required>
                        </div>
                        <p class="text-[10px] text-rose-900/40 font-bold uppercase mt-2 ml-1 tracking-tight italic">* Ketik 0 jika acara GRATIS</p>
                    </div>

                    {{-- Detail Tiket Berbasis JS --}}
                    <div id="ticket-details" class="{{ ($festival->tickets->first()->price ?? 0) > 0 ? '' : 'hidden' }} animate-in fade-in slide-in-from-top-4 duration-300">
                        <div class="p-6 bg-rose-50/30 rounded-3xl border border-rose-100 grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="ticket_name" class="block text-xs font-black text-rose-950 uppercase tracking-widest mb-3 ml-1">Nama Jenis Tiket</label>
                                <input type="text" name="ticket_name" id="ticket_name"
                                       value="{{ old('ticket_name', $festival->tickets->first()->ticket_name ?? 'Tiket Reguler') }}"
                                       class="w-full px-6 py-3 bg-white border border-rose-100 rounded-xl outline-none focus:border-red-500 font-semibold shadow-sm">
                            </div>

                            <div>
                                <label for="ticket_quota" class="block text-xs font-black text-rose-950 uppercase tracking-widest mb-3 ml-1">Kuota Tersedia</label>
                                <input type="number" name="ticket_quota" id="ticket_quota"
                                       value="{{ old('ticket_quota', $festival->tickets->first()->quota ?? 1000) }}"
                                       min="1"
                                       class="w-full px-6 py-3 bg-white border border-rose-100 rounded-xl outline-none focus:border-red-500 font-semibold shadow-sm">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Action Buttons --}}
        <div class="flex flex-col md:flex-row gap-4">
            <button type="submit" class="flex-1 bg-rose-950 text-white font-black py-5 rounded-[1.5rem] hover:bg-black transition-all shadow-xl hover:-translate-y-1 active:scale-95">
                Perbarui Festival 💾
            </button>
            <a href="{{ route('admin.festivals.index') }}" class="px-10 py-5 bg-white text-rose-900 font-black border border-rose-100 rounded-[1.5rem] hover:bg-rose-50 transition-all text-center">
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
