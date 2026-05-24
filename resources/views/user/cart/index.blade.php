@extends('layouts.master')

@section('konten')

<div class="mb-8">
    <h1 class="text-3xl font-extrabold text-white">Keranjang Belanja</h1>
    <p class="mt-2 text-slate-400">Checklist produk yang ingin kamu checkout.</p>
</div>

@php
    $totalCart = $cart->sum(fn($item) => $item->product->harga * $item->jumlah);
@endphp

@if($cart->count() > 0)

    <form id="checkoutForm" action="{{ route('checkout.select') }}" method="POST">
        @csrf
    </form>

    <div class="grid gap-6 lg:grid-cols-3">

        <div class="space-y-4 lg:col-span-2">
            @foreach($cart as $item)
                <div class="cart-item rounded-3xl border border-white/10 bg-white/5 p-5 shadow-xl"
                     data-subtotal="{{ $item->product->harga * $item->jumlah }}"
                     data-jumlah="{{ $item->jumlah }}">

                    <div class="flex flex-col gap-5 md:flex-row">

                        <div class="flex items-start">
                            <input type="checkbox"
                                   name="cart_ids[]"
                                   value="{{ $item->id }}"
                                   form="checkoutForm"
                                   {{ $item->product->stok <= 0 ? 'disabled' : '' }}
                                   class="cart-checkbox mt-2 h-6 w-6 rounded border-white/20 bg-slate-950 text-cyan-400 focus:ring-cyan-400 disabled:cursor-not-allowed disabled:opacity-30">
                        </div>

                        <div class="h-32 w-full overflow-hidden rounded-2xl bg-slate-900 md:w-36">
                            @if($item->product->gambar)
                                <img src="{{ asset('storage/' . $item->product->gambar) }}"
                                     class="h-full w-full object-cover"
                                     alt="{{ $item->product->nama_produk }}">
                            @else
                                <div class="flex h-full items-center justify-center text-sm text-slate-500">
                                    No Image
                                </div>
                            @endif
                        </div>

                        <div class="flex-1">
                            <h3 class="text-lg font-bold text-white">
                                {{ $item->product->nama_produk }}
                            </h3>

                            <p class="mt-1 text-sm text-slate-400">
                                {{ $item->product->category->nama ?? '-' }}
                            </p>

                            @if($item->product->stok <= 0)
                                <div class="mt-2 inline-flex items-center rounded-full border border-red-500/20 bg-red-500/15 px-3 py-1 text-xs font-bold text-red-300">
                                    Stok Habis
                                </div>
                            @elseif($item->product->stok <= 5)
                                <div class="mt-2 inline-flex items-center rounded-full border border-yellow-500/20 bg-yellow-500/15 px-3 py-1 text-xs font-bold text-yellow-300">
                                    Sisa {{ $item->product->stok }} stok
                                </div>
                            @endif

                            <p class="mt-3 text-xl font-extrabold text-cyan-300">
                                Rp {{ number_format($item->product->harga, 0, ',', '.') }}
                            </p>

                            <p class="mt-1 text-sm text-slate-400">
                                Subtotal:
                                <span class="font-bold text-white">
                                    Rp {{ number_format($item->product->harga * $item->jumlah, 0, ',', '.') }}
                                </span>
                            </p>
                        </div>

                        <div class="flex flex-col justify-between gap-3 md:w-48">

                            <form action="{{ route('cart.update', $item->id) }}" method="POST">
                                @csrf

                                <label class="mb-2 block text-sm text-slate-400">Jumlah</label>

                                <input type="number"
                                       name="jumlah"
                                       value="{{ $item->jumlah }}"
                                       min="1"
                                       max="{{ $item->product->stok }}"
                                       {{ $item->product->stok <= 0 ? 'disabled' : '' }}
                                       class="w-full rounded-2xl border border-white/10 bg-slate-950/70 px-4 py-3 text-white outline-none focus:border-cyan-400 disabled:cursor-not-allowed disabled:opacity-40">

                                <button type="submit"
                                        {{ $item->product->stok <= 0 ? 'disabled' : '' }}
                                        class="mt-3 w-full rounded-2xl border border-cyan-400/40 px-4 py-2 text-sm font-semibold text-cyan-300 transition hover:bg-cyan-400 hover:text-slate-950 disabled:cursor-not-allowed disabled:opacity-40">
                                    Update
                                </button>
                            </form>

                            <form action="{{ route('cart.delete', $item->id) }}" method="POST">
                                @csrf

                                <button type="submit"
                                        onclick="return confirm('Hapus produk dari cart?')"
                                        class="w-full rounded-2xl bg-red-500/15 px-4 py-2 text-sm font-semibold text-red-300 transition hover:bg-red-500 hover:text-white">
                                    Hapus
                                </button>
                            </form>

                        </div>

                    </div>
                </div>
            @endforeach
        </div>

        <div>
            <div class="sticky top-28 rounded-3xl border border-white/10 bg-white/5 p-6 shadow-2xl">
                <h2 class="text-xl font-bold text-white">Ringkasan</h2>

                <div class="mt-5 space-y-3 text-sm">
                    <div class="flex justify-between text-slate-400">
                        <span>Total Item Terpilih</span>
                        <span id="selectedCount">0</span>
                    </div>

                    <div class="flex justify-between text-slate-400">
                        <span>Jumlah Produk Terpilih</span>
                        <span id="selectedProductCount">0</span>
                    </div>

                    <div class="border-t border-white/10 pt-4">
                        <div class="flex justify-between">
                            <span class="text-slate-300">Total Terpilih</span>
                            <span id="selectedTotal" class="text-2xl font-extrabold text-cyan-300">
                                Rp 0
                            </span>
                        </div>
                    </div>
                </div>

                <button type="submit"
                        form="checkoutForm"
                        class="mt-6 block w-full rounded-2xl bg-gradient-to-r from-purple-500 to-cyan-400 px-6 py-3 text-center font-bold text-white shadow-lg shadow-cyan-500/20 transition hover:scale-[1.02]">
                    Lanjut Checkout
                </button>

                <a href="/product"
                   class="mt-3 block rounded-2xl border border-white/10 px-6 py-3 text-center font-semibold text-slate-300 transition hover:border-cyan-400/50 hover:text-cyan-300">
                    Belanja Lagi
                </a>

                <div class="mt-5 border-t border-white/10 pt-4 text-xs text-slate-500">
                    Total seluruh cart:
                    <span class="font-bold text-slate-300">
                        Rp {{ number_format($totalCart, 0, ',', '.') }}
                    </span>
                </div>
            </div>
        </div>

    </div>

    <script>
        const checkboxes = document.querySelectorAll('.cart-checkbox');
        const selectedCount = document.getElementById('selectedCount');
        const selectedProductCount = document.getElementById('selectedProductCount');
        const selectedTotal = document.getElementById('selectedTotal');
        const checkoutForm = document.getElementById('checkoutForm');

        function formatRupiah(number) {
            return new Intl.NumberFormat('id-ID').format(number);
        }

        function updateSummary() {
            let total = 0;
            let totalItem = 0;
            let productCount = 0;

            checkboxes.forEach((checkbox) => {
                if (checkbox.checked) {
                    const item = checkbox.closest('.cart-item');

                    total += parseInt(item.dataset.subtotal);
                    totalItem += parseInt(item.dataset.jumlah);
                    productCount++;
                }
            });

            selectedCount.textContent = totalItem;
            selectedProductCount.textContent = productCount;
            selectedTotal.textContent = 'Rp ' + formatRupiah(total);
        }

        checkboxes.forEach((checkbox) => {
            checkbox.addEventListener('change', updateSummary);
        });

        checkoutForm.addEventListener('submit', function(e) {
            const checked = document.querySelectorAll('.cart-checkbox:checked');

            if (checked.length === 0) {
                e.preventDefault();

                Swal.fire({
                    icon: 'error',
                    title: 'Belum ada produk dipilih',
                    text: 'Pilih minimal 1 produk untuk checkout.',
                    background: '#171a33',
                    color: '#fff'
                });
            }
        });
    </script>

@else
    <div class="rounded-[2rem] border border-white/10 bg-white/5 p-10 text-center shadow-xl">
        <div class="text-6xl">🛒</div>

        <h2 class="mt-4 text-2xl font-bold text-white">
            Cart masih kosong
        </h2>

        <p class="mt-2 text-slate-400">
            Yuk cari gear gaming favorit kamu.
        </p>

        <a href="/product"
           class="mt-6 inline-block rounded-2xl bg-gradient-to-r from-purple-500 to-cyan-400 px-7 py-3 font-bold text-white">
            Lihat Produk
        </a>
    </div>
@endif

@endsection