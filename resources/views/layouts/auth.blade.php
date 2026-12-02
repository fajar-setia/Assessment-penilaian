<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Masuk') — Lisan Arabi</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Amiri:ital,wght@0,400;0,700;1,400&family=Cairo:wght@300;400;500;600;700;800&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full bg-[#f8fafc] font-sans antialiased">
    <div class="grid min-h-screen lg:grid-cols-[1.05fr_1fr]">
        <aside class="relative hidden overflow-hidden bg-gradient-to-br from-[#022c22] via-[#064e3b] to-[#065f46] px-12 py-10 text-amber-50 lg:flex lg:flex-col lg:justify-between">
            <svg class="pointer-events-none absolute inset-0 h-full w-full text-amber-100/[0.08]" aria-hidden="true">
                <defs>
                    <pattern id="arabesque-auth" width="96" height="96" patternUnits="userSpaceOnUse">
                        <path d="M48 4 L59 37 L92 48 L59 59 L48 92 L37 59 L4 48 L37 37 Z" fill="none" stroke="currentColor" stroke-width="1.1" />
                        <circle cx="48" cy="48" r="12" fill="none" stroke="currentColor" stroke-width="1" />
                        <path d="M48 24 L56 40 L72 48 L56 56 L48 72 L40 56 L24 48 L40 40 Z" fill="none" stroke="currentColor" stroke-width="0.7" />
                    </pattern>
                </defs>
                <rect width="100%" height="100%" fill="url(#arabesque-auth)" />
            </svg>

            <div class="pointer-events-none absolute -right-24 -top-24 h-80 w-80 rounded-full bg-emerald-400/10 blur-2xl"></div>
            <div class="pointer-events-none absolute -bottom-32 -left-20 h-[26rem] w-[26rem] rounded-full bg-amber-300/10 blur-3xl"></div>

            <a href="{{ route('landing') }}" class="relative flex items-center gap-3">
                <img src="{{ asset('images/logo.svg') }}" alt="Lisan Arabi" class="h-12 w-12">
                <span>
                    <span class="block text-lg font-extrabold tracking-tight">Lisan Arabi</span>
                    <span class="block text-[10px] uppercase tracking-[0.24em] text-emerald-100/60">Asesmen Bahasa Arab</span>
                </span>
            </a>

            <div class="relative max-w-xl py-10">
                <p class="animate-fade-up font-arabic text-6xl leading-[1.55] text-amber-100" dir="rtl">أَهْلًا وَسَهْلًا</p>
                <h1 class="animate-fade-up mt-7 text-balance text-4xl font-extrabold leading-[1.15] tracking-tight" style="animation-delay: 90ms;">
                    Belajar bahasa Arab dengan rasa, bukan sekadar nilai.
                </h1>
                <p class="animate-fade-up mt-5 max-w-lg text-sm leading-relaxed text-emerald-100/70" style="animation-delay: 170ms;">
                    Ruang asesmen digital untuk Maharah Kalam dan Kitabah — merekam, menulis, dan tumbuh bersama koreksi guru.
                </p>

                <div class="animate-fade-up mt-8 rounded-2xl border border-amber-200/20 bg-white/[0.06] p-5 backdrop-blur-sm" style="animation-delay: 250ms;">
                    <p class="font-arabic text-2xl leading-[1.9] text-amber-100" dir="rtl">
                        مَنْ سَلَكَ طَرِيقًا يَطْلُبُ فِيهِ عِلْمًا سَهَّلَ اللَّهُ لَهُ طَرِيقًا إِلَى الْجَنَّةِ
                    </p>
                    <p class="mt-3 border-t border-amber-200/15 pt-3 text-xs leading-relaxed text-emerald-100/55">
                        “Siapa yang menempuh jalan untuk menuntut ilmu, Allah mudahkan baginya jalan menuju surga.” — HR. Muslim
                    </p>
                </div>
            </div>

            <div class="relative flex flex-wrap gap-x-6 gap-y-2 text-xs font-medium text-emerald-100/60">
                <span class="inline-flex items-center gap-2"><span class="h-1.5 w-1.5 rounded-full bg-amber-300"></span>Rekaman &amp; transkrip Arab</span>
                <span class="inline-flex items-center gap-2"><span class="h-1.5 w-1.5 rounded-full bg-amber-300"></span>Rubrik penilaian guru</span>
                <span class="inline-flex items-center gap-2"><span class="h-1.5 w-1.5 rounded-full bg-amber-300"></span>Laporan perkembangan</span>
            </div>
        </aside>

        <section class="relative flex items-center justify-center px-5 py-10 sm:px-10">
            <div class="absolute inset-0 -z-10 bg-[radial-gradient(circle_at_top_right,rgba(16,185,129,0.10),transparent_45%),radial-gradient(circle_at_bottom_left,rgba(217,119,6,0.08),transparent_40%)]"></div>

            <div class="w-full max-w-md">
                <a href="{{ route('landing') }}" class="mb-8 flex items-center gap-3 lg:hidden">
                    <img src="{{ asset('images/logo.svg') }}" alt="Lisan Arabi" class="h-11 w-11">
                    <span>
                        <span class="block text-base font-extrabold text-emerald-950">Lisan Arabi</span>
                        <span class="block text-[10px] uppercase tracking-[0.2em] text-emerald-800/50">Asesmen Bahasa Arab</span>
                    </span>
                </a>

                <div class="animate-fade-up rounded-3xl border border-white/70 bg-white/75 p-6 shadow-2xl shadow-emerald-950/[0.06] backdrop-blur-xl sm:p-8">
                    @yield('content')
                </div>

                <div class="mt-6 flex items-center justify-between px-1 text-xs text-emerald-900/45">
                    <span>&copy; {{ date('Y') }} Lisan Arabi</span>
                    <a href="{{ route('landing') }}" class="font-semibold transition hover:text-emerald-800">Kembali ke beranda</a>
                </div>
            </div>
        </section>
    </div>
</body>
</html>
