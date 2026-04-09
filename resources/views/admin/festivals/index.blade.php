@extends('layouts.admin')

@section('title', 'Kelola Festival')

@section('content')
<div class="mx-auto max-w-6xl">
    {{-- Header Section --}}
    <div class="mb-8 flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-4xl font-black tracking-tight text-rose-950">Kelola <span class="text-red-600">Festival</span></h1>
            <p class="mt-2 text-sm font-bold uppercase tracking-[0.16em] text-rose-900/45">Pusat Kendali Acara Carnival Indonesia</p>
        </div>
        <a href="{{ route('admin.festivals.create') }}" class="flex items-center gap-2 rounded-2xl bg-rose-950 px-8 py-4 text-sm font-black text-white shadow-xl transition-all hover:-translate-y-1 hover:bg-black">
            <span class="text-xl">+</span> Tambah Festival Baru
        </a>
    </div>

    @if($festivals->isEmpty())
        <div class="rounded-[2rem] border border-white bg-white p-16 text-center shadow-2xl shadow-rose-200/30">
            <div class="mx-auto mb-6 flex h-20 w-20 items-center justify-center rounded-full bg-rose-50">
                <span class="text-4xl">🎡</span>
            </div>
            <h3 class="text-xl font-black text-rose-950 mb-2">Belum Ada Festival</h3>
            <p class="text-rose-900/40 font-medium mb-8">Mulailah dengan membuat festival kuliner pertama Anda.</p>
            <a href="{{ route('admin.festivals.create') }}" class="text-sm font-black uppercase tracking-[0.16em] text-red-600 hover:underline">
                Buat Sekarang →
            </a>
        </div>
    @else
        <div class="overflow-hidden rounded-[2rem] border border-white bg-white shadow-2xl shadow-rose-200/30">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-rose-50/50 text-rose-900/40 text-[10px] font-black uppercase tracking-[0.2em] border-b border-rose-50">
                        <th class="px-8 py-6">Informasi Festival</th>
                        <th class="px-6 py-6">Waktu & Jadwal</th>
                        <th class="px-6 py-6">Tipe</th>
                        <th class="px-8 py-6 text-right">Manajemen</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-rose-50">
                    @foreach($festivals as $festival)
                        <tr class="hover:bg-rose-50/20 transition-colors group">
                            <td class="px-8 py-6">
                                <div class="flex items-center gap-4">
                                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-rose-950 text-xl shadow-lg transition-transform group-hover:scale-110">
                                        🎪
                                    </div>
                                    <div>
                                        <span class="block text-lg font-black leading-tight text-rose-950">{{ $festival->title }}</span>
                                        <span class="text-xs font-bold uppercase tracking-[0.14em] text-rose-900/40">📍 {{ $festival->location }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-6">
                                <div class="flex flex-col">
                                    <span class="text-sm font-black text-rose-900/80">{{ $festival->start_date->format('d M Y') }}</span>
                                    <span class="text-[10px] font-bold uppercase italic tracking-[0.14em] text-rose-900/30">Hingga {{ $festival->end_date->format('d M Y') }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-6">
                                @if($festival->is_free)
                                    <span class="rounded-full border border-emerald-200 bg-emerald-100 px-4 py-1.5 text-[10px] font-black uppercase tracking-[0.14em] text-emerald-700">Gratis</span>
                                @else
                                    <span class="rounded-full border border-rose-200 bg-rose-100 px-4 py-1.5 text-[10px] font-black uppercase tracking-[0.14em] text-rose-700">Berbayar</span>
                                @endif
                            </td>
                            <td class="px-8 py-6">
                                <div class="flex flex-wrap justify-end gap-2">
                                    {{-- Group Link Menu --}}
                                    <div class="flex gap-1 rounded-xl bg-rose-50 p-1">
                                        <a href="{{ route('admin.festivals.tenants.index', $festival->festival_id) }}" class="rounded-xl px-3 py-2 text-[10px] font-black uppercase tracking-[0.14em] text-rose-900/60 shadow-sm transition hover:bg-white hover:text-rose-950" title="Kelola Tenant">
                                            Tenants
                                        </a>
                                        <a href="{{ route('admin.festivals.tickets.index', $festival->festival_id) }}" class="rounded-xl px-3 py-2 text-[10px] font-black uppercase tracking-[0.14em] text-rose-900/60 shadow-sm transition hover:bg-white hover:text-rose-950" title="Kelola Tiket">
                                            Tickets
                                        </a>
                                    </div>

                                    {{-- Action Buttons --}}
                                    <a href="{{ route('admin.festivals.edit', $festival->festival_id) }}" class="rounded-xl bg-rose-950 p-2 text-white shadow-md transition hover:bg-black" title="Edit Festival">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                        </svg>
                                    </a>

                                    <form action="{{ route('admin.festivals.destroy', $festival->festival_id) }}" method="POST" onsubmit="return confirm('Hapus festival ini secara permanen?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-xl border border-rose-100 bg-white p-2 text-red-600 shadow-sm transition hover:bg-red-50" title="Hapus">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-4v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
