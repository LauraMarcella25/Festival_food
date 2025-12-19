@extends('layouts.app')

@section('title', 'Invoice Makanan')

@section('content')
<div class="max-w-4xl mx-auto bg-white rounded-lg shadow-md p-8">
    <div class="text-center mb-8">
        <h1 class="text-4xl font-bold text-black mb-2">INVOICE MAKANAN</h1>
        <p class="text-black">Carnival Makanan</p>
    </div>

    <div class="grid grid-cols-2 gap-8 mb-8">
        <div>
            <h3 class="font-bold text-black mb-2">Informasi Pelanggan</h3>
            <p class="text-black">{{ $foodOrder->user->name }}</p>
            <p class="text-black">{{ $foodOrder->user->email }}</p>
        </div>
        <div class="text-right">
            <h3 class="font-bold text-black mb-2">Informasi Invoice</h3>
            <p class="text-black">No. Order: #{{ $foodOrder->food_order_id }}</p>
            <p class="text-black">Tanggal: {{ $foodOrder->created_at ? (\Carbon\Carbon::parse($foodOrder->created_at)->format('d M Y H:i')) : 'N/A' }}</p>
        </div>
    </div>

    <div class="mb-8">
        <h3 class="font-bold text-black mb-4">Detail Festival</h3>
        <div class="bg-gray-50 p-4 rounded-lg">
            <p class="text-lg font-semibold">{{ $foodOrder->festival->title }}</p>
            <p class="text-black">{{ $foodOrder->festival->location }}</p>
        </div>
    </div>

    <div class="mb-8">
        <h3 class="font-bold text-black mb-4">Detail Makanan</h3>
        <table class="w-full border-collapse">
            <thead>
                <tr class="bg-red-600 text-black">
                    <th class="px-4 py-2 text-left">Item</th>
                    <th class="px-4 py-2 text-center">Jumlah</th>
                    <th class="px-4 py-2 text-right">Harga</th>
                    <th class="px-4 py-2 text-right">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @forelse($foodOrder->foodOrderDetails as $detail)
                    <tr class="border-b">
                        <td class="px-4 py-2 text-black">{{ $detail->menu ? $detail->menu->menu_name : 'Menu tidak ditemukan' }}</td>
                        <td class="px-4 py-2 text-center text-black">{{ $detail->quantity }}</td>
                        <td class="px-4 py-2 text-right text-black">
                            @if($detail->menu)
                                Rp {{ number_format($detail->menu->price, 0, ',', '.') }}
                            @else
                                N/A
                            @endif
                        </td>
                        <td class="px-4 py-2 text-right text-black">
                            @if($detail->menu)
                                Rp {{ number_format($detail->menu->price * $detail->quantity, 0, ',', '.') }}
                            @else
                                N/A
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr class="border-b">
                        <td colspan="4" class="px-4 py-2 text-center text-black">Tidak ada detail makanan</td>
                    </tr>
                @endforelse
            </tbody>
            <tfoot>
                <tr class="bg-gray-100 font-bold">
                    <td colspan="3" class="px-4 py-2 text-right">Total:</td>
                    <td class="px-4 py-2 text-right text-black">Rp {{ number_format($foodOrder->total_price, 0, ',', '.') }}</td>
                </tr>
            </tfoot>
        </table>
    </div>

    <div class="text-center">
        <a href="{{ route('invoices.food.download', $foodOrder->food_order_id) }}"
           class="bg-red-600 hover:bg-red-700 text-black font-bold py-3 px-6 rounded-lg border-2 border-gray-800 transition inline-block">
            Download PDF
        </a>
        <a href="{{ route('home') }}" class="bg-gray-300 hover:bg-gray-400 text-black font-bold py-3 px-6 rounded-lg border-2 border-gray-800 transition inline-block ml-4">
            Kembali
        </a>
    </div>
</div>
@endsection

