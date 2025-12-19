@extends('layouts.admin')

@section('title', 'Tambah Tenant')

@section('content')
<div class="max-w-2xl mx-auto bg-white rounded-lg shadow-md p-8">
    <h2 class="text-3xl font-bold text-black mb-6">Tambah Tenant</h2>
    <p class="text-black mb-6">Festival: {{ $festival->title }}</p>
    
    <form method="POST" action="{{ route('admin.festivals.tenants.store', $festival->festival_id) }}">
        @csrf
        
        <div class="mb-4">
            <label for="tenant_name" class="block text-black font-semibold mb-2">Nama Tenant *</label>
            <input type="text" name="tenant_name" id="tenant_name" value="{{ old('tenant_name') }}" 
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent @error('tenant_name') border-red-500 @enderror" 
                   required>
            @error('tenant_name')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label for="booth_number" class="block text-black font-semibold mb-2">Nomor Booth *</label>
            <input type="text" name="booth_number" id="booth_number" value="{{ old('booth_number') }}" 
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent @error('booth_number') border-red-500 @enderror" 
                   required>
            @error('booth_number')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label for="description" class="block text-black font-semibold mb-2">Deskripsi</label>
            <textarea name="description" id="description" rows="3" 
                      class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent">{{ old('description') }}</textarea>
        </div>

        <div class="flex space-x-4">
            <button type="submit" class="bg-red-600 hover:bg-red-700 text-black font-bold py-2 px-6 rounded-lg border-2 border-gray-800 transition">
                Simpan
            </button>
            <a href="{{ route('admin.festivals.tenants.index', $festival->festival_id) }}" class="bg-gray-300 hover:bg-gray-400 text-black font-bold py-2 px-6 rounded-lg border-2 border-gray-800 transition">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection

