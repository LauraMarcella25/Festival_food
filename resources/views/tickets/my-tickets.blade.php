@extends('layouts.app')

@section('title', 'Tiket Saya')

@section('content')
<div class="mb-8">
    <h1 class="text-4xl font-bold text-black mb-2">Tiket Saya</h1>
    <p class="text-black">Daftar semua tiket yang sudah Anda beli</p>
</div>

@if($orders->isEmpty())
    <div class="bg-white rounded-lg shadow-md p-8 text-center border-2 border-gray-200">
        <p class="text-black mb-4">Anda belum memiliki tiket.</p>
        <a href="{{ route('home') }}" class="text-black hover:text-red-600 font-medium">Lihat Festival</a>
    </div>
@else
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($orders as $order)
            <div class="bg-white rounded-lg shadow-md overflow-hidden border-2 border-gray-200">
                <div class="bg-red-600 p-4">
                    <h3 class="text-xl font-bold text-black">{{ $order->festival->title }}</h3>
                </div>
                <div class="p-4">
                    <div class="mb-3">
                        <p class="text-sm text-black mb-1">📍 {{ $order->festival->location }}</p>
                        <p class="text-sm text-black mb-1">📅 {{ $order->festival->start_date->format('d M Y') }} - {{ $order->festival->end_date->format('d M Y') }}</p>
                        <p class="text-sm text-black">🕐 Dibeli: {{ $order->created_at ? (\Carbon\Carbon::parse($order->created_at)->format('d M Y H:i')) : 'N/A' }}</p>
                    </div>

                    <div class="border-t border-gray-200 pt-3 mb-3">
                        <p class="text-sm font-semibold text-black mb-2">Detail Tiket:</p>
                        @forelse($order->orderDetails as $detail)
                            <div class="flex justify-between text-sm text-black mb-1">
                                <span>{{ $detail->ticket ? $detail->ticket->ticket_name : 'Tiket Gratis' }} x{{ $detail->quantity }}</span>
                                @if($order->total_price > 0 && $detail->ticket)
                                    <span>Rp {{ number_format($detail->ticket->price * $detail->quantity, 0, ',', '.') }}</span>
                                @else
                                    <span class="text-green-600 font-semibold">GRATIS</span>
                                @endif
                            </div>
                        @empty
                            <p class="text-sm text-black">Tiket Gratis x1</p>
                        @endforelse
                    </div>

                    <div class="flex justify-between items-center mb-3">
                        <span class="text-lg font-bold text-black">Total:</span>
                        <span class="text-xl font-bold text-black">
                            @if($order->total_price > 0)
                                Rp {{ number_format($order->total_price, 0, ',', '.') }}
                            @else
                                <span class="text-green-600">GRATIS</span>
                            @endif
                        </span>
                    </div>

                    <div class="flex gap-2">
                        <a href="{{ route('invoices.ticket', $order->order_id) }}"
                           class="flex-1 bg-red-600 hover:bg-red-700 text-black font-bold py-2 px-4 rounded-lg border-2 border-gray-800 transition text-center">
                            Invoice
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endif
@endsection
