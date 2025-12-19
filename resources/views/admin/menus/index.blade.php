@extends('layouts.admin')

@section('title', 'Kelola Menu')

@section('content')
<div class="max-w-6xl mx-auto">
    {{-- Header Section --}}
    <div class="mb-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
        <div>
            <div class="flex items-center gap-2 mb-2">
                <span class="bg-red-100 text-red-600 text-[10px] font-black px-2 py-0.5 rounded uppercase tracking-widest">Katalog Tenant</span>
            </div>
            <h1 class="text-4xl font-black text-rose-950 tracking-tighter">Kelola <span class="text-red-600">Menu</span></h1>
            <p class="text-rose-900/40 text-sm font-bold mt-1 italic">Daftar hidangan untuk: <span class="text-rose-950 not-italic">{{ $tenant->tenant_name }}</span></p>
        </div>
        <div class="flex items-center gap-3">
             <a href="{{ route('admin.festivals.tenants.index', $tenant->festival_id) }}" class="px-6 py-4 bg-white border border-rose-100 text-rose-900 font-black rounded-2xl hover:bg-rose-50 transition shadow-sm text-sm">
                ← Kembali
            </a>
            <a href="{{ route('admin.tenants.menus.create', $tenant->tenant_id) }}" class="bg-rose-950 text-white px-8 py-4 rounded-2xl font-black text-sm hover:bg-black transition-all shadow-xl hover:-translate-y-1 flex items-center gap-2">
                <span class="text-xl">+</span> Tambah Menu
            </a>
        </div>
    </div>

    @if($menus->isEmpty())
        <div class="bg-white rounded-[2.5rem] shadow-2xl shadow-rose-200/30 p-16 text-center border border-white">
            <div class="w-20 h-20 bg-rose-50 rounded-full flex items-center justify-center mx-auto mb-6">
                <span class="text-4xl">🍜</span>
            </div>
            <h3 class="text-xl font-black text-rose-950 mb-2">Daftar Menu Kosong</h3>
            <p class="text-rose-900/40 font-medium mb-8">Tenant ini belum memiliki daftar makanan atau minuman.</p>
            <a href="{{ route('admin.tenants.menus.create', $tenant->tenant_id) }}" class="bg-red-600 text-black px-8 py-3 rounded-xl font-black uppercase tracking-widest text-xs hover:bg-red-700 transition shadow-lg">
                Tambah Menu Sekarang
            </a>
        </div>
    @else
        <div class="bg-white rounded-[2.5rem] shadow-2xl shadow-rose-200/30 overflow-hidden border border-white">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-rose-50/50 text-rose-900/40 text-[10px] font-black uppercase tracking-[0.2em] border-b border-rose-50">
                        <th class="px-8 py-6">Informasi Hidangan</th>
                        <th class="px-6 py-6">Harga Jual</th>
                        <th class="px-6 py-6 text-center">Status Stok</th>
                        <th class="px-8 py-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-rose-50">
                    @foreach($menus as $menu)
                        <tr class="hover:bg-rose-50/20 transition-colors group">
                            <td class="px-8 py-6">
                                <div class="flex items-center gap-4">
                                    <div class="w-10 h-10 bg-rose-100 rounded-lg flex items-center justify-center text-lg group-hover:rotate-12 transition-transform">
                                        {{ $loop->iteration % 2 == 0 ? '🍹' : '🍲' }}
                                    </div>
                                    <span class="font-black text-rose-950 text-lg leading-tight tracking-tight">{{ $menu->menu_name }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-6">
                                <span class="font-black text-rose-950">
                                    <span class="text-rose-300 text-xs mr-0.5">Rp</span>{{ number_format($menu->price, 0, ',', '.') }}
                                </span>
                            </td>
                            <td class="px-6 py-6 text-center">
                                @if($menu->is_available)
                                    <span class="bg-emerald-50 text-emerald-600 px-4 py-1.5 rounded-full text-[10px] font-black uppercase tracking-widest border border-emerald-100 inline-flex items-center gap-1.5">
                                        <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full animate-pulse"></span>
                                        Tersedia
                                    </span>
                                @else
                                    <span class="bg-rose-50 text-rose-400 px-4 py-1.5 rounded-full text-[10px] font-black uppercase tracking-widest border border-rose-100 inline-flex items-center gap-1.5">
                                        <span class="w-1.5 h-1.5 bg-rose-300 rounded-full"></span>
                                        Habis
                                    </span>
                                @endif
                            </td>
                            <td class="px-8 py-6">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('admin.tenants.menus.edit', [$tenant->tenant_id, $menu->menu_id]) }}" class="p-2.5 bg-rose-50 text-rose-900 rounded-xl hover:bg-rose-950 hover:text-white transition-all shadow-sm" title="Edit Menu">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                        </svg>
                                    </a>
                                    <form action="{{ route('admin.tenants.menus.destroy', [$tenant->tenant_id, $menu->menu_id]) }}" method="POST" onsubmit="return confirm('Hapus menu ini dari daftar?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2.5 bg-white border border-rose-100 text-red-600 rounded-xl hover:bg-red-50 transition shadow-sm" title="Hapus">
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
