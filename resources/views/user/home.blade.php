@extends('layouts.master')

@section('konten')

<section class="relative overflow-hidden rounded-[2rem] border border-white/10 bg-white/5 p-8 shadow-2xl shadow-purple-950/30 md:p-12">
    <div class="absolute right-0 top-0 h-72 w-72 rounded-full bg-cyan-400/20 blur-3xl"></div>
    <div class="absolute bottom-0 left-0 h-72 w-72 rounded-full bg-purple-600/20 blur-3xl"></div>

    <div class="relative grid items-center gap-8 md:grid-cols-2">
        <div>
            <span class="mb-4 inline-flex rounded-full border border-cyan-400/30 bg-cyan-400/10 px-4 py-2 text-sm font-semibold text-cyan-300">
                Gaming Gear Store
            </span>

            <h1 class="text-4xl font-extrabold leading-tight text-white md:text-6xl">
                Upgrade Setup Gaming Kamu
            </h1>

            <p class="mt-5 max-w-xl text-slate-300">
                Temukan keyboard, mouse, headset, controller, dan aksesoris gaming terbaik untuk pengalaman bermain yang lebih maksimal.
            </p>

            <div class="mt-8 flex flex-wrap gap-3">
                <a href="/product"
                   class="rounded-2xl bg-gradient-to-r from-purple-500 to-cyan-400 px-6 py-3 font-bold text-white shadow-lg shadow-cyan-500/20 transition hover:scale-105">
                    Belanja Sekarang
                </a>

                <a href="/cart"
                   class="rounded-2xl border border-white/10 px-6 py-3 font-semibold text-slate-200 transition hover:border-cyan-400/50 hover:text-cyan-300">
                    Lihat Cart
                </a>
            </div>
        </div>

        <div class="hidden justify-center md:flex">
            <div class="rounded-[2rem] border border-white/10 bg-slate-950/50 p-8 shadow-2xl">
                <div class="text-9xl">🎮</div>
            </div>
        </div>
    </div>
</section>

<section class="mt-10">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-white">Produk Terbaru</h2>
            <p class="text-sm text-slate-400">Gear pilihan terbaru untuk kamu.</p>
        </div>

        <a href="/product" class="text-sm font-semibold text-cyan-300 hover:text-cyan-200">
            Lihat Semua
        </a>
    </div>

    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
        @forelse ($produk as $item)
            <div class="group overflow-hidden rounded-3xl border border-white/10 bg-white/5 shadow-xl shadow-black/20 transition hover:-translate-y-2 hover:border-cyan-400/40">
                @if($item->gambar)
                    <img src="{{ asset('storage/' . $item->gambar) }}"
                         class="h-52 w-full object-cover transition duration-300 group-hover:scale-105"
                         alt="{{ $item->nama_produk }}">
                @else
                    <div class="flex h-52 items-center justify-center bg-slate-900 text-slate-500">
                        Tidak ada gambar
                    </div>
                @endif

                <div class="p-5">
                    <span class="rounded-full bg-purple-500/10 px-3 py-1 text-xs font-semibold text-purple-300">
                        {{ $item->category->nama ?? 'Gaming Gear' }}
                    </span>

                    <h3 class="mt-3 line-clamp-2 text-lg font-bold text-white">
                        {{ $item->nama_produk }}
                    </h3>

                    <p class="mt-2 text-xl font-extrabold text-cyan-300">
                        Rp {{ number_format($item->harga, 0, ',', '.') }}
                    </p>

                    <a href="/product/detail/{{ $item->id }}"
                       class="mt-4 inline-flex w-full justify-center rounded-2xl bg-slate-900 px-4 py-3 text-sm font-bold text-white transition hover:bg-gradient-to-r hover:from-purple-500 hover:to-cyan-400">
                        Detail Produk
                    </a>
                </div>
            </div>
        @empty
            <div class="col-span-full rounded-3xl border border-white/10 bg-white/5 p-8 text-center text-slate-400">
                Produk belum tersedia.
            </div>
        @endforelse
    </div>
</section>

@endsection