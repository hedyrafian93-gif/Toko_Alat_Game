<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Admin - GameStore</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }
    </style>
</head>

<body class="min-h-screen bg-[#070816] text-white">

    <div class="fixed inset-0 -z-10">
        <div class="absolute left-0 top-0 h-96 w-96 rounded-full bg-purple-600/20 blur-3xl"></div>
        <div class="absolute right-0 top-20 h-96 w-96 rounded-full bg-cyan-400/20 blur-3xl"></div>
        <div class="absolute bottom-0 left-1/3 h-96 w-96 rounded-full bg-pink-500/10 blur-3xl"></div>
    </div>

    <div class="flex min-h-screen items-center justify-center px-4">
        <div class="w-full max-w-md rounded-[2rem] border border-white/10 bg-white/5 p-8 shadow-2xl backdrop-blur-xl">

            <div class="mb-8 text-center">
                <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-3xl bg-gradient-to-br from-red-500 to-purple-500 text-3xl shadow-lg shadow-red-500/20">
                    🛡️
                </div>

                <h1 class="text-3xl font-extrabold">
                    Login Admin
                </h1>

                <p class="mt-2 text-sm text-slate-400">
                    Masuk ke dashboard pengelolaan toko.
                </p>
            </div>

            @if(session('error'))
                <div class="mb-5 rounded-2xl border border-red-500/30 bg-red-500/10 px-4 py-3 text-sm text-red-300">
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-5 rounded-2xl border border-red-500/30 bg-red-500/10 px-4 py-3 text-sm text-red-300">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('admin.login.store') }}" method="POST" class="space-y-5">
                @csrf

                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-300">
                        Email Admin
                    </label>

                    <input type="email"
                           name="email"
                           value="{{ old('email') }}"
                           required
                           autofocus
                           class="w-full rounded-2xl border border-white/10 bg-slate-950/70 px-4 py-3 text-white outline-none transition focus:border-cyan-400"
                           placeholder="admin@email.com">
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-300">
                        Password Admin
                    </label>

                    <input type="password"
                           name="password"
                           required
                           class="w-full rounded-2xl border border-white/10 bg-slate-950/70 px-4 py-3 text-white outline-none transition focus:border-cyan-400"
                           placeholder="••••••••">
                </div>

                <button class="w-full rounded-2xl bg-gradient-to-r from-red-500 to-purple-500 px-6 py-3 font-bold text-white shadow-lg shadow-red-500/20 transition hover:scale-[1.02]">
                    Login Admin
                </button>
            </form>

            <div class="mt-6 text-center text-sm text-slate-400">
                Login sebagai pelanggan?
                <a href="{{ route('login') }}" class="font-bold text-cyan-300 hover:text-cyan-200">
                    Login User
                </a>
            </div>

        </div>
    </div>

</body>
</html>