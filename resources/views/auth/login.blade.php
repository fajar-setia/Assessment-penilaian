@extends('layouts.auth')

@section('title', 'Masuk')

@section('content')
    <div class="flex items-center gap-2 text-[11px] font-bold uppercase tracking-[0.18em] text-emerald-700/60">
        <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
        Ahlan wa Sahlan
    </div>
    <h1 class="mt-3 text-2xl font-extrabold tracking-tight text-emerald-950">Masuk ke ruang belajar</h1>
    <p class="mt-2 text-sm leading-relaxed text-slate-500">Lanjutkan latihan kalam dan kitabahmu bersama guru.</p>

    @if ($errors->any())
        <div class="mt-6 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-700">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('login.store') }}" class="mt-7 space-y-5">
        @csrf

        <div>
            <label for="email" class="mb-1.5 block text-sm font-semibold text-emerald-950">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                   class="w-full rounded-xl border border-emerald-900/15 bg-white/80 px-4 py-3 text-sm text-emerald-950 shadow-sm outline-none transition duration-300 placeholder:text-slate-400 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/20"
                   placeholder="nama@sekolah.sch.id">
            @error('email')
                <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="mb-1.5 block text-sm font-semibold text-emerald-950">Kata Sandi</label>
            <input id="password" name="password" type="password" required autocomplete="current-password"
                   class="w-full rounded-xl border border-emerald-900/15 bg-white/80 px-4 py-3 text-sm text-emerald-950 shadow-sm outline-none transition duration-300 placeholder:text-slate-400 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/20"
                   placeholder="••••••••">
            @error('password')
                <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <label class="flex items-center gap-2 text-sm text-slate-600">
            <input type="checkbox" name="remember" value="1" class="h-4 w-4 rounded border-emerald-900/20 text-emerald-700 focus:ring-emerald-600">
            Ingat saya di perangkat ini
        </label>

        <button type="submit"
                class="group w-full rounded-xl bg-gradient-to-r from-emerald-800 to-emerald-700 px-4 py-3 text-sm font-bold text-white shadow-lg shadow-emerald-900/15 transition-all duration-300 hover:-translate-y-0.5 hover:shadow-xl hover:shadow-emerald-900/20 focus:outline-none focus:ring-2 focus:ring-emerald-700 focus:ring-offset-2">
            Masuk
            <span class="inline-block transition-transform duration-300 group-hover:translate-x-1">→</span>
        </button>
    </form>

    <p class="mt-7 text-center text-sm text-slate-500">
        Belum punya akun?
        <a href="{{ route('register') }}" class="font-bold text-emerald-800 transition hover:text-emerald-950">Daftar sebagai siswa</a>
    </p>
@endsection
