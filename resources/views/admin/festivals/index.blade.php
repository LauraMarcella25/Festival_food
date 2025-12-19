@extends('layouts.admin')

@section('title', 'Kelola Festival')

@section('content')
<div class="max-w-6xl mx-auto">
    {{-- Header Section --}}
    <div class="mb-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <h1 class="text-4xl font-black text-rose-950 tracking-tighter">Kelola <span class="text-red-600">Festival</span></h1>
            <p class="text-rose-900/40 text-sm font-bold uppercase tracking-widest mt-1">Pusat Kendali Acara Carnival Indonesia</p>
        </div>
        <a href="{{ route('admin.festivals.create') }}" class="bg-rose-950 text-white px-8 py-4 rounded-2xl font-black text-sm hover:bg-black transition-all shadow-xl hover:-translate-y-1 flex items-center gap-2">
            <span class="text-xl">+</span> Tambah Festival Baru
        </a>
    </div>

    @if($festivals->isEmpty())
        <div class="bg-white rounded-[2.5rem] shadow-2xl shadow-rose-200/30 p-16 text-center border border-white">
            <div class="w-20 h-20 bg-rose-50 rounded-full flex items-center justify-center mx-auto mb-6">
                <span class="text-4xl">🎡</span>
            </div>
            <h3 class="text-xl font-black text-rose-950 mb-2">Belum Ada Festival</h3>
            <p class="text-rose-900/40 font-medium mb-8">Mulailah dengan membuat festival kuliner pertama Anda.</p>
            <a href="{{ route('admin.festivals.create') }}" class="text-red-600 font-black uppercase tracking-widest text-sm hover:underline">
                Buat Sekarang →
            </a>
        </div>
    @else
        <div class="bg-white rounded-[2.5rem] shadow-2xl shadow-rose-200/30 overflow-hidden border border-white">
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
                                    <div class="w-12 h-12 bg-rose-950 rounded-xl flex items-center justify-center text-xl shadow-lg group-hover:scale-110 transition-transform">
                                        🎪
                                    </div>
                                    <div>
                                        <span class="block font-black text-rose-950 text-lg leading-tight">{{ $festival->title }}</span>
                                        <span class="text-xs text-rose-900/40 font-bold uppercase tracking-tighter">📍 {{ $festival->location }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-6">
                                <div class="flex flex-col">
                                    <span class="text-sm font-black text-rose-900/80">{{ $festival->start_date->format('d M Y') }}</span>
                                    <span class="text-[10px] font-bold text-rose-900/30 uppercase italic">Hingga {{ $festival->end_date->format('d M Y') }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-6">
                                @if($festival->is_free)
                                    <span class="bg-emerald-100 text-emerald-700 px-4 py-1.5 rounded-full text-[10px] font-black uppercase tracking-widest border border-emerald-200">Gratis</span>
                                @else
                                    <span class="bg-rose-100 text-rose-700 px-4 py-1.5 rounded-full text-[10px] font-black uppercase tracking-widest border border-rose-200">Berbayar</span>
                                @endif
                            </td>
                            <td class="px-8 py-6">
                                <div class="flex flex-wrap justify-end gap-2">
                                    {{-- Group Link Menu --}}
                                    <div class="flex bg-rose-50 p-1 rounded-xl gap-1">
                                        <a href="{{ route('admin.festivals.tenants.index', $festival->festival_id) }}" class="px-3 py-2 text-[10px] font-black uppercase tracking-tighter text-rose-900/60 hover:text-rose-950 hover:bg-white rounded-lg transition shadow-sm" title="Kelola Tenant">
                                            Tenants
                                        </a>
                                        <a href="{{ route('admin.festivals.tickets.index', $festival->festival_id) }}" class="px-3 py-2 text-[10px] font-black uppercase tracking-tighter text-rose-900/60 hover:text-rose-950 hover:bg-white rounded-lg transition shadow-sm" title="Kelola Tiket">
                                            Tickets
                                        </a>
                                    </div>

                                    {{-- Action Buttons --}}
                                    <a href="{{ route('admin.festivals.edit', $festival->festival_id) }}" class="p-2 bg-rose-950 text-white rounded-xl hover:bg-black transition shadow-md" title="Edit Festival">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                        </svg>
                                    </a>

                                    <form action="{{ route('admin.festivals.destroy', $festival->festival_id) }}" method="POST" onsubmit="return confirm('Hapus festival ini secara permanen?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 bg-white border border-rose-100 text-red-600 rounded-xl hover:bg-red-50 transition shadow-sm" title="Hapus">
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
