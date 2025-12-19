@extends('layouts.admin')

@section('title', 'Edit Menu')

@section('content')
<div class="max-w-2xl mx-auto">
    {{-- Breadcrumb & Header --}}
    <div class="mb-8 flex items-center gap-4">
        <a href="{{ route('admin.tenants.menus.index', $tenant->tenant_id) }}" class="w-10 h-10 bg-white border border-rose-100 rounded-xl flex items-center justify-center hover:bg-rose-50 transition shadow-sm">
            <span class="text-rose-950 font-bold">←</span>
        </a>
        <div>
            <h2 class="text-3xl font-black text-rose-950 tracking-tighter">Edit <span class="text-red-600">Menu</span></h2>
            <p class="text-rose-900/40 text-[10px] font-black uppercase tracking-[0.15em] mt-1">Mengubah: <span class="text-rose-950">{{ $menu->menu_name }}</span></p>
        </div>
    </div>
    
    <form method="POST" action="{{ route('admin.tenants.menus.update', [$tenant->tenant_id, $menu->menu_id]) }}" class="space-y-6">
        @csrf
        @method('PUT')
        
        <div class="bg-white rounded-[2.5rem] shadow-2xl shadow-rose-200/40 p-10 border border-white relative overflow-hidden">
            {{-- Decorative Badge --}}
            <div class="absolute top-0 right-0 bg-rose-50 px-6 py-2 rounded-bl-2xl">
                <span class="text-[10px] font-black text-rose-300 uppercase tracking-widest">ID: #{{ $menu->menu_id }}</span>
            </div>

            <div class="space-y-6">
                {{-- Nama Menu --}}
                <div>
                    <label for="menu_name" class="block text-xs font-black text-rose-950 uppercase tracking-widest mb-3 ml-1">Nama Hidangan *</label>
                    <input type="text" name="menu_name" id="menu_name" value="{{ old('menu_name', $menu->menu_name) }}" 
                           class="w-full px-6 py-4 bg-rose-50/50 border border-rose-100 rounded-2xl focus:ring-4 focus:ring-red-500/10 focus:border-red-500 outline-none transition-all font-semibold text-rose-950 @error('menu_name') border-red-500 @enderror" 
                           required>
                    @error('menu_name')
                        <p class="text-red-500 text-[10px] font-bold mt-2 ml-1 uppercase">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Harga --}}
                <div>
                    <label for="price" class="block text-xs font-black text-rose-950 uppercase tracking-widest mb-3 ml-1">Harga Jual *</label>
                    <div class="relative">
                        <span class="absolute left-6 top-1/2 -translate-y-1/2 font-bold text-rose-300">Rp</span>
                        <input type="number" name="price" id="price" value="{{ old('price', $menu->price) }}" min="0" step="1000" 
                               class="w-full pl-14 pr-6 py-4 bg-rose-50/50 border border-rose-100 rounded-2xl focus:ring-4 focus:ring-red-500/10 focus:border-red-500 outline-none transition-all font-black text-rose-950 @error('price') border-red-500 @enderror" 
                               required>
                    </div>
                    @error('price')
                        <p class="text-red-500 text-[10px] font-bold mt-2 ml-1 uppercase">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Status Ketersediaan --}}
                <div class="pt-4">
                    <label class="relative flex items-center cursor-pointer group">
                        <input type="checkbox" name="is_available" value="1" {{ old('is_available', $menu->is_available) ? 'checked' : '' }} class="sr-only peer">
                        <div class="w-14 h-8 bg-rose-100 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[4px] after:left-[4px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-6 after:w-6 after:transition-all peer-checked:bg-emerald-500"></div>
                        <span class="ml-4 text-sm font-black text-rose-950 uppercase tracking-widest">
                            {{ old('is_available', $menu->is_available) ? 'Stok Tersedia' : 'Stok Habis' }}
                        </span>
                    </label>
                </div>
            </div>
        </div>

        {{-- Action Buttons --}}
        <div class="flex gap-4">
            <button type="submit" class="flex-1 bg-rose-950 text-white font-black py-5 rounded-[1.5rem] hover:bg-black transition-all shadow-xl hover:-translate-y-1 active:scale-95">
                Simpan Perubahan 💾
            </button>
            <a href="{{ route('admin.tenants.menus.index', $tenant->tenant_id) }}" class="px-10 py-5 bg-white text-rose-900 font-black border border-rose-100 rounded-[1.5rem] hover:bg-rose-50 transition-all text-center">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection