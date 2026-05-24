<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Toko Alat Game</title>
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
        <div class="absolute top-0 left-0 h-96 w-96 rounded-full bg-purple-600/20 blur-3xl"></div>
        <div class="absolute top-10 right-0 h-96 w-96 rounded-full bg-cyan-400/20 blur-3xl"></div>
        <div class="absolute bottom-0 left-1/3 h-96 w-96 rounded-full bg-pink-500/10 blur-3xl"></div>
    </div>

    {{-- Navbar --}}
    <nav class="sticky top-0 z-50 border-b border-white/10 bg-[#070816]/80 backdrop-blur-xl">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-4">

            <a href="/home" class="flex items-center gap-2 text-xl font-extrabold tracking-wide">
                <span class="flex h-10 w-10 items-center justify-center rounded-2xl bg-gradient-to-br from-purple-500 to-cyan-400 shadow-lg shadow-cyan-500/20">
                    🎮
                </span>
                <span>Game<span class="text-cyan-400">Store</span></span>
            </a>

            <div class="hidden items-center gap-6 md:flex">
                <a href="/home" class="text-sm font-medium text-slate-300 hover:text-white">Home</a>
                <a href="/product" class="text-sm font-medium text-slate-300 hover:text-white">Produk</a>
                <a href="/cart" class="text-sm font-medium text-slate-300 hover:text-white">Cart</a>
                <a href="/order-saya" class="text-sm font-medium text-slate-300 hover:text-white">Order</a>
                <a href="/profile" class="text-sm font-medium text-slate-300 hover:text-white">Profile</a>

                @auth
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button class="rounded-xl border border-cyan-400/40 px-4 py-2 text-sm font-semibold text-cyan-300 transition hover:bg-cyan-400 hover:text-slate-950">
                            Logout
                        </button>
                    </form>
                @endauth
            </div>

            {{-- Mobile menu simple --}}
            <div class="md:hidden">
                @auth
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button class="rounded-xl border border-cyan-400/40 px-3 py-2 text-xs font-semibold text-cyan-300">
                            Logout
                        </button>
                    </form>
                @endauth
            </div>
        </div>

        <div class="border-t border-white/10 px-4 py-3 md:hidden">
            <div class="mx-auto flex max-w-7xl justify-between text-xs text-slate-300">
                <a href="/home">Home</a>
                <a href="/product">Produk</a>
                <a href="/cart">Cart</a>
                <a href="/order-saya">Order</a>
                <a href="/profile">Profile</a>
            </div>
        </div>
    </nav>

    {{-- Content --}}
    <main class="mx-auto min-h-[70vh] max-w-7xl px-4 py-8">
        @yield('konten')
    </main>

    {{-- Footer --}}
    <footer class="border-t border-white/10 py-8">
        <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-3 px-4 text-sm text-slate-400 md:flex-row">
            <p>
                <span class="font-bold text-white">GameStore</span> — toko alat game modern.
            </p>
            <p>Keyboard • Mouse • Headset • Controller • Gaming Gear</p>
        </div>
    </footer>

    {{-- Alert --}}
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