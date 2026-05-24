@extends('layouts.master')

@section('konten')

<div class="grid gap-8 rounded-[2rem] border border-white/10 bg-white/5 p-6 shadow-2xl md:grid-cols-2 md:p-8">
    <div>
        @if($product->gambar)
            <img src="{{ asset('storage/' . $product->gambar) }}"
                 class="h-[420px] w-full rounded-[2rem] object-cover shadow-2xl"
                 alt="{{ $product->nama_produk }}">
        @else
            <div class="flex h-[420px] items-center justify-center rounded-[2rem] bg-slate-900 text-slate-500">
                Tidak ada gambar
            </div>
        @endif
    </div>

    <div class="flex flex-col justify-center">
        <span class="mb-4 w-fit rounded-full bg-purple-500/10 px-4 py-2 text-sm font-semibold text-purple-300">
            {{ $product->category->nama ?? 'Gaming Gear' }}
        </span>

        <h1 class="text-4xl font-extrabold text-white">
            {{ $product->nama_produk }}
        </h1>

        <p class="mt-4 text-3xl font-extrabold text-cyan-300">
            Rp {{ number_format($product->harga, 0, ',', '.') }}
        </p>

        <div class="mt-5 flex flex-wrap gap-3">
            <span class="rounded-2xl border border-white/10 bg-slate-950/50 px-4 py-2 text-sm text-slate-300">
                Stok: {{ $product->stok }}
            </span>

            <span class="rounded-2xl border border-white/10 bg-slate-950/50 px-4 py-2 text-sm text-slate-300">
                Kategori: {{ $product->category->nama ?? '-' }}
            </span>
        </div>

        <div class="mt-6 rounded-3xl border border-white/10 bg-slate-950/40 p-5">
            <h3 class="mb-3 text-lg font-bold text-white">Deskripsi Produk</h3>

            <div class="whitespace-pre-line leading-relaxed text-slate-300">
                {{ $product->deskripsi ?? 'Belum ada deskripsi produk.' }}
            </div>
        </div>

        <div class="mt-8 flex flex-wrap gap-3">
            <form action="{{ route('cart.add', $product->id) }}" method="POST">
                @csrf
                <button class="rounded-2xl bg-gradient-to-r from-purple-500 to-cyan-400 px-7 py-3 font-bold text-white shadow-lg shadow-cyan-500/20 transition hover:scale-105">
                    Tambah ke Cart
                </button>
            </form>

            <a href="/product"
               class="rounded-2xl border border-white/10 px-7 py-3 font-semibold text-slate-200 transition hover:border-cyan-400/50 hover:text-cyan-300">
                Kembali
            </a>
        </div>
    </div>
</div>

@endsection