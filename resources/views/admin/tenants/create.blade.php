@extends('layouts.admin')

@section('title', 'Tambah Tenant')

@section('content')
<div class="mx-auto max-w-3xl rounded-2xl border border-rose-200/60 bg-white/85 p-8 shadow-lg shadow-rose-100/60">
    <h2 class="text-3xl font-black tracking-tight text-rose-950 mb-3">Tambah Tenant</h2>
    <p class="text-sm text-rose-900/70 mb-7">Festival: <span class="font-black text-rose-950">{{ $festival->title }}</span></p>

    <form method="POST" action="{{ route('admin.festivals.tenants.store', $festival->festival_id) }}" class="space-y-5">
        @csrf

        <div>
            <label for="tenant_name" class="block text-xs font-black uppercase tracking-[0.16em] text-rose-600 mb-2">Nama Tenant *</label>
            <input type="text" name="tenant_name" id="tenant_name" value="{{ old('tenant_name') }}" 
                   class="w-full rounded-xl border border-rose-200 bg-rose-50/40 px-4 py-3 font-semibold text-rose-950 outline-none focus:border-rose-500 focus:ring-4 focus:ring-rose-200/70 @error('tenant_name') border-red-500 @enderror" 
                   required>
            @error('tenant_name')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="booth_number" class="block text-xs font-black uppercase tracking-[0.16em] text-rose-600 mb-2">Nomor Booth *</label>
            <input type="text" name="booth_number" id="booth_number" value="{{ old('booth_number') }}" 
                   class="w-full rounded-xl border border-rose-200 bg-rose-50/40 px-4 py-3 font-semibold text-rose-950 outline-none focus:border-rose-500 focus:ring-4 focus:ring-rose-200/70 @error('booth_number') border-red-500 @enderror" 
                   required>
            @error('booth_number')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="description" class="block text-xs font-black uppercase tracking-[0.16em] text-rose-600 mb-2">Deskripsi</label>
            <textarea name="description" id="description" rows="3" 
                      class="w-full rounded-xl border border-rose-200 bg-rose-50/40 px-4 py-3 text-rose-950 outline-none focus:border-rose-500 focus:ring-4 focus:ring-rose-200/70">{{ old('description') }}</textarea>
        </div>

        <div class="flex flex-wrap gap-3">
            <button type="submit" class="rounded-xl bg-rose-600 px-6 py-3 text-xs font-black uppercase tracking-[0.16em] text-white transition hover:bg-rose-700">
                Simpan
            </button>
            <a href="{{ route('admin.festivals.tenants.index', $festival->festival_id) }}" class="rounded-xl border border-rose-200 bg-white px-6 py-3 text-xs font-black uppercase tracking-[0.16em] text-rose-700 transition hover:bg-rose-50">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection

