@extends('layouts.master')

@section('konten')

<div class="mb-8">
    <h1 class="text-3xl font-extrabold text-white">Checkout</h1>
    <p class="mt-2 text-slate-400">Pastikan data penerima dan pesanan sudah benar.</p>
</div>

@php
    $total = $cart->sum(fn($item) => $item->product->harga * $item->jumlah);
@endphp

@if($cart->count() > 0)
    <form action="{{ route('checkout.store') }}" method="POST">
        @csrf

        <div class="grid gap-8 lg:grid-cols-3">

            <div class="space-y-6 lg:col-span-2">

                <div class="rounded-3xl border border-white/10 bg-white/5 p-6 shadow-xl">
                    <h2 class="mb-5 text-xl font-extrabold text-white">Data Penerima</h2>

                    <div class="grid gap-5 md:grid-cols-2">
                        <div>
                            <label class="mb-2 block text-sm font-semibold text-slate-300">
                                Nomor HP
                            </label>
                            <input type="text"
                                   name="no_hp"
                                   value="{{ old('no_hp', $user->no_hp) }}"
                                   class="w-full rounded-2xl border border-white/10 bg-slate-950/70 px-4 py-3 text-white outline-none focus:border-cyan-400"
                                   required>
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-semibold text-slate-300">
                                Nama Penerima
                            </label>
                            <input type="text"
                                   value="{{ $user->name }}"
                                   class="w-full rounded-2xl border border-white/10 bg-slate-950/70 px-4 py-3 text-slate-400 outline-none"
                                   readonly>
                        </div>
                    </div>

                    <div class="mt-5">
                        <label class="mb-2 block text-sm font-semibold text-slate-300">
                            Alamat
                        </label>
                        <textarea name="alamat"
                                  rows="4"
                                  class="w-full rounded-2xl border border-white/10 bg-slate-950/70 px-4 py-3 text-white outline-none focus:border-cyan-400"
                                  required>{{ old('alamat', $user->alamat) }}</textarea>
                    </div>

                    <p class="mt-3 text-sm text-slate-400">
                        Data otomatis diambil dari profile, tapi masih bisa kamu ubah untuk pesanan ini.
                    </p>
                </div>

                <div class="rounded-3xl border border-white/10 bg-white/5 p-6 shadow-xl">
                    <h2 class="mb-5 text-xl font-extrabold text-white">Produk Dipesan</h2>

                    <div class="space-y-4">
                        @foreach($cart as $item)
                            <div class="flex gap-4 rounded-2xl bg-slate-950/50 p-4">
                                <div class="h-20 w-20 overflow-hidden rounded-xl bg-slate-900">
                                    @if($item->product->gambar)
                                        <img src="{{ asset('storage/' . $item->product->gambar) }}"
                                             class="h-full w-full object-cover"
                                             alt="{{ $item->product->nama_produk }}">
                                    @else
                                        <div class="flex h-full items-center justify-center text-xs text-slate-500">
                                            No Image
                                        </div>
                                    @endif
                                </div>

                                <div class="flex-1">
                                    <h3 class="font-bold text-white">
                                        {{ $item->product->nama_produk }}
                                    </h3>
                                    <p class="text-sm text-slate-400">
                                        {{ $item->jumlah }} x Rp {{ number_format($item->product->harga, 0, ',', '.') }}
                                    </p>
                                </div>

                                <div class="text-right font-bold text-cyan-300">
                                    Rp {{ number_format($item->product->harga * $item->jumlah, 0, ',', '.') }}
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

            </div>

            <div>
                <div class="sticky top-28 rounded-3xl border border-white/10 bg-white/5 p-6 shadow-2xl">
                    <h2 class="text-xl font-extrabold text-white">Ringkasan Order</h2>

                    <div class="mt-5 space-y-3 text-sm">
                        <div class="flex justify-between text-slate-400">
                            <span>Total Item</span>
                            <span>{{ $cart->sum('jumlah') }}</span>
                        </div>

                        <div class="flex justify-between text-slate-400">
                            <span>Total Produk</span>
                            <span>{{ $cart->count() }}</span>
                        </div>

                        <div class="border-t border-white/10 pt-4">
                            <div class="flex justify-between">
                                <span class="font-bold text-white">Total Bayar</span>
                                <span class="text-xl font-extrabold text-cyan-300">
                                    Rp {{ number_format($total, 0, ',', '.') }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <button class="mt-6 w-full rounded-2xl bg-gradient-to-r from-purple-500 to-cyan-400 px-5 py-3 font-bold text-white shadow-lg shadow-cyan-500/20 transition hover:scale-[1.02]">
                        Buat Pesanan
                    </button>

                    <a href="/cart"
                       class="mt-3 block rounded-2xl border border-white/10 px-5 py-3 text-center font-semibold text-slate-300 transition hover:border-cyan-400/50 hover:text-cyan-300">
                        Kembali ke Cart
                    </a>
                </div>
            </div>

        </div>
    </form>
@else
    <div class="rounded-[2rem] border border-white/10 bg-white/5 p-10 text-center shadow-xl">
        <div class="text-6xl">🛒</div>
        <h2 class="mt-5 text-2xl font-extrabold text-white">Cart masih kosong</h2>
        <a href="/product"
           class="mt-6 inline-block rounded-2xl bg-gradient-to-r from-purple-500 to-cyan-400 px-6 py-3 font-bold text-white">
            Lihat Produk
        </a>
    </div>
@endif

@endsection