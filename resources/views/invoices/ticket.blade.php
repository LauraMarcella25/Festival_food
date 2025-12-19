@extends('layouts.app')

@section('title', 'Invoice Tiket')

@section('content')
<div class="max-w-4xl mx-auto bg-white rounded-lg shadow-md p-8">
    <div class="text-center mb-8">
        <h1 class="text-4xl font-bold text-black mb-2">INVOICE TIKET</h1>
        <p class="text-black">Carnival Makanan</p>
    </div>

    <div class="grid grid-cols-2 gap-8 mb-8">
        <div>
            <h3 class="font-bold text-black mb-2">Informasi Pelanggan</h3>
            <p class="text-black">{{ $order->user->name }}</p>
            <p class="text-black">{{ $order->user->email }}</p>
        </div>
        <div class="text-right">
            <h3 class="font-bold text-black mb-2">Informasi Invoice</h3>
            <p class="text-black">No. Order: #{{ $order->order_id }}</p>
            <p class="text-black">Tanggal: {{ $order->created_at ? (\Carbon\Carbon::parse($order->created_at)->format('d M Y H:i')) : 'N/A' }}</p>
        </div>
    </div>

    <div class="mb-8">
        <h3 class="font-bold text-black mb-4">Detail Festival</h3>
        <div class="bg-gray-50 p-4 rounded-lg">
            <p class="text-lg font-semibold">{{ $order->festival->title }}</p>
            <p class="text-black">{{ $order->festival->location }}</p>
            <p class="text-black">{{ $order->festival->start_date->format('d M Y') }} - {{ $order->festival->end_date->format('d M Y') }}</p>
        </div>
    </div>

    <div class="mb-8">
        <h3 class="font-bold text-black mb-4">Detail Tiket</h3>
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
                @forelse($order->orderDetails as $detail)
                    <tr class="border-b">
                        <td class="px-4 py-2 text-black">{{ $detail->ticket ? $detail->ticket->ticket_name : 'Tiket Gratis' }}</td>
                        <td class="px-4 py-2 text-center text-black">{{ $detail->quantity }}</td>
                        <td class="px-4 py-2 text-right text-black">
                            @if($detail->ticket && $detail->ticket->price > 0)
                                Rp {{ number_format($detail->ticket->price, 0, ',', '.') }}
                            @else
                                <span class="text-green-600">GRATIS</span>
                            @endif
                        </td>
                        <td class="px-4 py-2 text-right text-black">
                            @if($detail->ticket && $detail->ticket->price > 0)
                                Rp {{ number_format($detail->ticket->price * $detail->quantity, 0, ',', '.') }}
                            @else
                                <span class="text-green-600">GRATIS</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr class="border-b">
                        <td colspan="4" class="px-4 py-2 text-center text-black">Tiket Gratis</td>
                    </tr>
                @endforelse
            </tbody>
            <tfoot>
                <tr class="bg-gray-100 font-bold">
                    <td colspan="3" class="px-4 py-2 text-right">Total:</td>
                    <td class="px-4 py-2 text-right text-black">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                </tr>
            </tfoot>
        </table>
    </div>

    <div class="text-center">
        <a href="{{ route('invoices.ticket.download', $order->order_id) }}"
           class="bg-red-600 hover:bg-red-700 text-black font-bold py-3 px-6 rounded-lg border-2 border-gray-800 transition inline-block">
            Download PDF
        </a>
        <a href="{{ route('home') }}" class="bg-gray-300 hover:bg-gray-400 text-black font-bold py-3 px-6 rounded-lg border-2 border-gray-800 transition inline-block ml-4">
            Kembali
        </a>
    </div>
</div>
@endsection

