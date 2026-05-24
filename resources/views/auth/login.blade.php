<x-guest-layout>
    <div class="min-h-screen bg-[#070816] text-white">
        <div class="fixed inset-0 -z-10">
            <div class="absolute left-0 top-0 h-96 w-96 rounded-full bg-purple-600/20 blur-3xl"></div>
            <div class="absolute right-0 top-20 h-96 w-96 rounded-full bg-cyan-400/20 blur-3xl"></div>
        </div>

        <div class="flex min-h-screen items-center justify-center px-4">
            <div class="w-full max-w-md rounded-[2rem] border border-white/10 bg-white/5 p-8 shadow-2xl backdrop-blur-xl">
                <div class="mb-8 text-center">
                    <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-3xl bg-gradient-to-br from-purple-500 to-cyan-400 text-3xl shadow-lg shadow-cyan-500/20">
                        🎮
                    </div>

                    <h1 class="text-3xl font-extrabold">
                        Login User
                    </h1>

                    <p class="mt-2 text-sm text-slate-400">
                        Masuk untuk belanja alat gaming favoritmu.
                    </p>
                </div>

                <x-auth-session-status class="mb-4" :status="session('status')" />

                <form method="POST" action="{{ route('login') }}" class="space-y-5">
                    @csrf

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-300">
                            Email
                        </label>

                        <input id="email"
                               type="email"
                               name="email"
                               value="{{ old('email') }}"
                               required
                               autofocus
                               autocomplete="username"
                               class="w-full rounded-2xl border border-white/10 bg-slate-950/70 px-4 py-3 text-white outline-none transition focus:border-cyan-400"
                               placeholder="user@email.com">

                        <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-400" />
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-300">
                            Password
                        </label>

                        <input id="password"
                               type="password"
                               name="password"
                               required
                               autocomplete="current-password"
                               class="w-full rounded-2xl border border-white/10 bg-slate-950/70 px-4 py-3 text-white outline-none transition focus:border-cyan-400"
                               placeholder="••••••••">

                        <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-400" />
                    </div>

                    <div class="flex items-center justify-between">
                        <label for="remember_me" class="flex items-center gap-2 text-sm text-slate-400">
                            <input id="remember_me"
                                   type="checkbox"
                                   name="remember"
                                   class="rounded border-white/10 bg-slate-950 text-cyan-400 focus:ring-cyan-400">
                            Remember me
                        </label>

                        <a href="{{ route('admin.login') }}"
                           class="text-sm font-semibold text-cyan-300 hover:text-cyan-200">
                            Login Admin
                        </a>
                    </div>

                    <button class="w-full rounded-2xl bg-gradient-to-r from-purple-500 to-cyan-400 px-6 py-3 font-bold text-white shadow-lg shadow-cyan-500/20 transition hover:scale-[1.02]">
                        Login User
                    </button>
                </form>

                <div class="mt-6 text-center text-sm text-slate-400">
                    Belum punya akun?
                    <a href="{{ route('register') }}" class="font-bold text-cyan-300 hover:text-cyan-200">
                        Daftar sekarang
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>