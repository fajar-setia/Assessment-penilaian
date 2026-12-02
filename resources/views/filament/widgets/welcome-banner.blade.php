<x-filament-widgets::widget>
    <section class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-emerald-900 via-emerald-800 to-emerald-700 px-6 py-7 text-amber-50 shadow-sm sm:px-8">
        <svg class="pointer-events-none absolute inset-0 h-full w-full text-amber-100/[0.07]" aria-hidden="true">
            <defs>
                <pattern id="arabesque-filament" width="72" height="72" patternUnits="userSpaceOnUse">
                    <path d="M36 4 L44 27 L67 36 L44 45 L36 68 L28 45 L5 36 L28 27 Z" fill="none" stroke="currentColor" stroke-width="1" />
                    <circle cx="36" cy="36" r="9" fill="none" stroke="currentColor" stroke-width="0.7" />
                </pattern>
            </defs>
            <rect width="100%" height="100%" fill="url(#arabesque-filament)" />
        </svg>

        <div class="relative flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
            <div class="max-w-2xl">
                <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-amber-200/80">Ahlan wa Sahlan</p>
                <h1 class="mt-2 text-balance text-2xl font-extrabold leading-tight tracking-tight text-white">
                    Selamat datang, {{ auth()->user()?->name ?? 'Ustadz' }}.
                </h1>
                <p class="mt-2 text-sm leading-relaxed text-emerald-100/75">
                    @if ($pendingCount > 0)
                        Ada <span class="font-bold text-amber-300">{{ $pendingCount }} pengumpulan</span> yang menunggu koreksi. Tinjau jawaban siswa dan berikan nilai.
                    @else
                        Semua pengumpulan sudah dinilai. Kelola bank soal atau pantau perkembangan siswa.
                    @endif
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <a href="{{ $createUrl }}"
                   class="inline-flex items-center gap-2 rounded-xl bg-amber-400 px-5 py-3 text-sm font-extrabold text-emerald-950 shadow-lg transition-all duration-300 hover:-translate-y-0.5 hover:bg-amber-300 hover:shadow-xl">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                    Buat Soal Baru
                </a>
                @if ($pendingCount > 0)
                    <a href="{{ $submissionsUrl }}"
                       class="inline-flex items-center gap-2 rounded-xl border border-white/20 bg-white/10 px-5 py-3 text-sm font-bold text-white backdrop-blur transition-all duration-300 hover:-translate-y-0.5 hover:bg-white/15">
                        Nilai Sekarang
                        <span aria-hidden="true">→</span>
                    </a>
                @endif
            </div>
        </div>
    </section>
</x-filament-widgets::widget>
