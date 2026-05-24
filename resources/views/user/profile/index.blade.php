@extends('layouts.master')

@section('konten')

<div class="mb-8">
    <h1 class="text-3xl font-extrabold text-white">Profile Saya</h1>
    <p class="mt-2 text-slate-400">Data ini akan dipakai otomatis saat checkout.</p>
</div>

<div class="grid gap-6 lg:grid-cols-3">

    <div class="rounded-3xl border border-white/10 bg-white/5 p-6 text-center shadow-2xl">
        <div class="mx-auto flex h-28 w-28 items-center justify-center rounded-full bg-gradient-to-br from-purple-500 to-cyan-400 text-4xl font-extrabold text-white shadow-lg shadow-cyan-500/20">
            {{ strtoupper(substr($user->name, 0, 1)) }}
        </div>

        <h2 class="mt-5 text-2xl font-bold text-white">
            {{ $user->name }}
        </h2>

        <p class="mt-1 text-sm text-slate-400">
            {{ $user->email }}
        </p>

        <div class="mt-5 rounded-2xl border border-white/10 bg-slate-950/40 p-4 text-left">
            <p class="text-sm text-slate-400">Nomor HP</p>
            <p class="font-semibold text-white">{{ $user->no_hp ?? '-' }}</p>

            <p class="mt-4 text-sm text-slate-400">Alamat</p>
            <p class="font-semibold text-white">{{ $user->alamat ?? '-' }}</p>
        </div>
    </div>

    <div class="lg:col-span-2">
        <form action="{{ route('profile.update.user') }}" method="POST"
              class="rounded-3xl border border-white/10 bg-white/5 p-6 shadow-2xl">
            @csrf

            <h2 class="text-xl font-bold text-white">Update Profile</h2>

            <div class="mt-6 grid gap-5">
                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-300">Nama</label>
                    <input type="text"
                           name="name"
                           value="{{ old('name', $user->name) }}"
                           required
                           class="w-full rounded-2xl border border-white/10 bg-slate-950/70 px-4 py-3 text-white outline-none focus:border-cyan-400">
                </div>

                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-300">Email</label>
                    <input type="email"
                           value="{{ $user->email }}"
                           disabled
                           class="w-full rounded-2xl border border-white/10 bg-slate-900/70 px-4 py-3 text-slate-400">
                </div>

                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-300">Nomor HP</label>
                    <input type="text"
                           name="no_hp"
                           value="{{ old('no_hp', $user->no_hp) }}"
                           class="w-full rounded-2xl border border-white/10 bg-slate-950/70 px-4 py-3 text-white outline-none focus:border-cyan-400">
                </div>

                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-300">Alamat</label>
                    <textarea name="alamat"
                              rows="4"
                              class="w-full rounded-2xl border border-white/10 bg-slate-950/70 px-4 py-3 text-white outline-none focus:border-cyan-400">{{ old('alamat', $user->alamat) }}</textarea>
                </div>
            </div>

            <button class="mt-6 rounded-2xl bg-gradient-to-r from-purple-500 to-cyan-400 px-7 py-3 font-bold text-white shadow-lg shadow-cyan-500/20 transition hover:scale-[1.02]">
                Simpan Perubahan
            </button>
        </form>
    </div>

</div>

@endsection