<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel - GameStore</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Tailwind dari Vite --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Font --}}
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    {{-- SweetAlert2 --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }
    </style>
</head>

<body class="min-h-screen bg-[#070816] text-slate-100">

<div class="fixed inset-0 -z-10">
    <div class="absolute left-0 top-0 h-96 w-96 rounded-full bg-purple-600/20 blur-3xl"></div>
    <div class="absolute right-0 top-24 h-96 w-96 rounded-full bg-cyan-400/10 blur-3xl"></div>
    <div class="absolute bottom-0 left-1/3 h-96 w-96 rounded-full bg-pink-500/10 blur-3xl"></div>
</div>

<div class="min-h-screen lg:flex">

    {{-- Sidebar Desktop --}}
    <aside class="hidden w-72 border-r border-white/10 bg-[#0b0d1f]/90 backdrop-blur-xl lg:fixed lg:inset-y-0 lg:flex lg:flex-col">

        <div class="flex h-20 items-center gap-3 border-b border-white/10 px-6">
            <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-gradient-to-br from-purple-500 to-cyan-400 text-xl shadow-lg shadow-cyan-500/20">
                🎮
            </div>

            <div>
                <h1 class="text-lg font-extrabold text-white">
                    Game<span class="text-cyan-400">Store</span>
                </h1>
                <p class="text-xs text-slate-400">Admin Dashboard</p>
            </div>
        </div>

        <nav class="flex-1 space-y-2 px-4 py-6">
            <a href="/admin/dashboard"
               class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-semibold transition
                      {{ request()->is('admin/dashboard') ? 'bg-gradient-to-r from-purple-500 to-cyan-400 text-white shadow-lg shadow-cyan-500/20' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                <span>📊</span>
                Dashboard
            </a>

            <a href="/admin/product"
               class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-semibold transition
                      {{ request()->is('admin/product*') ? 'bg-gradient-to-r from-purple-500 to-cyan-400 text-white shadow-lg shadow-cyan-500/20' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                <span>🕹️</span>
                Produk
            </a>

            <a href="/admin/category"
               class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-semibold transition
                      {{ request()->is('admin/category*') ? 'bg-gradient-to-r from-purple-500 to-cyan-400 text-white shadow-lg shadow-cyan-500/20' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                <span>🗂️</span>
                Kategori
            </a>

            <a href="/admin/order"
               class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-semibold transition
                      {{ request()->is('admin/order*') ? 'bg-gradient-to-r from-purple-500 to-cyan-400 text-white shadow-lg shadow-cyan-500/20' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                <span>📦</span>
                Pesanan
            </a>
        </nav>

        <div class="border-t border-white/10 p-4">
            <div class="mb-4 rounded-2xl border border-white/10 bg-white/5 p-4">
                <p class="text-xs text-slate-400">Login sebagai</p>
                <p class="mt-1 font-bold text-white">{{ auth()->user()->name ?? 'Admin' }}</p>
                <p class="text-xs text-cyan-300">{{ auth()->user()->email ?? '-' }}</p>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="w-full rounded-2xl border border-red-400/40 px-4 py-3 text-sm font-bold text-red-300 transition hover:bg-red-500 hover:text-white">
                    Logout
                </button>
            </form>
        </div>
    </aside>

    {{-- Mobile Topbar --}}
    <div class="border-b border-white/10 bg-[#0b0d1f]/90 px-4 py-4 backdrop-blur-xl lg:hidden">
        <div class="flex items-center justify-between">
            <a href="/admin/dashboard" class="flex items-center gap-2 font-extrabold">
                <span class="flex h-10 w-10 items-center justify-center rounded-2xl bg-gradient-to-br from-purple-500 to-cyan-400">🎮</span>
                Game<span class="text-cyan-400">Store</span>
            </a>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="rounded-xl border border-red-400/40 px-3 py-2 text-xs font-bold text-red-300">
                    Logout
                </button>
            </form>
        </div>

        <div class="mt-4 grid grid-cols-4 gap-2 text-center text-xs">
            <a href="/admin/dashboard"
               class="rounded-xl px-2 py-2 {{ request()->is('admin/dashboard') ? 'bg-cyan-400 text-slate-950 font-bold' : 'bg-white/5 text-slate-300' }}">
                Dashboard
            </a>

            <a href="/admin/product"
               class="rounded-xl px-2 py-2 {{ request()->is('admin/product*') ? 'bg-cyan-400 text-slate-950 font-bold' : 'bg-white/5 text-slate-300' }}">
                Produk
            </a>

            <a href="/admin/category"
               class="rounded-xl px-2 py-2 {{ request()->is('admin/category*') ? 'bg-cyan-400 text-slate-950 font-bold' : 'bg-white/5 text-slate-300' }}">
                Kategori
            </a>

            <a href="/admin/order"
               class="rounded-xl px-2 py-2 {{ request()->is('admin/order*') ? 'bg-cyan-400 text-slate-950 font-bold' : 'bg-white/5 text-slate-300' }}">
                Order
            </a>
        </div>
    </div>

    {{-- Main Content --}}
    <main class="w-full lg:ml-72">
        <div class="mx-auto max-w-7xl px-4 py-8 lg:px-8">
            @yield('konten')
        </div>
    </main>

</div>

{{-- Alerts --}}
@if(session('success'))
<script>
    Swal.fire({
        icon: 'success',
        title: 'Berhasil',
        text: '{{ session('success') }}',
        timer: 1800,
        showConfirmButton: false,
        background: '#171a33',
        color: '#fff'
    });
</script>
@endif

@if(session('error'))
<script>
    Swal.fire({
        icon: 'error',
        title: 'Gagal',
        text: '{{ session('error') }}',
        background: '#171a33',
        color: '#fff'
    });
</script>
@endif

@if($errors->any())
<script>
    Swal.fire({
        icon: 'error',
        title: 'Validasi Gagal',
        html: `{!! implode('<br>', $errors->all()) !!}`,
        background: '#171a33',
        color: '#fff'
    });
</script>
@endif

</body>
</html>