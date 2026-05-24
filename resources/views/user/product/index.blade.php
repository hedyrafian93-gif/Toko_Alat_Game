@extends('layouts.master')

@section('konten')

<div class="mb-8">
    <h1 class="text-3xl font-extrabold text-white">Katalog Produk</h1>
    <p class="mt-2 text-slate-400">Cari perlengkapan gaming favorit kamu.</p>
</div>

<form method="GET" action="/product" class="mb-8 rounded-3xl border border-white/10 bg-white/5 p-5 shadow-xl">
    <div class="grid gap-4 md:grid-cols-4">
        <input type="text"
               name="search"
               value="{{ request('search') }}"
               placeholder="Cari produk..."
               class="rounded-2xl border border-white/10 bg-slate-950/70 px-4 py-3 text-white outline-none focus:border-cyan-400">

        <select name="category_id"
                class="rounded-2xl border border-white/10 bg-slate-950/70 px-4 py-3 text-white outline-none focus:border-cyan-400">
            <option value="">Semua Kategori</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                    {{ $category->nama }}
                </option>
            @endforeach
        </select>

        <select name="sort"
                class="rounded-2xl border border-white/10 bg-slate-950/70 px-4 py-3 text-white outline-none focus:border-cyan-400">
            <option value="">Urutkan</option>
            <option value="termurah" {{ request('sort') == 'termurah' ? 'selected' : '' }}>Harga Termurah</option>
            <option value="termahal" {{ request('sort') == 'termahal' ? 'selected' : '' }}>Harga Termahal</option>
        </select>

        <button class="rounded-2xl bg-gradient-to-r from-purple-500 to-cyan-400 px-5 py-3 font-bold text-white shadow-lg shadow-cyan-500/20 transition hover:scale-[1.02]">
            Filter
        </button>
    </div>
</form>

<div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
    @forelse ($produk as $item)
        <div class="group overflow-hidden rounded-3xl border border-white/10 bg-white/5 shadow-xl shadow-black/20 transition hover:-translate-y-2 hover:border-cyan-400/40">
            @if($item->gambar)
                <img src="{{ asset('storage/' . $item->gambar) }}"
                     class="h-56 w-full object-cover transition duration-300 group-hover:scale-105"
                     alt="{{ $item->nama_produk }}">
            @else
                <div class="flex h-56 items-center justify-center bg-slate-900 text-slate-500">
                    Tidak ada gambar
                </div>
            @endif

            <div class="p-5">
                <span class="rounded-full bg-purple-500/10 px-3 py-1 text-xs font-semibold text-purple-300">
                    {{ $item->category->nama ?? '-' }}
                </span>

                <h3 class="mt-3 line-clamp-2 text-lg font-bold text-white">
                    {{ $item->nama_produk }}
                </h3>

                <p class="mt-2 text-xl font-extrabold text-cyan-300">
                    Rp {{ number_format($item->harga, 0, ',', '.') }}
                </p>

                <p class="mt-1 text-sm text-slate-400">
                    Stok: {{ $item->stok }}
                </p>

                <div class="mt-5 grid gap-2">
                    <a href="/product/detail/{{ $item->id }}"
                       class="rounded-2xl border border-white/10 px-4 py-2 text-center text-sm font-semibold text-white transition hover:border-cyan-400/50 hover:text-cyan-300">
                        Detail
                    </a>

                    <form action="{{ route('cart.add', $item->id) }}" method="POST">
                        @csrf
                        <button class="w-full rounded-2xl bg-gradient-to-r from-purple-500 to-cyan-400 px-4 py-2 text-sm font-bold text-white transition hover:scale-[1.02]">
                            Tambah Cart
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="col-span-full rounded-3xl border border-white/10 bg-white/5 p-8 text-center text-slate-400">
            Produk tidak ditemukan.
        </div>
    @endforelse
</div>

<div class="mt-8 text-slate-900">
    {{ $produk->links() }}
</div>

@endsection