@extends('layouts.admin')

@section('title', 'Edit Menu')

@section('content')
<div class="mx-auto max-w-2xl">
    {{-- Breadcrumb & Header --}}
    <div class="mb-6 flex items-center gap-4">
        <a href="{{ route('admin.tenants.menus.index', $tenant->tenant_id) }}" class="flex h-10 w-10 items-center justify-center rounded-xl border border-rose-100 bg-white shadow-sm transition hover:bg-rose-50">
            <span class="text-rose-950 font-bold">←</span>
        </a>
        <div>
            <h2 class="text-3xl font-black tracking-tight text-rose-950">Edit <span class="text-red-600">Menu</span></h2>
            <p class="mt-2 text-[10px] font-black uppercase tracking-[0.16em] text-rose-900/45">Mengubah: <span class="text-rose-950">{{ $menu->menu_name }}</span></p>
        </div>
    </div>
    
    <form method="POST" action="{{ route('admin.tenants.menus.update', [$tenant->tenant_id, $menu->menu_id]) }}" class="space-y-7">
        @csrf
        @method('PUT')
        
        <div class="relative overflow-hidden rounded-[2rem] border border-white bg-white p-10 shadow-2xl shadow-rose-200/40">
            {{-- Decorative Badge --}}
            <div class="absolute right-0 top-0 rounded-bl-2xl bg-rose-50 px-6 py-2">
                <span class="text-[10px] font-black uppercase tracking-[0.16em] text-rose-300">ID: #{{ $menu->menu_id }}</span>
            </div>

            <div class="space-y-7">
                {{-- Nama Menu --}}
                <div>
                    <label for="menu_name" class="mb-3 ml-1 block text-xs font-black uppercase tracking-[0.18em] text-rose-950">Nama Hidangan *</label>
                    <input type="text" name="menu_name" id="menu_name" value="{{ old('menu_name', $menu->menu_name) }}" 
                           class="w-full rounded-2xl border border-rose-100 bg-rose-50/50 px-6 py-4 font-semibold text-rose-950 outline-none transition-all focus:border-red-500 focus:ring-4 focus:ring-red-500/10 @error('menu_name') border-red-500 @enderror" 
                           required>
                    @error('menu_name')
                        <p class="text-red-500 text-[10px] font-bold mt-2 ml-1 uppercase">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Harga --}}
                <div>
                    <label for="price" class="mb-3 ml-1 block text-xs font-black uppercase tracking-[0.18em] text-rose-950">Harga Jual *</label>
                    <div class="relative">
                        <span class="absolute left-6 top-1/2 -translate-y-1/2 font-black text-rose-300">Rp</span>
                        <input type="number" name="price" id="price" value="{{ old('price', $menu->price) }}" min="0" step="1000" 
                               class="w-full rounded-2xl border border-rose-100 bg-rose-50/50 pl-14 pr-6 py-4 font-black text-rose-950 outline-none transition-all focus:border-red-500 focus:ring-4 focus:ring-red-500/10 @error('price') border-red-500 @enderror" 
                               required>
                    </div>
                    @error('price')
                        <p class="text-red-500 text-[10px] font-bold mt-2 ml-1 uppercase">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Status Ketersediaan --}}
                <div class="pt-2">
                    <label class="relative flex items-center cursor-pointer group">
                        <input type="checkbox" name="is_available" value="1" {{ old('is_available', $menu->is_available) ? 'checked' : '' }} class="sr-only peer">
                        <div class="w-14 h-8 bg-rose-100 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[4px] after:left-[4px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-6 after:w-6 after:transition-all peer-checked:bg-emerald-500"></div>
                        <span class="ml-4 text-sm font-black uppercase tracking-[0.16em] text-rose-950">
                            {{ old('is_available', $menu->is_available) ? 'Stok Tersedia' : 'Stok Habis' }}
                        </span>
                    </label>
                </div>
            </div>
        </div>

        {{-- Action Buttons --}}
        <div class="flex gap-4">
            <button type="submit" class="flex-1 rounded-2xl bg-rose-950 py-5 font-black text-white shadow-xl transition-all hover:-translate-y-1 hover:bg-black active:scale-95">
                Simpan Perubahan 💾
            </button>
            <a href="{{ route('admin.tenants.menus.index', $tenant->tenant_id) }}" class="rounded-2xl border border-rose-100 bg-white px-10 py-5 text-center font-black text-rose-900 transition-all hover:bg-rose-50">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection