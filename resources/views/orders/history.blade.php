@extends('layouts.app')

@section('title', 'Pesanan Tiket')

@section('content')
{{-- Background Container Pink Lembut --}}
<div class="min-h-screen bg-gradient-to-br from-rose-50 via-pink-100 to-rose-50 px-6 py-12">
    <div class="max-w-4xl mx-auto">

        {{-- Header Section --}}
        <div class="mb-8 text-center md:text-left">
            <h1 class="mb-3 text-4xl font-black tracking-tight text-rose-950 md:text-5xl">
                Riwayat <span class="text-red-600">Tiket</span>
            </h1>
            <p class="font-medium italic text-rose-900/60">Temukan semua tiket festival yang telah Anda amankan</p>
            <div class="w-20 h-1.5 bg-red-500 mt-4 rounded-full mx-auto md:mx-0"></div>
        </div>

        @if($orders->isEmpty())
            {{-- Empty State --}}
            <div class="rounded-[2rem] border border-white bg-white/60 p-16 text-center shadow-xl backdrop-blur-md">
                <div class="text-7xl mb-6">🎟️</div>
                <h3 class="text-2xl font-bold text-rose-950 mb-2">Belum Ada Tiket</h3>
                <p class="text-rose-900/60 mb-8">Wah, koleksi tiketmu masih kosong! Yuk, cari festival seru.</p>
                <a href="{{ route('home') }}" class="inline-block rounded-2xl bg-red-600 px-10 py-4 font-black text-white shadow-lg shadow-red-200 transition-all hover:bg-red-700">
                    Eksplor Festival 🎪
                </a>
            </div>
        @else
            <div class="space-y-8">
                @foreach($orders as $order)
                    {{-- Order Ticket Card --}}
                    <div class="overflow-hidden rounded-[2rem] border border-rose-100 bg-white shadow-sm transition-all duration-500 group hover:shadow-2xl">
                        <div class="p-8 md:p-10">
                            {{-- Header Card: Festival Info --}}
                            <div class="flex flex-col md:flex-row justify-between items-start gap-4 mb-8">
                                <div class="flex-1">
                                    <span class="mb-3 inline-block rounded-full bg-rose-50 px-3 py-1 text-[10px] font-black uppercase tracking-[0.14em] text-rose-600">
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
                                    <span class="inline-block rounded-xl border border-emerald-100 bg-emerald-50 px-4 py-1.5 text-xs font-black uppercase tracking-[0.14em] text-emerald-600">
                                        ● {{ $order->status }}
                                    </span>
                                </div>
                            </div>

                            {{-- Detail Tiket Section --}}
                            <div class="mb-8 rounded-[1.75rem] border border-rose-100/30 bg-rose-50/50 p-6">
                                <h4 class="mb-4 flex items-center gap-2 text-xs font-black uppercase tracking-[0.18em] text-rose-950">
                                    <span class="w-2 h-2 bg-red-500 rounded-full animate-pulse"></span> Detail Jenis Tiket
                                </h4>
                                <div class="space-y-4">
                                    @forelse($order->orderDetails as $detail)
                                        <div class="flex items-center justify-between rounded-2xl bg-white/50 p-3">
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
                                        <div class="flex items-center justify-between rounded-2xl bg-white/50 p-3">
                                            <span class="font-bold text-rose-950">Tiket Masuk <span class="text-rose-400 ml-2">x1</span></span>
                                            <span class="text-emerald-600 font-black text-sm">FREE</span>
                                        </div>
                                    @endforelse
                                </div>
                            </div>

                            {{-- Footer Card: Buttons --}}
                            <div class="flex flex-col gap-4 sm:flex-row">
                                          <a href="{{ route('invoices.ticket', $order->order_id) }}"
                                              class="flex-1 rounded-2xl bg-rose-950 py-4 text-center font-black text-white shadow-lg transition-all hover:-translate-y-1 hover:bg-rose-800">
                                    Lihat Invoice 📄
                                </a>
                                <a href="{{ route('invoices.ticket.download', $order->order_id) }}"
                                   class="flex-1 rounded-2xl border-2 border-rose-100 bg-white py-4 text-center font-black text-rose-600 shadow-sm transition-all hover:bg-rose-50">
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
