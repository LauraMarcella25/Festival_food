@extends('layouts.app')

@section('title', 'Pesanan Makanan')

@section('content')
{{-- Background Container Pink --}}
<div class="min-h-screen bg-gradient-to-br from-rose-50 via-pink-100 to-rose-50 px-6 py-12">
    <div class="max-w-4xl mx-auto">

        {{-- Header Section --}}
        <div class="mb-8 text-center md:text-left">
            <h1 class="mb-3 text-4xl font-black tracking-tight text-rose-950 md:text-5xl">
                Pesanan <span class="text-red-600">Makanan</span>
            </h1>
            <p class="font-medium text-rose-900/60">Pantau riwayat kuliner dan pesanan Anda di sini</p>
            <div class="w-20 h-1.5 bg-red-500 mt-4 rounded-full mx-auto md:mx-0"></div>
        </div>

        @if($foodOrders->isEmpty())
            {{-- Empty State --}}
            <div class="rounded-[2rem] border border-white bg-white/60 p-16 text-center shadow-xl shadow-rose-200/50 backdrop-blur-md">
                <div class="text-7xl mb-6">🍱</div>
                <h3 class="text-2xl font-bold text-rose-950 mb-2">Belum Ada Pesanan</h3>
                <p class="text-rose-900/60 mb-8">Perut lapar? Yuk, cari makanan enak di festival terdekat!</p>
                <a href="{{ route('home') }}" class="inline-block rounded-2xl bg-red-600 px-10 py-4 font-black text-white shadow-lg shadow-red-200 transition-all hover:-translate-y-1 hover:bg-red-700">
                    Cari Festival Kuliner 🎪
                </a>
            </div>
        @else
            <div class="space-y-8">
                @foreach($foodOrders as $foodOrder)
                    {{-- Order Card --}}
                    <div class="overflow-hidden rounded-[2rem] border border-rose-100 bg-white shadow-sm transition-all duration-300 hover:shadow-xl hover:shadow-rose-200/50">
                        <div class="p-8 md:p-10">
                            {{-- Top Row: Info & Price --}}
                            <div class="flex flex-col md:flex-row justify-between items-start gap-4 mb-8">
                                <div class="flex-1">
                                    <span class="mb-3 inline-block rounded-full bg-rose-50 px-3 py-1 text-[10px] font-black uppercase tracking-[0.14em] text-rose-600">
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
                                    <span class="inline-block rounded-xl border border-orange-100 bg-orange-50 px-4 py-1.5 text-xs font-bold uppercase tracking-[0.14em] text-orange-600">
                                        ● {{ $foodOrder->status }}
                                    </span>
                                </div>
                            </div>

                            {{-- Detail Makanan --}}
                            <div class="mb-8 rounded-[1.75rem] border border-rose-100/50 bg-rose-50/50 p-6">
                                <h4 class="mb-4 flex items-center gap-2 text-xs font-black uppercase tracking-[0.18em] text-rose-950">
                                    <span class="w-2 h-2 bg-red-500 rounded-full"></span> Detail Menu
                                </h4>
                                <div class="space-y-3">
                                    @forelse($foodOrder->foodOrderDetails as $detail)
                                        <div class="flex items-center justify-between text-rose-950">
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
                                        <p class="text-sm italic text-rose-900/40">Tidak ada detail makanan</p>
                                    @endforelse
                                </div>
                            </div>

                            {{-- Actions --}}
                            <div class="flex flex-col gap-4 sm:flex-row">
                                          <a href="{{ route('invoices.food', $foodOrder->food_order_id) }}"
                                              class="flex-1 rounded-2xl bg-rose-950 px-8 py-4 text-center font-bold text-white shadow-md shadow-rose-200 transition-all hover:bg-rose-800">
                                    Lihat Invoice
                                </a>
                                <a href="{{ route('invoices.food.download', $foodOrder->food_order_id) }}"
                                   class="flex-1 rounded-2xl border-2 border-rose-100 bg-white px-8 py-4 text-center font-bold text-rose-600 transition-all hover:bg-rose-50">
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
