<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lisan Arabi — Asesmen Maharah Kalam &amp; Kitabah</title>
    <meta name="description" content="Ruang asesmen digital bahasa Arab untuk melatih maharah kalam dan kitabah, dengan koreksi guru dan rubrik penilaian.">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Amiri:ital,wght@0,400;0,700;1,400&family=Cairo:wght@300;400;500;600;700;800&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#f8fafc] font-sans text-slate-900 antialiased">
    <header class="sticky top-0 z-40 border-b border-emerald-900/10 bg-[#f8fafc]/85 backdrop-blur">
        <div class="mx-auto flex w-full max-w-6xl items-center gap-4 px-4 py-3 sm:px-6">
            <a href="{{ route('landing') }}" class="flex items-center gap-3">
                <img src="{{ asset('images/logo.svg') }}" alt="Lisan Arabi" class="h-10 w-10">
                <span class="leading-tight">
                    <span class="block text-base font-extrabold tracking-tight text-emerald-950">Lisan Arabi</span>
                    <span class="block text-[10px] font-semibold uppercase tracking-[0.2em] text-emerald-800/55">Asesmen Bahasa Arab</span>
                </span>
            </a>

            <nav class="ml-auto flex items-center gap-2">
                <a href="{{ route('login') }}" class="rounded-full px-4 py-2 text-sm font-semibold text-emerald-900 transition hover:bg-emerald-900/5">Masuk</a>
                <a href="{{ route('register') }}" class="rounded-full bg-emerald-800 px-4 py-2 text-sm font-bold text-white shadow-sm shadow-emerald-900/20 transition-all duration-300 hover:-translate-y-0.5 hover:bg-emerald-900 hover:shadow-lg">Daftar</a>
            </nav>
        </div>
    </header>

    <main>
        <section class="relative overflow-hidden">
            <svg class="pointer-events-none absolute inset-0 h-full w-full text-emerald-900/[0.055]" aria-hidden="true">
                <defs>
                    <pattern id="arabesque-hero" width="88" height="88" patternUnits="userSpaceOnUse">
                        <path d="M44 6 L54 34 L82 44 L54 54 L44 82 L34 54 L6 44 L34 34 Z" fill="none" stroke="currentColor" stroke-width="1" />
                        <circle cx="44" cy="44" r="11" fill="none" stroke="currentColor" stroke-width=".8" />
                    </pattern>
                </defs>
                <rect width="100%" height="100%" fill="url(#arabesque-hero)" />
            </svg>
            <div class="pointer-events-none absolute -right-32 -top-40 h-[30rem] w-[30rem] rounded-full bg-emerald-200/30 blur-3xl"></div>
            <div class="pointer-events-none absolute -left-40 top-40 h-[26rem] w-[26rem] rounded-full bg-amber-200/25 blur-3xl"></div>

            <div class="relative mx-auto grid w-full max-w-6xl gap-12 px-4 pb-16 pt-14 sm:px-6 sm:pb-24 sm:pt-20 lg:grid-cols-[1.1fr_0.9fr] lg:items-center">
                <div>
                    <div class="animate-fade-up inline-flex items-center gap-2 rounded-full border border-emerald-900/10 bg-white/70 px-3.5 py-1.5 text-xs font-bold text-emerald-800 shadow-sm backdrop-blur">
                        <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                        Ahlan wa Sahlan fi Lisan Arabi
                    </div>

                    <h1 class="animate-fade-up mt-6 text-balance text-4xl font-extrabold leading-[1.08] tracking-tight text-emerald-950 sm:text-5xl lg:text-6xl" style="animation-delay: 80ms;">
                        Latih <span class="text-emerald-700">kalam</span> dan <span class="text-amber-600">kitabah</span>mu dengan bimbingan guru.
                    </h1>

                    <p class="animate-fade-up mt-5 max-w-xl text-base leading-relaxed text-slate-600" style="animation-delay: 150ms;">
                        Rekam suara, tulis jawaban Arab, lalu terima koreksi berbasis rubrik. Satu ruang untuk berlatih, dinilai, dan melihat perkembanganmu.
                    </p>

                    <div class="animate-fade-up mt-8 flex flex-wrap items-center gap-3" style="animation-delay: 220ms;">
                        <a href="{{ route('register') }}"
                           class="group inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-emerald-800 to-emerald-700 px-6 py-3.5 text-sm font-bold text-white shadow-lg shadow-emerald-900/20 transition-all duration-300 hover:-translate-y-1 hover:shadow-xl hover:shadow-emerald-900/25">
                            Daftar Sekarang
                            <span class="transition-transform duration-300 group-hover:translate-x-1">→</span>
                        </a>
                        <a href="{{ route('login') }}"
                           class="inline-flex items-center gap-2 rounded-xl border border-emerald-900/15 bg-white/80 px-6 py-3.5 text-sm font-bold text-emerald-900 shadow-sm backdrop-blur transition-all duration-300 hover:-translate-y-1 hover:border-emerald-700/30 hover:shadow-lg">
                            Mulai Latihan
                        </a>
                    </div>

                    <p class="animate-fade-up mt-7 text-xs font-medium text-slate-500" style="animation-delay: 290ms;">
                        Gratis untuk siswa · Didampingi guru · Tanpa instalasi aplikasi
                    </p>
                </div>

                <div class="animate-fade-up relative" style="animation-delay: 240ms;">
                    <div class="absolute -inset-4 -z-10 rounded-[2.5rem] bg-gradient-to-br from-emerald-200/40 via-transparent to-amber-200/40 blur-2xl"></div>

                    <div class="relative overflow-hidden rounded-[2rem] border border-white/80 bg-white/85 p-6 shadow-2xl shadow-emerald-950/10 backdrop-blur-xl sm:p-8">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-emerald-700/60">Kartu Latihan</p>
                                <p class="mt-1 text-lg font-extrabold text-emerald-950">Maharah Kalam</p>
                            </div>
                            <span class="grid h-12 w-12 place-items-center rounded-2xl bg-emerald-800 text-white shadow-inner">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 18.75a6 6 0 006-6v-1.5m-6 7.5a6 6 0 01-6-6v-1.5m6 7.5v3.75m-3.75 0h7.5M12 15.75a3 3 0 01-3-3V4.5a3 3 0 116 0v8.25a3 3 0 01-3 3z"/></svg>
                            </span>
                        </div>

                        <div class="mt-5 rounded-2xl bg-[#064e3b] px-5 py-5 text-amber-50">
                            <p class="font-arabic text-2xl leading-[2] " dir="rtl" lang="ar">قَدِّمْ نَفْسَكَ: اذْكُرِ اسْمَكَ وَمَدْرَسَتَكَ.</p>
                            <div class="mt-4 flex items-center gap-1.5" aria-hidden="true">
                                @for ($i = 0; $i < 9; $i++)
                                    <span class="animate-wave h-6 w-1.5 origin-center rounded-full bg-amber-300/80" @style(['animation-delay: '.($i * 90).'ms'])></span>
                                @endfor
                                <span class="ml-3 text-[11px] font-semibold text-emerald-100/70">Merekam...</span>
                            </div>
                        </div>

                        <div class="mt-5 space-y-2.5">
                            <div class="flex items-center justify-between rounded-xl border border-emerald-900/10 bg-white px-4 py-2.5 text-xs">
                                <span class="font-semibold text-emerald-950">Kata kunci terdeteksi</span>
                                <span class="rounded-full bg-emerald-50 px-2.5 py-1 font-bold text-emerald-700">3 / 4</span>
                            </div>
                            <div class="flex items-center justify-between rounded-xl border border-amber-200 bg-amber-50/70 px-4 py-2.5 text-xs">
                                <span class="font-semibold text-amber-900">Koreksi guru</span>
                                <span class="font-arabic text-base text-amber-800" dir="rtl">مُمْتَاز</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="border-y border-emerald-900/10 bg-white/60">
            <div class="mx-auto grid w-full max-w-6xl grid-cols-2 gap-px overflow-hidden px-4 sm:px-6 lg:grid-cols-4">
                @php
                    $stats = [
                        ['value' => $totalAssessments, 'label' => 'Soal aktif', 'arabic' => 'أَسْئِلَة'],
                        ['value' => $totalKalam, 'label' => 'Latihan Kalam', 'arabic' => 'كَلَام'],
                        ['value' => $totalKitabah, 'label' => 'Latihan Kitabah', 'arabic' => 'كِتَابَة'],
                        ['value' => $totalStudents, 'label' => 'Siswa terdaftar', 'arabic' => 'طُلَّاب'],
                    ];
                @endphp
                @foreach ($stats as $stat)
                    <div class="px-4 py-8 text-center sm:px-6">
                        <p class="font-arabic text-lg text-emerald-700/45" dir="rtl">{{ $stat['arabic'] }}</p>
                        <p class="mt-1 text-3xl font-extrabold tracking-tight text-emerald-950">{{ $stat['value'] }}</p>
                        <p class="mt-1 text-xs font-semibold uppercase tracking-[0.14em] text-slate-500">{{ $stat['label'] }}</p>
                    </div>
                @endforeach
            </div>
        </section>

        <section class="mx-auto w-full max-w-6xl px-4 py-16 sm:px-6 sm:py-24">
            <div class="mx-auto max-w-2xl text-center">
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-amber-600">Dua Maharah, Satu Ruang</p>
                <h2 class="mt-3 text-balance text-3xl font-extrabold tracking-tight text-emerald-950 sm:text-4xl">Berlatih sesuai keterampilan yang ingin diasah.</h2>
                <p class="mt-4 text-sm leading-relaxed text-slate-600">Setiap jawaban dinilai dengan rubrik yang jelas: kelancaran, tata bahasa, dan pengucapan atau ketepatan tulisan.</p>
            </div>

            <div class="mt-12 grid gap-6 md:grid-cols-2">
                <article class="group relative overflow-hidden rounded-3xl border border-emerald-900/10 bg-white p-7 shadow-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-xl">
                    <div class="absolute -right-10 -top-10 h-32 w-32 rounded-full bg-sky-50 transition-transform duration-500 group-hover:scale-125"></div>
                    <div class="relative">
                        <span class="inline-flex items-center gap-2 rounded-full bg-sky-50 px-3 py-1 text-[11px] font-bold uppercase tracking-wide text-sky-700">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 18.75a6 6 0 006-6v-1.5m-6 7.5a6 6 0 01-6-6v-1.5m6 7.5v3.75m-3.75 0h7.5M12 15.75a3 3 0 01-3-3V4.5a3 3 0 116 0v8.25a3 3 0 01-3 3z"/></svg>
                            Maharah Kalam
                        </span>
                        <h3 class="mt-4 text-xl font-extrabold text-emerald-950">Bicara dengan percaya diri</h3>
                        <p class="mt-2 text-sm leading-relaxed text-slate-600">Rekam jawaban langsung dari browser, lihat transkrip Arab otomatis, dan periksa kata kunci yang sudah muncul.</p>
                        <ul class="mt-5 space-y-2.5 text-sm text-slate-600">
                            <li class="flex items-start gap-2"><span class="mt-1 h-1.5 w-1.5 shrink-0 rounded-full bg-emerald-600"></span>Perekam suara dengan timer ujian</li>
                            <li class="flex items-start gap-2"><span class="mt-1 h-1.5 w-1.5 shrink-0 rounded-full bg-emerald-600"></span>Transkrip Arab dan hitung kata kunci</li>
                            <li class="flex items-start gap-2"><span class="mt-1 h-1.5 w-1.5 shrink-0 rounded-full bg-emerald-600"></span>Bantuan mufradat pada mode latihan</li>
                        </ul>
                    </div>
                </article>

                <article class="group relative overflow-hidden rounded-3xl border border-emerald-900/10 bg-white p-7 shadow-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-xl">
                    <div class="absolute -right-10 -top-10 h-32 w-32 rounded-full bg-amber-50 transition-transform duration-500 group-hover:scale-125"></div>
                    <div class="relative">
                        <span class="inline-flex items-center gap-2 rounded-full bg-amber-50 px-3 py-1 text-[11px] font-bold uppercase tracking-wide text-amber-700">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z"/></svg>
                            Maharah Kitabah
                        </span>
                        <h3 class="mt-4 text-xl font-extrabold text-emerald-950">Menulis dengan rapi dan tepat</h3>
                        <p class="mt-2 text-sm leading-relaxed text-slate-600">Tulis jawaban Arab dengan keyboard virtual lengkap harakat, lalu kirim untuk dikoreksi guru.</p>
                        <ul class="mt-5 space-y-2.5 text-sm text-slate-600">
                            <li class="flex items-start gap-2"><span class="mt-1 h-1.5 w-1.5 shrink-0 rounded-full bg-amber-500"></span>Keyboard Arab virtual dan harakat</li>
                            <li class="flex items-start gap-2"><span class="mt-1 h-1.5 w-1.5 shrink-0 rounded-full bg-amber-500"></span>Penghitung kata langsung</li>
                            <li class="flex items-start gap-2"><span class="mt-1 h-1.5 w-1.5 shrink-0 rounded-full bg-amber-500"></span>Rubrik ketepatan dan struktur</li>
                        </ul>
                    </div>
                </article>
            </div>
        </section>

        <section class="mx-auto w-full max-w-6xl px-4 pb-16 sm:px-6 sm:pb-24">
            <div class="relative overflow-hidden rounded-[2rem] bg-gradient-to-br from-[#022c22] via-[#064e3b] to-[#065f46] px-6 py-12 text-center shadow-xl sm:px-12 sm:py-16">
                <svg class="pointer-events-none absolute inset-0 h-full w-full text-amber-100/[0.07]" aria-hidden="true">
                    <defs>
                        <pattern id="arabesque-cta" width="72" height="72" patternUnits="userSpaceOnUse">
                            <path d="M36 4 L45 27 L68 36 L45 45 L36 68 L27 45 L4 36 L27 27 Z" fill="none" stroke="currentColor" stroke-width="1" />
                        </pattern>
                    </defs>
                    <rect width="100%" height="100%" fill="url(#arabesque-cta)" />
                </svg>
                <div class="relative mx-auto max-w-2xl">
                    <p class="font-arabic text-4xl leading-[1.7] text-amber-100" dir="rtl">اَلْعَرَبِيَّةُ لُغَةُ الْقُرْآنِ</p>
                    <h2 class="mt-4 text-balance text-3xl font-extrabold tracking-tight text-white sm:text-4xl">Mulai perjalanan belajarmu hari ini.</h2>
                    <p class="mt-3 text-sm leading-relaxed text-emerald-100/70">Buat akun siswa, kerjakan latihan pertamamu, dan lihat bagaimana gurumu menilai perkembanganmu.</p>
                    <div class="mt-8 flex flex-wrap justify-center gap-3">
                        <a href="{{ route('register') }}" class="rounded-xl bg-amber-400 px-6 py-3.5 text-sm font-extrabold text-emerald-950 shadow-lg transition-all duration-300 hover:-translate-y-1 hover:bg-amber-300 hover:shadow-xl">Daftar Sekarang</a>
                        <a href="{{ route('login') }}" class="rounded-xl border border-amber-100/25 bg-white/5 px-6 py-3.5 text-sm font-bold text-amber-50 backdrop-blur transition-all duration-300 hover:-translate-y-1 hover:bg-white/10">Sudah punya akun</a>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="border-t border-emerald-900/10 bg-white/60">
        <div class="mx-auto flex w-full max-w-6xl flex-col items-center justify-between gap-3 px-4 py-8 text-xs text-slate-500 sm:flex-row sm:px-6">
            <div class="flex items-center gap-2.5">
                <img src="{{ asset('images/logo.svg') }}" alt="" class="h-7 w-7">
                <span>&copy; {{ date('Y') }} Lisan Arabi · Sistem Asesmen Bahasa Arab</span>
            </div>
            <p class="font-arabic text-base text-emerald-900/60" dir="rtl">تَعَلَّمِ اللُّغَةَ العَرَبِيَّةَ بِالحُبِّ</p>
        </div>
    </footer>
</body>
</html>
