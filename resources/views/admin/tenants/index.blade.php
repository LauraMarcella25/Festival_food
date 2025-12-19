@extends('layouts.admin')

@section('title', 'Kelola Tenant')

@section('content')
<div class="mb-8 flex justify-between items-center">
    <div>
        <h1 class="text-4xl font-bold text-black mb-2">Kelola Tenant</h1>
        <p class="text-black">Festival: {{ $festival->title }}</p>
    </div>
    <a href="{{ route('admin.festivals.tenants.create', $festival->festival_id) }}" class="bg-red-600 hover:bg-red-700 text-black px-6 py-2 rounded-lg border-2 border-gray-800 transition">
        + Tambah Tenant
    </a>
</div>

@if($tenants->isEmpty())
    <div class="bg-white rounded-lg shadow-md p-8 text-center">
        <p class="text-black">Belum ada tenant. <a href="{{ route('admin.festivals.tenants.create', $festival->festival_id) }}" class="text-black hover:underline">Tambah tenant pertama</a></p>
    </div>
@else
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <table class="w-full">
            <thead class="bg-red-600 text-black">
                <tr>
                    <th class="px-6 py-3 text-left">Nama Tenant</th>
                    <th class="px-6 py-3 text-left">Booth</th>
                    <th class="px-6 py-3 text-left">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach($tenants as $tenant)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">{{ $tenant->tenant_name }}</td>
                        <td class="px-6 py-4">{{ $tenant->booth_number }}</td>
                        <td class="px-6 py-4">
                            <div class="flex space-x-2">
                                <a href="{{ route('admin.tenants.menus.index', $tenant->tenant_id) }}" class="text-black hover:underline">Menu</a>
                                <a href="{{ route('admin.festivals.tenants.edit', [$festival->festival_id, $tenant->tenant_id]) }}" class="text-black hover:underline">Edit</a>
                                <form action="{{ route('admin.festivals.tenants.destroy', [$festival->festival_id, $tenant->tenant_id]) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-black hover:underline">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif

<div class="mt-4">
    <a href="{{ route('admin.festivals.index') }}" class="text-black hover:underline">← Kembali ke Festival</a>
</div>
@endsection

