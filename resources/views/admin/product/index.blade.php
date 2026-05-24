@extends('layouts.admin')

@section('konten')

<div class="mb-8 flex flex-col justify-between gap-4 md:flex-row md:items-center">
    <div>
        <h1 class="text-3xl font-extrabold text-white">Data Produk</h1>
        <p class="mt-2 text-slate-400">Kelola produk alat game yang tersedia di toko.</p>
    </div>

    <a href="/admin/product/tambah"
       class="inline-flex items-center justify-center rounded-2xl bg-gradient-to-r from-purple-500 to-cyan-400 px-6 py-3 font-bold text-white shadow-lg shadow-cyan-500/20 transition hover:scale-[1.02]">
        + Tambah Produk
    </a>
</div>

<div class="overflow-hidden rounded-3xl border border-white/10 bg-white/5 shadow-2xl">
    <div class="overflow-x-auto">
        <table class="w-full min-w-[900px] text-left">
            <thead class="border-b border-white/10 bg-slate-950/50">
                <tr>
                    <th class="px-6 py-4 text-sm font-bold text-slate-300">No</th>
                    <th class="px-6 py-4 text-sm font-bold text-slate-300">Gambar</th>
                    <th class="px-6 py-4 text-sm font-bold text-slate-300">Produk</th>
                    <th class="px-6 py-4 text-sm font-bold text-slate-300">Kategori</th>
                    <th class="px-6 py-4 text-sm font-bold text-slate-300">Harga</th>
                    <th class="px-6 py-4 text-sm font-bold text-slate-300">Stok</th>
                    <th class="px-6 py-4 text-sm font-bold text-slate-300">Aksi</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-white/10">
                @forelse ($produk as $item)
                    <tr class="transition hover:bg-white/[0.04]">
                        <td class="px-6 py-4 text-slate-300">
                            {{ $loop->iteration }}
                        </td>

                        <td class="px-6 py-4">
                            @if($item->gambar)
                                <img src="{{ asset('storage/' . $item->gambar) }}"
                                     class="h-16 w-16 rounded-2xl object-cover ring-1 ring-white/10"
                                     alt="{{ $item->nama_produk }}">
                            @else
                                <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-slate-900 text-xs text-slate-500">
                                    No Img
                                </div>
                            @endif
                        </td>

                        <td class="px-6 py-4">
                            <p class="font-bold text-white">{{ $item->nama_produk }}</p>
                            <p class="mt-1 line-clamp-1 max-w-xs text-sm text-slate-400">
                                {{ $item->deskripsi ?? 'Tidak ada deskripsi' }}
                            </p>
                        </td>

                        <td class="px-6 py-4">
                            <span class="rounded-full border border-purple-400/30 bg-purple-500/10 px-3 py-1 text-xs font-bold text-purple-300">
                                {{ $item->category->nama ?? '-' }}
                            </span>
                        </td>

                        <td class="px-6 py-4 font-bold text-cyan-300">
                            Rp {{ number_format($item->harga, 0, ',', '.') }}
                        </td>

                        <td class="px-6 py-5">
                            @if($item->stok <= 0)

                                <span class="inline-flex min-w-[90px] justify-center whitespace-nowrap rounded-full border border-red-500/30 bg-red-500/10 px-4 py-2 text-xs font-bold text-red-300">
                                    Habis
                                </span>

                            @elseif($item->stok <= 5)

                                <span class="inline-flex min-w-[130px] justify-center whitespace-nowrap rounded-full border border-yellow-500/30 bg-yellow-500/10 px-4 py-2 text-xs font-bold text-yellow-300">
                                    {{ $item->stok }} hampir habis
                                </span>

                            @else

                                <span class="inline-flex min-w-[120px] justify-center whitespace-nowrap rounded-full border border-green-500/30 bg-green-500/10 px-4 py-2 text-xs font-bold text-green-300">
                                    {{ $item->stok }} tersedia
                                </span>

                            @endif
                        </td>

                        <td class="px-6 py-4">
                            <div class="flex flex-wrap gap-2">
                                <a href="/admin/product/edit/{{ $item->id }}"
                                   class="rounded-xl border border-yellow-400/40 px-4 py-2 text-xs font-bold text-yellow-300 transition hover:bg-yellow-400 hover:text-slate-950">
                                    Edit
                                </a>

                                <form action="/admin/product/delete/{{ $item->id }}" method="POST">
                                    @csrf
                                    <button onclick="return confirm('Hapus produk ini?')"
                                            class="rounded-xl border border-red-400/40 px-4 py-2 text-xs font-bold text-red-300 transition hover:bg-red-500 hover:text-white">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-10 text-center text-slate-400">
                            Belum ada produk.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if(method_exists($produk, 'links'))
    <div class="mt-6 text-slate-900">
        {{ $produk->links() }}
    </div>
@endif

@endsection