<x-guest-layout>
    <div class="min-h-screen bg-[#070816] text-white">
        <div class="fixed inset-0 -z-10">
            <div class="absolute left-0 top-0 h-96 w-96 rounded-full bg-purple-600/20 blur-3xl"></div>
            <div class="absolute right-0 top-20 h-96 w-96 rounded-full bg-cyan-400/20 blur-3xl"></div>
        </div>

        <div class="flex min-h-screen items-center justify-center px-4 py-10">
            <div class="w-full max-w-md rounded-[2rem] border border-white/10 bg-white/5 p-8 shadow-2xl backdrop-blur-xl">

                <div class="mb-8 text-center">
                    <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-3xl bg-gradient-to-br from-purple-500 to-cyan-400 text-3xl shadow-lg shadow-cyan-500/20">
                        🎮
                    </div>

                    <h1 class="text-3xl font-extrabold">
                        Daftar Akun
                    </h1>

                    <p class="mt-2 text-sm text-slate-400">
                        Buat akun untuk mulai belanja alat gaming.
                    </p>
                </div>

                <form method="POST" action="{{ route('register') }}" class="space-y-5">
                    @csrf

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-300">
                            Nama
                        </label>

                        <input type="text"
                               name="name"
                               value="{{ old('name') }}"
                               required
                               autofocus
                               class="w-full rounded-2xl border border-white/10 bg-slate-950/70 px-4 py-3 text-white outline-none transition focus:border-cyan-400"
                               placeholder="Nama kamu">

                        <x-input-error :messages="$errors->get('name')" class="mt-2 text-red-400" />
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-300">
                            Email
                        </label>

                        <input type="email"
                               name="email"
                               value="{{ old('email') }}"
                               required
                               class="w-full rounded-2xl border border-white/10 bg-slate-950/70 px-4 py-3 text-white outline-none transition focus:border-cyan-400"
                               placeholder="user@email.com">

                        <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-400" />
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-300">
                            Password
                        </label>

                        <input type="password"
                               name="password"
                               required
                               autocomplete="new-password"
                               class="w-full rounded-2xl border border-white/10 bg-slate-950/70 px-4 py-3 text-white outline-none transition focus:border-cyan-400"
                               placeholder="••••••••">

                        <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-400" />
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-300">
                            Konfirmasi Password
                        </label>

                        <input type="password"
                               name="password_confirmation"
                               required
                               autocomplete="new-password"
                               class="w-full rounded-2xl border border-white/10 bg-slate-950/70 px-4 py-3 text-white outline-none transition focus:border-cyan-400"
                               placeholder="••••••••">

                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-red-400" />
                    </div>

                    <button class="w-full rounded-2xl bg-gradient-to-r from-purple-500 to-cyan-400 px-6 py-3 font-bold text-white shadow-lg shadow-cyan-500/20 transition hover:scale-[1.02]">
                        Register
                    </button>
                </form>

                <div class="mt-6 text-center text-sm text-slate-400">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="font-bold text-cyan-300 hover:text-cyan-200">
                        Login sekarang
                    </a>
                </div>

            </div>
        </div>
    </div>
</x-guest-layout>