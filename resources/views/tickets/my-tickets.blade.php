@extends('layouts.app')

@section('title', 'Tiket Saya')

@section('content')
<section class="site-container py-10">
    <div class="mb-9">
        <span class="text-[10px] font-black uppercase tracking-[0.2em] text-rose-500">Ticket center</span>
        <h1 class="mt-2 text-4xl font-black tracking-tight text-rose-950 sm:text-5xl">Tiket Saya</h1>
        <p class="mt-2 text-sm text-rose-900/70">Daftar semua tiket festival yang pernah Anda pesan.</p>
    </div>

    @if($orders->isEmpty())
        <div class="rounded-[1.8rem] border border-rose-200/50 bg-white/80 p-14 text-center">
            <h3 class="text-2xl font-black tracking-tight text-rose-950">Belum ada tiket</h3>
            <p class="mt-3 text-sm text-rose-900/65">Mulai eksplorasi festival untuk melakukan pemesanan pertama.</p>
            <a href="{{ route('home') }}" class="mt-5 inline-flex rounded-xl bg-rose-600 px-6 py-3 text-xs font-black uppercase tracking-[0.16em] text-white hover:bg-rose-700">Lihat festival</a>
        </div>
    @else
        <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
            @foreach($orders as $order)
                <article class="overflow-hidden rounded-[1.6rem] border border-rose-200/50 bg-white/85 transition-all duration-300 hover:-translate-y-0.5 hover:shadow-xl hover:shadow-rose-200/50">
                    <header class="border-b border-rose-200/60 bg-gradient-to-r from-rose-700 to-red-600 px-5 py-4">
                        <h3 class="text-lg font-black tracking-tight text-white">{{ $order->festival->title }}</h3>
                    </header>
                    <div class="p-5">
                        <div class="space-y-1 text-sm text-rose-900/75">
                            <p>📍 {{ $order->festival->location }}</p>
                            <p>📅 {{ $order->festival->start_date->format('d M Y') }} - {{ $order->festival->end_date->format('d M Y') }}</p>
                            <p>🕐 {{ $order->created_at ? (\Carbon\Carbon::parse($order->created_at)->format('d M Y H:i')) : 'N/A' }}</p>
                        </div>

                        <div class="mt-4 space-y-2 rounded-xl border border-rose-100 bg-rose-50/40 p-3 text-sm">
                            @forelse($order->orderDetails as $detail)
                                <div class="flex items-center justify-between gap-2 text-rose-900/75">
                                    <span>{{ $detail->ticket ? $detail->ticket->ticket_name : 'Tiket Gratis' }} x{{ $detail->quantity }}</span>
                                    <span class="font-bold">{{ ($order->total_price > 0 && $detail->ticket) ? 'Rp '.number_format($detail->ticket->price * $detail->quantity, 0, ',', '.') : 'FREE' }}</span>
                                </div>
                            @empty
                                <p class="text-rose-900/65">Tiket Gratis x1</p>
                            @endforelse
                        </div>

                        <div class="mt-4 flex items-center justify-between">
                            <span class="text-[10px] font-black uppercase tracking-[0.15em] text-rose-500">Total</span>
                            <span class="text-xl font-black text-rose-950">{{ $order->total_price > 0 ? 'Rp '.number_format($order->total_price, 0, ',', '.') : 'GRATIS' }}</span>
                        </div>

                        <a href="{{ route('invoices.ticket', $order->order_id) }}" class="mt-4 inline-flex w-full items-center justify-center rounded-xl bg-rose-950 px-4 py-3 text-xs font-black uppercase tracking-[0.16em] text-white transition hover:bg-rose-800">Lihat invoice</a>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</section>
@endsection
