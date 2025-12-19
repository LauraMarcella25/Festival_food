@extends('layouts.app')

@section('title', 'Pesanan Tiket')

@section('content')
{{-- Background Container Pink Lembut --}}
<div class="min-h-screen bg-gradient-to-br from-rose-50 via-pink-100 to-rose-50 py-12 px-6">
    <div class="max-w-4xl mx-auto">

        {{-- Header Section --}}
        <div class="mb-10 text-center md:text-left">
            <h1 class="text-4xl md:text-5xl font-black text-rose-950 mb-3 tracking-tight">
                Riwayat <span class="text-red-600">Tiket</span>
            </h1>
            <p class="text-rose-900/60 font-medium italic">Temukan semua tiket festival yang telah Anda amankan</p>
            <div class="w-20 h-1.5 bg-red-500 mt-4 rounded-full mx-auto md:mx-0"></div>
        </div>

        @if($orders->isEmpty())
            {{-- Empty State --}}
            <div class="bg-white/60 backdrop-blur-md rounded-[2.5rem] shadow-xl p-16 text-center border border-white">
                <div class="text-7xl mb-6">🎟️</div>
                <h3 class="text-2xl font-bold text-rose-950 mb-2">Belum Ada Tiket</h3>
                <p class="text-rose-900/60 mb-8">Wah, koleksi tiketmu masih kosong! Yuk, cari festival seru.</p>
                <a href="{{ route('home') }}" class="inline-block bg-red-600 text-white px-10 py-4 rounded-2xl font-black hover:bg-red-700 transition-all shadow-lg shadow-red-200">
                    Eksplor Festival 🎪
                </a>
            </div>
        @else
            <div class="space-y-8">
                @foreach($orders as $order)
                    {{-- Order Ticket Card --}}
                    <div class="bg-white rounded-[2.5rem] shadow-sm border border-rose-100 overflow-hidden hover:shadow-2xl transition-all duration-500 group">
                        <div class="p-8 md:p-10">
                            {{-- Header Card: Festival Info --}}
                            <div class="flex flex-col md:flex-row justify-between items-start gap-4 mb-8">
                                <div class="flex-1">
                                    <span class="inline-block bg-rose-50 text-rose-600 text-[10px] font-black uppercase tracking-widest px-3 py-1 rounded-full mb-3">
                                        No. Pesanan: #{{ $order->order_id }}
                                    </span>
                                    <h3 class="text-3xl font-black text-rose-950 mb-3 group-hover:text-red-600 transition-colors">
                                        {{ $order->festival->title }}
                                    </h3>
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm font-medium text-rose-900/60">
                                        <p class="flex items-center gap-2"><span>📍</span> {{ $order->festival->location }}</p>
                                        <p class="flex items-center gap-2"><span>📅</span> {{ $order->festival->start_date->format('d M') }} - {{ $order->festival->end_date->format('d M Y') }}</p>
                                        <p class="flex items-center gap-2"><span>🕐</span> Dipesan: {{ $order->created_at ? (\Carbon\Carbon::parse($order->created_at)->format('d M Y H:i')) : 'N/A' }}</p>
                                    </div>
                                </div>
                                <div class="text-right w-full md:w-auto">
                                    <div class="mb-3">
                                        @if($order->total_price > 0)
                                            <p class="text-3xl font-black text-rose-950">Rp {{ number_format($order->total_price, 0, ',', '.') }}</p>
                                        @else
                                            <p class="text-3xl font-black text-emerald-600 italic">GRATIS</p>
                                        @endif
                                    </div>
                                    <span class="inline-block bg-emerald-50 text-emerald-600 px-4 py-1.5 rounded-xl text-xs font-black border border-emerald-100 uppercase tracking-widest">
                                        ● {{ $order->status }}
                                    </span>
                                </div>
                            </div>

                            {{-- Detail Tiket Section --}}
                            <div class="bg-rose-50/50 rounded-3xl p-6 mb-8 border border-rose-100/30">
                                <h4 class="text-xs font-black text-rose-950 uppercase tracking-[0.2em] mb-4 flex items-center gap-2">
                                    <span class="w-2 h-2 bg-red-500 rounded-full animate-pulse"></span> Detail Jenis Tiket
                                </h4>
                                <div class="space-y-4">
                                    @forelse($order->orderDetails as $detail)
                                        <div class="flex justify-between items-center bg-white/50 p-3 rounded-2xl">
                                            <span class="font-bold text-rose-950">{{ $detail->ticket ? $detail->ticket->ticket_name : 'Tiket Standar' }} <span class="text-rose-400 ml-2">x{{ $detail->quantity }}</span></span>
                                            <span class="font-black text-sm">
                                                @if($detail->ticket && $detail->ticket->price > 0)
                                                    Rp {{ number_format($detail->ticket->price * $detail->quantity, 0, ',', '.') }}
                                                @else
                                                    <span class="text-emerald-600">FREE</span>
                                                @endif
                                            </span>
                                        </div>
                                    @empty
                                        <div class="flex justify-between items-center bg-white/50 p-3 rounded-2xl">
                                            <span class="font-bold text-rose-950">Tiket Masuk <span class="text-rose-400 ml-2">x1</span></span>
                                            <span class="text-emerald-600 font-black text-sm">FREE</span>
                                        </div>
                                    @endforelse
                                </div>
                            </div>

                            {{-- Footer Card: Buttons --}}
                            <div class="flex flex-col sm:flex-row gap-4">
                                <a href="{{ route('invoices.ticket', $order->order_id) }}"
                                   class="flex-1 text-center bg-rose-950 text-black font-black py-4 rounded-2xl hover:bg-white transition-all shadow-lg hover:-translate-y-1">
                                    Lihat Invoice 📄
                                </a>
                                <a href="{{ route('invoices.ticket.download', $order->order_id) }}"
                                   class="flex-1 text-center bg-white text-rose-600 border-2 border-rose-100 font-black py-4 rounded-2xl hover:bg-rose-50 transition-all shadow-sm">
                                    Download PDF 📥
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
