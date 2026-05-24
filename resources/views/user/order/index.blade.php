@extends('layouts.master')

@section('konten')

<div class="mb-8">
    <h1 class="text-3xl font-extrabold text-white">Order Saya</h1>
    <p class="mt-2 text-slate-400">Pantau status pesanan kamu di sini.</p>
</div>

<div class="space-y-6">
    @forelse($orders as $order)
        <div class="rounded-3xl border border-white/10 bg-white/5 p-6 shadow-xl">
            <div class="flex flex-col justify-between gap-4 border-b border-white/10 pb-5 md:flex-row md:items-center">
                <div>
                    <h2 class="text-xl font-bold text-white">
                        {{ $order->kode_order }}
                    </h2>

                    <p class="mt-1 text-sm text-slate-400">
                        Total:
                        <span class="font-bold text-cyan-300">
                            Rp {{ number_format($order->total, 0, ',', '.') }}
                        </span>
                    </p>
                </div>

                @php
                    $statusClass = match($order->status) {
                        'Selesai' => 'bg-green-500/15 text-green-300 border-green-500/30',
                        'Dikirim' => 'bg-cyan-500/15 text-cyan-300 border-cyan-500/30',
                        'Dibatalkan' => 'bg-red-500/15 text-red-300 border-red-500/30',
                        default => 'bg-purple-500/15 text-purple-300 border-purple-500/30',
                    };
                @endphp

                <span class="w-fit rounded-full border px-4 py-2 text-sm font-bold {{ $statusClass }}">
                    {{ $order->status }}
                </span>
            </div>

            <div class="mt-5 grid gap-4 md:grid-cols-2">
                <div class="rounded-2xl bg-slate-950/40 p-4">
                    <h3 class="font-bold text-white">Alamat Pengiriman</h3>
                    <p class="mt-2 text-sm text-slate-400">{{ $order->alamat }}</p>
                    <p class="mt-1 text-sm text-slate-400">No HP: {{ $order->no_hp }}</p>
                </div>

                <div class="rounded-2xl bg-slate-950/40 p-4">
                    <h3 class="font-bold text-white">Produk</h3>

                    <div class="mt-3 space-y-2">
                        @foreach($order->details as $detail)
                            <div class="flex justify-between gap-3 text-sm">
                                <span class="text-slate-300">
                                    {{ $detail->product->nama_produk ?? '-' }} x {{ $detail->jumlah }}
                                </span>
                                <span class="font-semibold text-white">
                                    Rp {{ number_format($detail->subtotal, 0, ',', '.') }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            @if($order->status === 'Dikirim')
                <div class="mt-5 flex flex-wrap gap-3">
                    <form action="{{ route('order.selesai', $order->id) }}" method="POST">
                        @csrf
                        <button class="rounded-2xl bg-green-500 px-5 py-2 font-bold text-white transition hover:bg-green-600">
                            Pesanan Selesai
                        </button>
                    </form>

                    <form action="{{ route('order.batal', $order->id) }}" method="POST">
                        @csrf
                        <button onclick="return confirm('Batalkan pesanan ini?')"
                                class="rounded-2xl bg-red-500 px-5 py-2 font-bold text-white transition hover:bg-red-600">
                            Batalkan
                        </button>
                    </form>
                </div>
            @endif
        </div>
    @empty
        <div class="rounded-[2rem] border border-white/10 bg-white/5 p-10 text-center">
            <div class="text-6xl">📦</div>
            <h2 class="mt-4 text-2xl font-bold text-white">Belum ada order</h2>
            <p class="mt-2 text-slate-400">Pesanan kamu akan muncul di sini setelah checkout.</p>

            <a href="/product"
               class="mt-6 inline-block rounded-2xl bg-gradient-to-r from-purple-500 to-cyan-400 px-7 py-3 font-bold text-white">
                Belanja Sekarang
            </a>
        </div>
    @endforelse
</div>

@endsection