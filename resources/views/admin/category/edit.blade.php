@extends('layouts.admin')

@section('konten')

<div class="mb-8">
    <h1 class="text-3xl font-extrabold text-white">Edit Kategori</h1>
    <p class="mt-2 text-slate-400">Perbarui data kategori produk.</p>
</div>

<div class="rounded-3xl border border-white/10 bg-white/5 p-6 shadow-2xl">
    <form action="/admin/category/update/{{ $category->id }}" method="POST">
        @csrf

        <div class="grid gap-6">
            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-300">
                    Nama Kategori
                </label>

                <input type="text"
                       name="nama"
                       value="{{ old('nama', $category->nama) }}"
                       required
                       class="w-full rounded-2xl border border-white/10 bg-slate-950/70 px-4 py-3 text-white outline-none focus:border-cyan-400">
            </div>

            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-300">
                    Deskripsi
                </label>

                <textarea name="deskripsi"
                          rows="5"
                          class="w-full rounded-2xl border border-white/10 bg-slate-950/70 px-4 py-3 text-white outline-none focus:border-cyan-400">{{ old('deskripsi', $category->deskripsi) }}</textarea>
            </div>
        </div>

        <div class="mt-8 flex flex-wrap gap-3">
            <button class="rounded-2xl bg-gradient-to-r from-purple-500 to-cyan-400 px-7 py-3 font-bold text-white shadow-lg shadow-cyan-500/20 transition hover:scale-[1.02]">
                Update Kategori
            </button>

            <a href="/admin/category"
               class="rounded-2xl border border-white/10 px-7 py-3 font-semibold text-slate-300 transition hover:border-cyan-400/50 hover:text-cyan-300">
                Kembali
            </a>
        </div>
    </form>
</div>

@endsection