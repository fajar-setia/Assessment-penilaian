<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Lisan Arabi') — Asesmen Bahasa Arab</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Amiri:ital,wght@0,400;0,700;1,400&family=Cairo:wght@300;400;500;600;700;800&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="min-h-full bg-[#f8fafc] font-sans antialiased">
    <div class="flex min-h-screen flex-col">
        <header class="sticky top-0 z-40 border-b border-emerald-900/10 bg-[#f8fafc]/90 backdrop-blur">
            <div class="mx-auto flex w-full max-w-6xl flex-wrap items-center gap-4 px-4 py-3 sm:px-6">
                <a href="{{ route('student.dashboard') }}" class="flex items-center gap-3" wire:navigate>
                    <img src="{{ asset('images/logo.svg') }}" alt="Lisan Arabi" class="h-10 w-10">
                    <span class="leading-tight">
                        <span class="block text-base font-extrabold tracking-tight text-emerald-950">Lisan Arabi</span>
                        <span class="block text-[10px] font-semibold uppercase tracking-[0.18em] text-emerald-800/55">Asesmen Kalam &amp; Kitabah</span>
                    </span>
                </a>

                <nav class="order-3 flex w-full items-center gap-1 rounded-full border border-emerald-900/10 bg-white/80 p-1 text-sm font-semibold text-emerald-950 shadow-sm sm:order-2 sm:ml-4 sm:w-auto">
                    <a href="{{ route('student.dashboard') }}"
                       wire:navigate
                       class="rounded-full px-4 py-1.5 transition-all duration-300 {{ request()->routeIs('student.dashboard') ? 'bg-emerald-800 text-white shadow-sm' : 'hover:bg-emerald-800/10' }}">
                        Dasbor
                    </a>
                    <a href="{{ route('student.learn') }}"
                       wire:navigate
                       class="rounded-full px-4 py-1.5 transition-all duration-300 {{ request()->routeIs('student.learn', 'student.kalam', 'student.kitabah') ? 'bg-emerald-800 text-white shadow-sm' : 'hover:bg-emerald-800/10' }}">
                        Latihan
                    </a>
                    <a href="{{ route('student.history') }}"
                       wire:navigate
                       class="rounded-full px-4 py-1.5 transition-all duration-300 {{ request()->routeIs('student.history') ? 'bg-emerald-800 text-white shadow-sm' : 'hover:bg-emerald-800/10' }}">
                        Riwayat
                    </a>
                </nav>

                <div class="ml-auto flex items-center gap-3">
                    <div class="hidden text-right sm:block">
                        <div class="text-sm font-semibold text-emerald-950">{{ auth()->user()->name }}</div>
                        <div class="text-xs text-emerald-900/50">
                            {{ auth()->user()->class_name ?: 'Peserta' }}
                            @if (auth()->user()->student_id_number)
                                · {{ auth()->user()->student_id_number }}
                            @endif
                        </div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="rounded-full border border-emerald-900/15 bg-white px-3.5 py-2 text-xs font-semibold text-emerald-900 transition duration-300 hover:border-red-200 hover:bg-red-50 hover:text-red-700">
                            Keluar
                        </button>
                    </form>
                </div>
            </div>
        </header>

        <main class="mx-auto w-full max-w-6xl flex-1 px-4 py-8 sm:px-6 sm:py-10">
            @if (session('status'))
                <div class="mb-6 flex items-start gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-900">
                    <span class="mt-0.5 grid h-5 w-5 shrink-0 place-items-center rounded-full bg-emerald-600 text-xs text-white">✓</span>
                    <span>{{ session('status') }}</span>
                </div>
            @endif

            {{ $slot }}
        </main>

        <footer class="border-t border-emerald-900/10 py-6">
            <div class="mx-auto flex w-full max-w-6xl flex-col items-center justify-between gap-2 px-4 text-xs text-emerald-900/50 sm:flex-row sm:px-6">
                <p class="font-arabic text-base text-emerald-900/70" dir="rtl">تَعَلَّمِ اللُّغَةَ العَرَبِيَّةَ بِالحُبِّ</p>
                <p>&copy; {{ date('Y') }} Lisan Arabi · Sistem Asesmen Bahasa Arab</p>
            </div>
        </footer>
    </div>

    @livewireScripts
</body>
</html>
