@extends('layouts.admin')

@section('title', 'Kelola Tenant')

@section('content')
<div class="mx-auto max-w-6xl">
    <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <span class="text-[10px] font-black uppercase tracking-[0.2em] text-rose-500">Tenant manager</span>
            <h1 class="mt-2 text-4xl font-black tracking-tight text-rose-950">Kelola Tenant</h1>
            <p class="mt-2 text-sm text-rose-900/70">Festival: <span class="font-black text-rose-950">{{ $festival->title }}</span></p>
        </div>
        <a href="{{ route('admin.festivals.tenants.create', $festival->festival_id) }}" class="inline-flex items-center justify-center rounded-2xl bg-rose-600 px-5 py-3 text-xs font-black uppercase tracking-[0.16em] text-white transition hover:bg-rose-700">+ Tambah tenant</a>
    </div>

    @if($tenants->isEmpty())
        <div class="rounded-2xl border border-rose-200/60 bg-white/80 p-10 text-center">
            <p class="text-sm text-rose-900/70">Belum ada tenant untuk festival ini.</p>
        </div>
    @else
        <div class="overflow-hidden rounded-2xl border border-rose-200/60 bg-white/85">
            <table class="w-full">
                <thead class="bg-rose-100/70 text-rose-900">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-black uppercase tracking-[0.16em]">Nama Tenant</th>
                        <th class="px-6 py-4 text-left text-xs font-black uppercase tracking-[0.16em]">Booth</th>
                        <th class="px-6 py-4 text-left text-xs font-black uppercase tracking-[0.16em]">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-rose-100/80">
                    @foreach($tenants as $tenant)
                        <tr class="hover:bg-rose-50/50">
                            <td class="px-6 py-4 font-bold text-rose-950">{{ $tenant->tenant_name }}</td>
                            <td class="px-6 py-4 text-rose-900/75">{{ $tenant->booth_number }}</td>
                            <td class="px-6 py-4">
                                <div class="flex flex-wrap gap-2 text-xs font-black uppercase tracking-[0.14em]">
                                    <a href="{{ route('admin.tenants.menus.index', $tenant->tenant_id) }}" class="rounded-xl border border-rose-200 bg-white px-3 py-2 text-rose-700 transition hover:bg-rose-50">Menu</a>
                                    <a href="{{ route('admin.festivals.tenants.edit', [$festival->festival_id, $tenant->tenant_id]) }}" class="rounded-xl border border-rose-200 bg-white px-3 py-2 text-rose-700 transition hover:bg-rose-50">Edit</a>
                                    <form action="{{ route('admin.festivals.tenants.destroy', [$festival->festival_id, $tenant->tenant_id]) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-xl border border-red-200 bg-red-50 px-3 py-2 text-red-600 transition hover:bg-red-100">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    <div class="mt-5">
        <a href="{{ route('admin.festivals.index') }}" class="text-xs font-black uppercase tracking-[0.14em] text-rose-600">← Kembali ke festival</a>
    </div>
</div>
@endsection

