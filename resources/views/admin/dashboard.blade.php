@extends('layouts.admin')

@section('konten')

<div class="mb-8">
    <h1 class="text-3xl font-extrabold text-white">Dashboard Admin</h1>
    <p class="mt-2 text-slate-400">Ringkasan performa toko alat game kamu.</p>
</div>

<div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-4">

    <div class="rounded-3xl border border-white/10 bg-white/5 p-6 shadow-xl">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-slate-400">Total Produk</p>
                <h2 class="mt-2 text-3xl font-extrabold text-white">{{ $totalProduk }}</h2>
            </div>
            <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-purple-500/20 text-3xl">
                🕹️
            </div>
        </div>
    </div>

    <div class="rounded-3xl border border-white/10 bg-white/5 p-6 shadow-xl">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-slate-400">Total Kategori</p>
                <h2 class="mt-2 text-3xl font-extrabold text-white">{{ $totalCategory }}</h2>
            </div>
            <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-cyan-500/20 text-3xl">
                🗂️
            </div>
        </div>
    </div>

    <div class="rounded-3xl border border-white/10 bg-white/5 p-6 shadow-xl">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-slate-400">Total Order</p>
                <h2 class="mt-2 text-3xl font-extrabold text-white">{{ $totalOrder }}</h2>
            </div>
            <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-pink-500/20 text-3xl">
                📦
            </div>
        </div>
    </div>

    <div class="rounded-3xl border border-white/10 bg-white/5 p-6 shadow-xl">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-slate-400">Total User</p>
                <h2 class="mt-2 text-3xl font-extrabold text-white">{{ $totalUser ?? 0 }}</h2>
            </div>
            <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-green-500/20 text-3xl">
                👥
            </div>
        </div>
    </div>

</div>

<div class="mt-6 rounded-3xl border border-white/10 bg-gradient-to-r from-purple-500/20 to-cyan-400/20 p-6 shadow-xl">
    <p class="text-sm text-slate-300">Total Penjualan Selesai</p>
    <h2 class="mt-2 text-4xl font-extrabold text-cyan-300">
        Rp {{ number_format($totalPenjualan ?? 0, 0, ',', '.') }}
    </h2>
</div>

<div class="mt-8 grid gap-6 lg:grid-cols-2">

    <div class="rounded-3xl border border-white/10 bg-white/5 p-6 shadow-xl">
        <div class="mb-5 flex items-center justify-between">
            <div>
                <h2 class="text-xl font-bold text-white">Produk Terlaris</h2>
                <p class="text-sm text-slate-400">Top produk berdasarkan jumlah terjual.</p>
            </div>
        </div>

        <div class="space-y-4">
            @forelse($produkTerlaris ?? [] as $item)
                <div class="flex items-center justify-between rounded-2xl bg-slate-950/40 p-4">
                    <div>
                        <h3 class="font-bold text-white">
                            {{ optional(optional($item)->product)->nama_produk ?? 'Produk dihapus' }}
                        </h3>
                        <p class="text-sm text-slate-400">
                            Terjual {{ optional($item)->total_terjual ?? 0 }} item
                        </p>
                    </div>

                    <span class="rounded-full bg-cyan-400/10 px-4 py-2 text-sm font-bold text-cyan-300">
                        #{{ $loop->iteration }}
                    </span>
                </div>
            @empty
                <div class="rounded-2xl bg-slate-950/40 p-6 text-center text-slate-400">
                    Belum ada data produk terlaris.
                </div>
            @endforelse
        </div>
    </div>

    <div class="rounded-3xl border border-white/10 bg-white/5 p-6 shadow-xl">
        <div class="mb-5 flex items-center justify-between">
            <div>
                <h2 class="text-xl font-bold text-white">Order Terbaru</h2>
                <p class="text-sm text-slate-400">Pesanan terbaru dari pelanggan.</p>
            </div>

            <a href="/admin/order" class="text-sm font-semibold text-cyan-300 hover:text-cyan-200">
                Lihat Semua
            </a>
        </div>

        <div class="space-y-4">
        @forelse($orderTerbaru ?? [] as $order)
            @php
                $status = optional($order)->status ?? 'Diproses';

                $statusClass = match($status) {
                    'Selesai' => 'bg-green-500/15 text-green-300 border-green-500/30',
                    'Dikirim' => 'bg-cyan-500/15 text-cyan-300 border-cyan-500/30',
                    'Dibatalkan' => 'bg-red-500/15 text-red-300 border-red-500/30',
                    default => 'bg-purple-500/15 text-purple-300 border-purple-500/30',
                };
            @endphp

            <div class="rounded-2xl bg-slate-950/40 p-4">
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <h3 class="font-bold text-white">
                            {{ optional($order)->kode_order ?? 'ORD-' . optional($order)->id }}
                        </h3>

                        <p class="text-sm text-slate-400">
                            {{ optional($order)->user?->name ?? 'User tidak ditemukan' }}
                        </p>
                    </div>

                    <span class="rounded-full border px-3 py-1 text-xs font-bold {{ $statusClass }}">
                        {{ $status }}
                    </span>
                </div>

                <p class="mt-3 text-sm text-slate-400">
                    Total:
                    <span class="font-bold text-cyan-300">
                        Rp {{ number_format(optional($order)->total ?? 0, 0, ',', '.') }}
                    </span>
                </p>
            </div>
        @empty
            <div class="rounded-2xl bg-slate-950/40 p-6 text-center text-slate-400">
                Belum ada order terbaru.
            </div>
        @endforelse
        </div>
    </div>

</div>

@endsection