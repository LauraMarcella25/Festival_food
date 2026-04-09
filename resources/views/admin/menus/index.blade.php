@extends('layouts.admin')

@section('title', 'Kelola Menu')

@section('content')
<div class="mx-auto max-w-6xl">
    {{-- Header Section --}}
    <div class="mb-8 flex flex-col gap-6 md:flex-row md:items-center md:justify-between">
        <div>
            <div class="mb-2 flex items-center gap-2">
                <span class="rounded bg-red-100 px-2 py-0.5 text-[10px] font-black uppercase tracking-[0.14em] text-red-600">Katalog Tenant</span>
            </div>
            <h1 class="text-4xl font-black tracking-tight text-rose-950">Kelola <span class="text-red-600">Menu</span></h1>
            <p class="mt-2 text-sm font-bold italic text-rose-900/45">Daftar hidangan untuk: <span class="text-rose-950 not-italic">{{ $tenant->tenant_name }}</span></p>
        </div>
        <div class="flex items-center gap-3">
             <a href="{{ route('admin.festivals.tenants.index', $tenant->festival_id) }}" class="rounded-2xl border border-rose-100 bg-white px-6 py-4 text-sm font-black text-rose-900 shadow-sm transition hover:bg-rose-50">
                ← Kembali
            </a>
            <a href="{{ route('admin.tenants.menus.create', $tenant->tenant_id) }}" class="flex items-center gap-2 rounded-2xl bg-rose-950 px-8 py-4 text-sm font-black text-white shadow-xl transition-all hover:-translate-y-1 hover:bg-black">
                <span class="text-xl">+</span> Tambah Menu
            </a>
        </div>
    </div>

    @if($menus->isEmpty())
        <div class="rounded-[2rem] border border-white bg-white p-16 text-center shadow-2xl shadow-rose-200/30">
            <div class="mx-auto mb-6 flex h-20 w-20 items-center justify-center rounded-full bg-rose-50">
                <span class="text-4xl">🍜</span>
            </div>
            <h3 class="text-xl font-black text-rose-950 mb-2">Daftar Menu Kosong</h3>
            <p class="text-rose-900/40 font-medium mb-8">Tenant ini belum memiliki daftar makanan atau minuman.</p>
            <a href="{{ route('admin.tenants.menus.create', $tenant->tenant_id) }}" class="rounded-2xl bg-red-600 px-8 py-3 text-xs font-black uppercase tracking-[0.14em] text-white shadow-lg transition hover:bg-red-700">
                Tambah Menu Sekarang
            </a>
        </div>
    @else
        <div class="overflow-hidden rounded-[2rem] border border-white bg-white shadow-2xl shadow-rose-200/30">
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
                                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-rose-100 text-lg transition-transform group-hover:rotate-12">
                                        {{ $loop->iteration % 2 == 0 ? '🍹' : '🍲' }}
                                    </div>
                                    <span class="text-lg font-black leading-tight tracking-tight text-rose-950">{{ $menu->menu_name }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-6">
                                <span class="font-black text-rose-950">
                                    <span class="text-rose-300 text-xs mr-0.5">Rp</span>{{ number_format($menu->price, 0, ',', '.') }}
                                </span>
                            </td>
                            <td class="px-6 py-6 text-center">
                                @if($menu->is_available)
                                    <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-100 bg-emerald-50 px-4 py-1.5 text-[10px] font-black uppercase tracking-[0.14em] text-emerald-600">
                                        <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full animate-pulse"></span>
                                        Tersedia
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 rounded-full border border-rose-100 bg-rose-50 px-4 py-1.5 text-[10px] font-black uppercase tracking-[0.14em] text-rose-400">
                                        <span class="w-1.5 h-1.5 bg-rose-300 rounded-full"></span>
                                        Habis
                                    </span>
                                @endif
                            </td>
                            <td class="px-8 py-6">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('admin.tenants.menus.edit', [$tenant->tenant_id, $menu->menu_id]) }}" class="rounded-xl bg-rose-50 p-2.5 text-rose-900 shadow-sm transition-all hover:bg-rose-950 hover:text-white" title="Edit Menu">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                        </svg>
                                    </a>
                                    <form action="{{ route('admin.tenants.menus.destroy', [$tenant->tenant_id, $menu->menu_id]) }}" method="POST" onsubmit="return confirm('Hapus menu ini dari daftar?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-xl border border-rose-100 bg-white p-2.5 text-red-600 shadow-sm transition hover:bg-red-50" title="Hapus">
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
