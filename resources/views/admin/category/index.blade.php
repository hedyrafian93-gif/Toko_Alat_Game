@extends('layouts.admin')

@section('konten')

<div class="mb-8 flex flex-col justify-between gap-4 md:flex-row md:items-center">
    <div>
        <h1 class="text-3xl font-extrabold text-white">Data Kategori</h1>
        <p class="mt-2 text-slate-400">Kelola kategori produk alat game.</p>
    </div>

    <a href="/admin/category/tambah"
       class="inline-flex items-center justify-center rounded-2xl bg-gradient-to-r from-purple-500 to-cyan-400 px-6 py-3 font-bold text-white shadow-lg shadow-cyan-500/20 transition hover:scale-[1.02]">
        + Tambah Kategori
    </a>
</div>

<div class="overflow-hidden rounded-3xl border border-white/10 bg-white/5 shadow-2xl">
    <div class="overflow-x-auto">
        <table class="w-full min-w-[700px] text-left">
            <thead class="border-b border-white/10 bg-slate-950/50">
                <tr>
                    <th class="px-6 py-4 text-sm font-bold text-slate-300">No</th>
                    <th class="px-6 py-4 text-sm font-bold text-slate-300">Nama Kategori</th>
                    <th class="px-6 py-4 text-sm font-bold text-slate-300">Deskripsi</th>
                    <th class="px-6 py-4 text-sm font-bold text-slate-300">Aksi</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-white/10">
                @forelse($categories as $category)
                    <tr class="transition hover:bg-white/[0.04]">
                        <td class="px-6 py-4 text-slate-300">
                            {{ $loop->iteration }}
                        </td>

                        <td class="px-6 py-4">
                            <span class="rounded-full border border-purple-400/30 bg-purple-500/10 px-4 py-2 text-sm font-bold text-purple-300">
                                {{ $category->nama }}
                            </span>
                        </td>

                        <td class="px-6 py-4 text-slate-300">
                            {{ $category->deskripsi ?? '-' }}
                        </td>

                        <td class="px-6 py-4">
                            <div class="flex flex-wrap gap-2">
                                <a href="/admin/category/edit/{{ $category->id }}"
                                   class="rounded-xl border border-yellow-400/40 px-4 py-2 text-xs font-bold text-yellow-300 transition hover:bg-yellow-400 hover:text-slate-950">
                                    Edit
                                </a>

                                <form action="/admin/category/delete/{{ $category->id }}" method="POST">
                                    @csrf
                                    <button onclick="return confirm('Hapus kategori ini?')"
                                            class="rounded-xl border border-red-400/40 px-4 py-2 text-xs font-bold text-red-300 transition hover:bg-red-500 hover:text-white">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-10 text-center text-slate-400">
                            Belum ada kategori.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if(method_exists($categories, 'links'))
    <div class="mt-6 text-slate-900">
        {{ $categories->links() }}
    </div>
@endif

@endsection