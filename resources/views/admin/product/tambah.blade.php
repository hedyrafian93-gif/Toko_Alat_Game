@extends('layouts.admin')

@section('konten')

<div class="mb-8">
    <h1 class="text-3xl font-extrabold text-white">Tambah Produk</h1>
    <p class="mt-2 text-slate-400">Masukkan data produk gaming baru.</p>
</div>

<div class="rounded-3xl border border-white/10 bg-white/5 p-6 shadow-2xl">
    <form action="/admin/product/tambah" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="grid gap-6 md:grid-cols-2">
            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-300">Nama Produk</label>
                <input type="text"
                       name="nama_produk"
                       value="{{ old('nama_produk') }}"
                       required
                       class="w-full rounded-2xl border border-white/10 bg-slate-950/70 px-4 py-3 text-white outline-none focus:border-cyan-400">
            </div>

            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-300">Kategori</label>
                <select name="category_id"
                        required
                        class="w-full rounded-2xl border border-white/10 bg-slate-950/70 px-4 py-3 text-white outline-none focus:border-cyan-400">
                    <option value="">Pilih Kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-300">Harga</label>
                <input type="number"
                       name="harga"
                       value="{{ old('harga') }}"
                       required
                       min="0"
                       class="w-full rounded-2xl border border-white/10 bg-slate-950/70 px-4 py-3 text-white outline-none focus:border-cyan-400">
            </div>

            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-300">Stok</label>
                <input type="number"
                       name="stok"
                       value="{{ old('stok') }}"
                       required
                       min="0"
                       class="w-full rounded-2xl border border-white/10 bg-slate-950/70 px-4 py-3 text-white outline-none focus:border-cyan-400">
            </div>

            <div class="md:col-span-2">
                <label class="mb-2 block text-sm font-semibold text-slate-300">Gambar Produk</label>
                <input type="file"
                       name="gambar"
                       accept="image/*"
                       class="w-full rounded-2xl border border-white/10 bg-slate-950/70 px-4 py-3 text-slate-300 file:mr-4 file:rounded-xl file:border-0 file:bg-cyan-400 file:px-4 file:py-2 file:font-bold file:text-slate-950">
            </div>

            <div class="md:col-span-2">
                <label class="mb-2 block text-sm font-semibold text-slate-300">Deskripsi</label>
                <textarea name="deskripsi"
                          rows="5"
                          class="w-full rounded-2xl border border-white/10 bg-slate-950/70 px-4 py-3 text-white outline-none focus:border-cyan-400">{{ old('deskripsi') }}</textarea>
            </div>
        </div>

        <div class="mt-8 flex flex-wrap gap-3">
            <button class="rounded-2xl bg-gradient-to-r from-purple-500 to-cyan-400 px-7 py-3 font-bold text-white shadow-lg shadow-cyan-500/20 transition hover:scale-[1.02]">
                Simpan Produk
            </button>

            <a href="/admin/product"
               class="rounded-2xl border border-white/10 px-7 py-3 font-semibold text-slate-300 transition hover:border-cyan-400/50 hover:text-cyan-300">
                Kembali
            </a>
        </div>
    </form>
</div>

@endsection