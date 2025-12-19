@extends('layouts.app')

@section('title', 'Pesanan Makanan')

@section('content')
{{-- Background Container Pink --}}
<div class="min-h-screen bg-gradient-to-br from-rose-50 via-pink-100 to-rose-50 py-12 px-6">
    <div class="max-w-4xl mx-auto">

        {{-- Header Section --}}
        <div class="mb-10 text-center md:text-left">
            <h1 class="text-4xl md:text-5xl font-black text-rose-950 mb-3 tracking-tight">
                Pesanan <span class="text-red-600">Makanan</span>
            </h1>
            <p class="text-rose-900/60 font-medium">Pantau riwayat kuliner dan pesanan Anda di sini</p>
            <div class="w-20 h-1.5 bg-red-500 mt-4 rounded-full mx-auto md:mx-0"></div>
        </div>

        @if($foodOrders->isEmpty())
            {{-- Empty State --}}
            <div class="bg-white/60 backdrop-blur-md rounded-[2.5rem] shadow-xl shadow-rose-200/50 p-16 text-center border border-white">
                <div class="text-7xl mb-6">🍱</div>
                <h3 class="text-2xl font-bold text-rose-950 mb-2">Belum Ada Pesanan</h3>
                <p class="text-rose-900/60 mb-8">Perut lapar? Yuk, cari makanan enak di festival terdekat!</p>
                <a href="{{ route('home') }}" class="inline-block bg-red-600 text-white px-10 py-4 rounded-2xl font-black hover:bg-red-700 transition-all shadow-lg shadow-red-200 hover:-translate-y-1">
                    Cari Festival Kuliner 🎪
                </a>
            </div>
        @else
            <div class="space-y-8">
                @foreach($foodOrders as $foodOrder)
                    {{-- Order Card --}}
                    <div class="bg-white rounded-[2.5rem] shadow-sm border border-rose-100 overflow-hidden hover:shadow-xl hover:shadow-rose-200/50 transition-all duration-300">
                        <div class="p-8 md:p-10">
                            {{-- Top Row: Info & Price --}}
                            <div class="flex flex-col md:flex-row justify-between items-start gap-4 mb-8">
                                <div class="flex-1">
                                    <span class="inline-block bg-rose-50 text-rose-600 text-[10px] font-black uppercase tracking-widest px-3 py-1 rounded-full mb-3">
                                        ID Pesanan: #{{ $foodOrder->food_order_id }}
                                    </span>
                                    <h3 class="text-2xl font-black text-rose-950 mb-2 leading-tight">
                                        {{ $foodOrder->festival->title }}
                                    </h3>
                                    <div class="flex flex-wrap gap-4 text-sm font-medium text-rose-900/60">
                                        <span class="flex items-center gap-1">📍 {{ $foodOrder->festival->location }}</span>
                                        <span class="flex items-center gap-1">📅 {{ $foodOrder->created_at ? (\Carbon\Carbon::parse($foodOrder->created_at)->format('d M Y, H:i')) : 'N/A' }}</span>
                                    </div>
                                </div>
                                <div class="text-right w-full md:w-auto">
                                    <p class="text-3xl font-black text-red-600 mb-2">
                                        Rp {{ number_format($foodOrder->total_price, 0, ',', '.') }}
                                    </p>
                                    <span class="inline-block bg-orange-50 text-orange-600 px-4 py-1.5 rounded-xl text-xs font-bold border border-orange-100 uppercase tracking-tighter">
                                        ● {{ $foodOrder->status }}
                                    </span>
                                </div>
                            </div>

                            {{-- Detail Makanan --}}
                            <div class="bg-rose-50/50 rounded-3xl p-6 mb-8 border border-rose-100/50">
                                <h4 class="text-xs font-black text-rose-950 uppercase tracking-widest mb-4 flex items-center gap-2">
                                    <span class="w-2 h-2 bg-red-500 rounded-full"></span> Detail Menu
                                </h4>
                                <div class="space-y-3">
                                    @forelse($foodOrder->foodOrderDetails as $detail)
                                        <div class="flex justify-between items-center text-rose-950">
                                            <div class="flex flex-col">
                                                <span class="font-bold">{{ $detail->menu ? $detail->menu->menu_name : 'Menu tidak ditemukan' }}</span>
                                                <span class="text-xs text-rose-900/50 italic">Qty: {{ $detail->quantity }}</span>
                                            </div>
                                            <span class="font-black text-sm">
                                                @if($detail->menu)
                                                    Rp {{ number_format($detail->menu->price * $detail->quantity, 0, ',', '.') }}
                                                @else
                                                    N/A
                                                @endif
                                            </span>
                                        </div>
                                    @empty
                                        <p class="text-sm text-rose-900/40 italic">Tidak ada detail makanan</p>
                                    @endforelse
                                </div>
                            </div>

                            {{-- Actions --}}
                            <div class="flex flex-col sm:flex-row gap-4">
                                <a href="{{ route('invoices.food', $foodOrder->food_order_id) }}"
                                   class="flex-1 text-center bg-rose-950 text-black font-bold px-8 py-4 rounded-2xl hover:bg-white transition-all shadow-md shadow-rose-200">
                                    Lihat Invoice
                                </a>
                                <a href="{{ route('invoices.food.download', $foodOrder->food_order_id) }}"
                                   class="flex-1 text-center bg-white text-rose-600 border-2 border-rose-100 font-bold px-8 py-4 rounded-2xl hover:bg-rose-50 transition-all">
                                    Download PDF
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
