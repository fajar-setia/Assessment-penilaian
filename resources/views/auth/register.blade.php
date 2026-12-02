@extends('layouts.auth')

@section('title', 'Daftar Siswa')

@section('content')
    @php
        $classOptions = ['Kelas X-A', 'Kelas X-B', 'Kelas XI-A', 'Kelas XI-B', 'Kelas XII-A', 'Kelas XII-B', 'Semester 1', 'Semester 2'];
    @endphp

    <div class="flex items-center gap-2 text-[11px] font-bold uppercase tracking-[0.18em] text-emerald-700/60">
        <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
        Registrasi Siswa
    </div>
    <h1 class="mt-3 text-2xl font-extrabold tracking-tight text-emerald-950">Buat akun belajarmu</h1>
    <p class="mt-2 text-sm leading-relaxed text-slate-500">Akun ini khusus untuk siswa. Guru dan admin masuk melalui panel terpisah.</p>

    @if ($errors->any())
        <div class="mt-5 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-xs font-medium leading-relaxed text-red-700">
            <ul class="space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('register.store') }}" class="mt-6 space-y-4">
        @csrf

        <div>
            <label for="name" class="mb-1.5 block text-sm font-semibold text-emerald-950">Nama Lengkap</label>
            <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus autocomplete="name"
                   class="w-full rounded-xl border border-emerald-900/15 bg-white/80 px-4 py-2.5 text-sm text-emerald-950 shadow-sm outline-none transition duration-300 placeholder:text-slate-400 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/20"
                   placeholder="Muhammad Rizki">
            @error('name')<p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>@enderror
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="student_id_number" class="mb-1.5 block text-sm font-semibold text-emerald-950">NIS / NIM</label>
                <input id="student_id_number" name="student_id_number" type="text" value="{{ old('student_id_number') }}" required
                       class="w-full rounded-xl border border-emerald-900/15 bg-white/80 px-4 py-2.5 text-sm text-emerald-950 shadow-sm outline-none transition duration-300 placeholder:text-slate-400 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/20"
                       placeholder="2026001234">
                @error('student_id_number')<p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="class_name" class="mb-1.5 block text-sm font-semibold text-emerald-950">Kelas / Tingkat</label>
                <input id="class_name" name="class_name" type="text" list="class-options" value="{{ old('class_name') }}" required
                       class="w-full rounded-xl border border-emerald-900/15 bg-white/80 px-4 py-2.5 text-sm text-emerald-950 shadow-sm outline-none transition duration-300 placeholder:text-slate-400 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/20"
                       placeholder="Kelas X-A">
                <datalist id="class-options">
                    @foreach ($classOptions as $option)
                        <option value="{{ $option }}"></option>
                    @endforeach
                </datalist>
                @error('class_name')<p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>@enderror
            </div>
        </div>

        <div>
            <label for="email" class="mb-1.5 block text-sm font-semibold text-emerald-950">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="username"
                   class="w-full rounded-xl border border-emerald-900/15 bg-white/80 px-4 py-2.5 text-sm text-emerald-950 shadow-sm outline-none transition duration-300 placeholder:text-slate-400 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/20"
                   placeholder="nama@sekolah.sch.id">
            @error('email')<p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>@enderror
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="password" class="mb-1.5 block text-sm font-semibold text-emerald-950">Kata Sandi</label>
                <input id="password" name="password" type="password" required autocomplete="new-password"
                       class="w-full rounded-xl border border-emerald-900/15 bg-white/80 px-4 py-2.5 text-sm text-emerald-950 shadow-sm outline-none transition duration-300 placeholder:text-slate-400 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/20"
                       placeholder="Minimal 8 karakter">
                @error('password')<p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="password_confirmation" class="mb-1.5 block text-sm font-semibold text-emerald-950">Konfirmasi</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password"
                       class="w-full rounded-xl border border-emerald-900/15 bg-white/80 px-4 py-2.5 text-sm text-emerald-950 shadow-sm outline-none transition duration-300 placeholder:text-slate-400 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/20"
                       placeholder="Ulangi kata sandi">
            </div>
        </div>

        <button type="submit"
                class="group w-full rounded-xl bg-gradient-to-r from-emerald-800 to-emerald-700 px-4 py-3 text-sm font-bold text-white shadow-lg shadow-emerald-900/15 transition-all duration-300 hover:-translate-y-0.5 hover:shadow-xl hover:shadow-emerald-900/20 focus:outline-none focus:ring-2 focus:ring-emerald-700 focus:ring-offset-2">
            Daftar Sekarang
            <span class="inline-block transition-transform duration-300 group-hover:translate-x-1">→</span>
        </button>
    </form>

    <p class="mt-6 text-center text-sm text-slate-500">
        Sudah punya akun?
        <a href="{{ route('login') }}" class="font-bold text-emerald-800 transition hover:text-emerald-950">Masuk di sini</a>
    </p>
@endsection
