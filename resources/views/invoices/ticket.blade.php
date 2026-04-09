@extends('layouts.app')

@section('title', 'Invoice Tiket')

@section('content')
<section class="site-container py-10">
<div class="max-w-4xl mx-auto bg-white/90 rounded-2xl shadow-lg border border-rose-200/60 p-8">
    <div class="text-center mb-8">
        <h1 class="text-4xl font-black tracking-tight text-rose-950 mb-2">INVOICE TIKET</h1>
        <p class="text-rose-900/65">Carnival Makanan</p>
    </div>

    <div class="grid grid-cols-2 gap-8 mb-8">
        <div>
            <h3 class="font-bold text-rose-950 mb-2">Informasi Pelanggan</h3>
            <p class="text-rose-900/80">{{ $order->user->name }}</p>
            <p class="text-rose-900/80">{{ $order->user->email }}</p>
        </div>
        <div class="text-right">
            <h3 class="font-bold text-rose-950 mb-2">Informasi Invoice</h3>
            <p class="text-rose-900/80">No. Order: #{{ $order->order_id }}</p>
            <p class="text-rose-900/80">Tanggal: {{ $order->created_at ? (\Carbon\Carbon::parse($order->created_at)->format('d M Y H:i')) : 'N/A' }}</p>
        </div>
    </div>

    <div class="mb-8">
        <h3 class="font-bold text-rose-950 mb-4">Detail Festival</h3>
        <div class="bg-rose-50/60 p-4 rounded-lg border border-rose-100">
            <p class="text-lg font-semibold">{{ $order->festival->title }}</p>
            <p class="text-rose-900/75">{{ $order->festival->location }}</p>
            <p class="text-rose-900/75">{{ $order->festival->start_date->format('d M Y') }} - {{ $order->festival->end_date->format('d M Y') }}</p>
        </div>
    </div>

    <div class="mb-8">
        <h3 class="font-bold text-rose-950 mb-4">Detail Tiket</h3>
        <table class="w-full border-collapse">
            <thead>
            <tr class="bg-rose-600 text-white">
                    <th class="px-4 py-2 text-left">Item</th>
                    <th class="px-4 py-2 text-center">Jumlah</th>
                    <th class="px-4 py-2 text-right">Harga</th>
                    <th class="px-4 py-2 text-right">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @forelse($order->orderDetails as $detail)
                    <tr class="border-b">
                        <td class="px-4 py-2 text-rose-900/85">{{ $detail->ticket ? $detail->ticket->ticket_name : 'Tiket Gratis' }}</td>
                        <td class="px-4 py-2 text-center text-rose-900/85">{{ $detail->quantity }}</td>
                        <td class="px-4 py-2 text-right text-rose-900/85">
                            @if($detail->ticket && $detail->ticket->price > 0)
                                Rp {{ number_format($detail->ticket->price, 0, ',', '.') }}
                            @else
                                <span class="text-green-600">GRATIS</span>
                            @endif
                        </td>
                        <td class="px-4 py-2 text-right text-rose-900/85">
                            @if($detail->ticket && $detail->ticket->price > 0)
                                Rp {{ number_format($detail->ticket->price * $detail->quantity, 0, ',', '.') }}
                            @else
                                <span class="text-green-600">GRATIS</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr class="border-b">
                        <td colspan="4" class="px-4 py-2 text-center text-rose-900/85">Tiket Gratis</td>
                    </tr>
                @endforelse
            </tbody>
            <tfoot>
                <tr class="bg-rose-50/70 font-bold">
                    <td colspan="3" class="px-4 py-2 text-right">Total:</td>
                    <td class="px-4 py-2 text-right text-rose-950">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                </tr>
            </tfoot>
        </table>
    </div>

    <div class="text-center">
        <a href="{{ route('invoices.ticket.download', $order->order_id) }}"
           class="bg-rose-600 hover:bg-rose-700 text-white font-bold py-3 px-6 rounded-lg transition inline-block">
            Download PDF
        </a>
        <a href="{{ route('home') }}" class="bg-white hover:bg-rose-50 text-rose-700 font-bold py-3 px-6 rounded-lg border border-rose-200 transition inline-block ml-4">
            Kembali
        </a>
    </div>
</div>
</section>
@endsection

