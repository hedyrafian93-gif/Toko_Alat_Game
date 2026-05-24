@extends('layouts.admin')

@section('konten')

<div class="mb-8">
    <h1 class="text-3xl font-extrabold text-white">Data Pesanan</h1>
    <p class="mt-2 text-slate-400">Kelola status pesanan pelanggan.</p>
</div>

<div class="space-y-6">
    @forelse($orders as $order)
        @php
            $status = $order->status ?? 'Diproses';

            $statusClass = match($status) {
                'Selesai' => 'bg-green-500/15 text-green-300 border-green-500/30',
                'Dikirim' => 'bg-cyan-500/15 text-cyan-300 border-cyan-500/30',
                'Dibatalkan' => 'bg-red-500/15 text-red-300 border-red-500/30',
                default => 'bg-purple-500/15 text-purple-300 border-purple-500/30',
            };
        @endphp

        <div class="rounded-3xl border border-white/10 bg-white/5 p-6 shadow-xl">
            <div class="flex flex-col justify-between gap-4 border-b border-white/10 pb-5 md:flex-row md:items-center">
                <div>
                    <h2 class="text-xl font-extrabold text-white">
                        {{ $order->kode_order ?? 'ORD-' . $order->id }}
                    </h2>

                    <p class="mt-1 text-sm text-slate-400">
                        Pelanggan:
                        <span class="font-semibold text-white">
                            {{ $order->user->name ?? 'User tidak ditemukan' }}
                        </span>
                    </p>
                </div>

                <span class="w-fit rounded-full border px-4 py-2 text-sm font-bold {{ $statusClass }}">
                    {{ $status }}
                </span>
            </div>

            <div class="mt-5 grid gap-4 md:grid-cols-3">
                <div class="rounded-2xl bg-slate-950/40 p-4">
                    <p class="text-sm text-slate-400">Total Pesanan</p>
                    <h3 class="mt-1 text-2xl font-extrabold text-cyan-300">
                        Rp {{ number_format($order->total ?? 0, 0, ',', '.') }}
                    </h3>
                </div>

                <div class="rounded-2xl bg-slate-950/40 p-4">
                    <p class="text-sm text-slate-400">Nomor HP</p>
                    <h3 class="mt-1 font-bold text-white">
                        {{ $order->no_hp ?? '-' }}
                    </h3>
                </div>

                <div class="rounded-2xl bg-slate-950/40 p-4">
                    <p class="text-sm text-slate-400">Tanggal Order</p>
                    <h3 class="mt-1 font-bold text-white">
                        {{ optional($order->created_at)->format('d M Y H:i') ?? '-' }}
                    </h3>
                </div>
            </div>

            <div class="mt-4 rounded-2xl bg-slate-950/40 p-4">
                <p class="text-sm text-slate-400">Alamat Pengiriman</p>
                <p class="mt-1 text-white">
                    {{ $order->alamat ?? '-' }}
                </p>
            </div>

            <div class="mt-5">
                <h3 class="mb-3 font-bold text-white">Produk Dipesan</h3>

                <div class="overflow-hidden rounded-2xl border border-white/10">
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[700px] text-left">
                            <thead class="bg-slate-950/60">
                                <tr>
                                    <th class="px-4 py-3 text-sm font-bold text-slate-300">Produk</th>
                                    <th class="px-4 py-3 text-sm font-bold text-slate-300">Harga</th>
                                    <th class="px-4 py-3 text-sm font-bold text-slate-300">Jumlah</th>
                                    <th class="px-4 py-3 text-sm font-bold text-slate-300">Subtotal</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-white/10">
                                @forelse($order->details ?? [] as $detail)
                                    <tr>
                                        <td class="px-4 py-3 text-white">
                                            {{ $detail->product->nama_produk ?? 'Produk dihapus' }}
                                        </td>

                                        <td class="px-4 py-3 text-slate-300">
                                            Rp {{ number_format($detail->harga ?? 0, 0, ',', '.') }}
                                        </td>

                                        <td class="px-4 py-3 text-slate-300">
                                            {{ $detail->jumlah ?? 0 }}
                                        </td>

                                        <td class="px-4 py-3 font-bold text-cyan-300">
                                            Rp {{ number_format($detail->subtotal ?? 0, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-4 py-6 text-center text-slate-400">
                                            Detail produk tidak tersedia.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            @if(! in_array($status, ['Selesai', 'Dibatalkan']))
                <form action="{{ route('admin.order.status', $order->id) }}" method="POST"
                      class="mt-5 flex flex-col gap-3 rounded-2xl border border-white/10 bg-slate-950/40 p-4 md:flex-row md:items-center">
                    @csrf

                    <label class="text-sm font-semibold text-slate-300">
                        Ubah Status
                    </label>

                    <select name="status"
                            class="flex-1 rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-white outline-none focus:border-cyan-400">
                        <option value="Diproses" {{ $status == 'Diproses' ? 'selected' : '' }}>
                            Diproses
                        </option>
                        <option value="Dikirim" {{ $status == 'Dikirim' ? 'selected' : '' }}>
                            Dikirim
                        </option>
                    </select>

                    <button class="rounded-2xl bg-gradient-to-r from-purple-500 to-cyan-400 px-6 py-3 font-bold text-white shadow-lg shadow-cyan-500/20 transition hover:scale-[1.02]">
                        Simpan
                    </button>
                </form>
            @else
                <div class="mt-5 rounded-2xl border border-white/10 bg-slate-950/40 p-4 text-sm text-slate-400">
                    Pesanan sudah berstatus <span class="font-bold text-white">{{ $status }}</span>, admin tidak dapat mengubah status ini.
                </div>
            @endif
        </div>
    @empty
        <div class="rounded-[2rem] border border-white/10 bg-white/5 p-10 text-center">
            <div class="text-6xl">📦</div>
            <h2 class="mt-4 text-2xl font-bold text-white">Belum ada pesanan</h2>
            <p class="mt-2 text-slate-400">Data pesanan pelanggan akan muncul di sini.</p>
        </div>
    @endforelse
</div>

@if(method_exists($orders, 'links'))
    <div class="mt-6 text-slate-900">
        {{ $orders->links() }}
    </div>
@endif

@endsection