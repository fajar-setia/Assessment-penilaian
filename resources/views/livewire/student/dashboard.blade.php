<div class="space-y-8">
    {{-- Hero --}}
    <section class="animate-fade-up relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#022c22] via-[#064e3b] to-[#065f46] px-6 py-8 text-amber-50 shadow-xl sm:px-10 sm:py-10">
        <svg class="pointer-events-none absolute inset-0 h-full w-full text-amber-100/[0.07]" aria-hidden="true">
            <defs>
                <pattern id="arabesque-dash" width="84" height="84" patternUnits="userSpaceOnUse">
                    <path d="M42 5 L52 32 L79 42 L52 52 L42 79 L32 52 L5 42 L32 32 Z" fill="none" stroke="currentColor" stroke-width="1" />
                    <circle cx="42" cy="42" r="10" fill="none" stroke="currentColor" stroke-width="0.7" />
                </pattern>
            </defs>
            <rect width="100%" height="100%" fill="url(#arabesque-dash)" />
        </svg>
        <div class="pointer-events-none absolute -right-16 -top-24 h-64 w-64 rounded-full bg-amber-300/10 blur-2xl"></div>

        <div class="relative flex flex-col gap-8 lg:flex-row lg:items-end lg:justify-between">
            <div class="max-w-2xl">
                <p class="font-arabic text-3xl leading-[1.8] text-amber-100 sm:text-4xl" dir="rtl" lang="ar">{{ $greeting }}</p>
                <h1 class="mt-3 text-balance text-2xl font-extrabold leading-tight tracking-tight text-white sm:text-3xl">
                    Selamat datang kembali, {{ $user->name }}.
                </h1>
                <p class="mt-3 max-w-xl text-sm leading-relaxed text-emerald-100/70">
                    @if ($pendingCount > 0)
                        Ada {{ $pendingCount }} jawabanmu yang sedang menunggu koreksi guru. Teruskan latihan sambil menunggu.
                    @elseif ($totalAttempts === 0)
                        Belum ada latihan yang dikerjakan. Mulai dari soal mode latihan agar lebih percaya diri.
                    @else
                        Semua jawabanmu sudah dinilai. Pertahankan ritme belajarmu hari ini.
                    @endif
                </p>

                <div class="mt-6 flex flex-wrap items-center gap-3">
                    <span class="inline-flex items-center gap-2 rounded-full border border-amber-200/30 bg-white/10 px-4 py-2 text-xs font-bold backdrop-blur">
                        <span class="h-1.5 w-1.5 rounded-full bg-amber-300"></span>
                        Level {{ $level->label() }}
                    </span>
                    <span class="rounded-full border border-white/15 bg-white/5 px-4 py-2 font-arabic text-base text-amber-100" dir="rtl">{{ $level->arabicLabel() }}</span>
                    <a href="{{ route('student.learn') }}" wire:navigate
                       class="group inline-flex items-center gap-2 rounded-full bg-amber-400 px-5 py-2.5 text-xs font-extrabold text-emerald-950 shadow-lg transition-all duration-300 hover:-translate-y-0.5 hover:bg-amber-300 hover:shadow-xl">
                        Mulai Latihan
                        <span class="transition-transform duration-300 group-hover:translate-x-1">→</span>
                    </a>
                </div>
            </div>

            <div class="grid shrink-0 grid-cols-2 gap-3" x-data>
                <div class="rounded-2xl border border-white/10 bg-white/[0.07] px-4 py-3 backdrop-blur">
                    <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-emerald-100/50">Selesai</p>
                    <p class="mt-1 text-2xl font-extrabold text-white">{{ $completedAssessments }}</p>
                    <p class="text-[11px] text-emerald-100/55">soal dinilai</p>
                </div>
                <div class="rounded-2xl border border-white/10 bg-white/[0.07] px-4 py-3 backdrop-blur">
                    <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-emerald-100/50">Rata-rata</p>
                    <p class="mt-1 text-2xl font-extrabold text-amber-300">{{ $averageScore }}<span class="text-sm text-emerald-100/50">/100</span></p>
                    <p class="text-[11px] text-emerald-100/55">nilai keseluruhan</p>
                </div>
                <div class="rounded-2xl border border-white/10 bg-white/[0.07] px-4 py-3 backdrop-blur">
                    <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-emerald-100/50">Terbaik</p>
                    <p class="mt-1 text-2xl font-extrabold text-white">{{ $bestScore }}</p>
                    <p class="text-[11px] text-emerald-100/55">nilai tertinggi</p>
                </div>
                <div class="rounded-2xl border border-white/10 bg-white/[0.07] px-4 py-3 backdrop-blur">
                    <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-emerald-100/50">Menunggu</p>
                    <p class="mt-1 text-2xl font-extrabold {{ $pendingCount > 0 ? 'text-amber-300' : 'text-white' }}">{{ $pendingCount }}</p>
                    <p class="text-[11px] text-emerald-100/55">belum dinilai</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Mufradat harian --}}
    <section>
        <div class="mb-4 flex flex-wrap items-end justify-between gap-3">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-amber-600">Al-Mufradat Al-Yaumiyah</p>
                <h2 class="mt-1 text-xl font-extrabold tracking-tight text-emerald-950">Kosakata Hari Ini</h2>
            </div>
            <p class="text-xs text-slate-500">Ketuk ikon suara untuk mendengar pelafalan.</p>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            @foreach ($vocabulary as $index => $item)
                <article class="group relative flex flex-col overflow-hidden rounded-2xl border border-emerald-900/10 bg-white p-5 shadow-sm transition-all duration-300 hover:-translate-y-1 hover:border-emerald-700/25 hover:shadow-xl"
                         @style([
                             'animation: fade-up 0.6s cubic-bezier(0.22, 1, 0.36, 1) both',
                             'animation-delay: '.($index * 80).'ms',
                         ])>
                    <div class="absolute -right-8 -top-8 h-20 w-20 rounded-full bg-emerald-50 transition-transform duration-500 group-hover:scale-125"></div>

                    <div class="relative flex items-start justify-between gap-2">
                        <p class="font-arabic text-3xl leading-[1.7] text-emerald-900" dir="rtl" lang="ar">{{ $item['word'] }}</p>
                        <button type="button"
                                onclick='speakArabic(@json($item['word']))'
                                title="Dengarkan pelafalan"
                                aria-label="Dengarkan pelafalan {{ $item['transliteration'] }}"
                                class="grid h-9 w-9 shrink-0 place-items-center rounded-full border border-emerald-900/10 bg-white text-emerald-800 shadow-sm transition-all duration-300 hover:scale-105 hover:border-emerald-600 hover:bg-emerald-50 focus:outline-none focus:ring-2 focus:ring-emerald-600/30">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.114 5.636a9 9 0 010 12.728M16.463 8.288a5.25 5.25 0 010 7.424M6.75 8.25l4.72-4.72a.75.75 0 011.28.53v15.88a.75.75 0 01-1.28.53l-4.72-4.72H4.51c-.88 0-1.704-.507-1.938-1.354A9.01 9.01 0 012.25 12c0-.83.112-1.633.322-2.396C2.806 8.756 3.63 8.25 4.51 8.25H6.75z"/></svg>
                        </button>
                    </div>

                    <p class="mt-1 text-sm font-semibold italic text-slate-500">{{ $item['transliteration'] }}</p>
                    <p class="mt-2 text-sm font-semibold text-emerald-950">{{ $item['meaning'] }}</p>

                    <div class="mt-3 rounded-xl bg-[#f8fafc] px-3 py-2.5">
                        <p class="font-arabic text-lg leading-[1.9] text-emerald-900/80" dir="rtl" lang="ar">{{ $item['example_ar'] }}</p>
                        <p class="mt-1 border-t border-emerald-900/5 pt-1 text-[11px] leading-relaxed text-slate-500">{{ $item['example_id'] }}</p>
                    </div>

                    <p class="mt-auto pt-3 text-[10px] font-bold uppercase tracking-[0.14em] text-emerald-800/40">Akar kata · {{ $item['root'] }}</p>
                </article>
            @endforeach
        </div>
    </section>

    <div class="grid gap-6 lg:grid-cols-[1.15fr_0.85fr]">
        {{-- Rekomendasi --}}
        <section class="rounded-3xl border border-emerald-900/10 bg-white p-6 shadow-sm">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <h2 class="text-base font-bold text-emerald-950">Lanjutkan Latihan</h2>
                    <p class="mt-1 text-xs text-slate-500">Soal yang belum kamu kerjakan.</p>
                </div>
                <a href="{{ route('student.learn') }}" wire:navigate class="text-xs font-bold text-emerald-800 transition hover:text-emerald-950">Semua soal →</a>
            </div>

            <div class="mt-5 space-y-3">
                @forelse ($recommended as $assessment)
                    <a href="{{ $assessment->skill_type->value === 'kalam' ? route('student.kalam', $assessment) : route('student.kitabah', $assessment) }}"
                       wire:navigate
                       class="group flex items-center gap-4 rounded-2xl border border-emerald-900/10 bg-white px-4 py-3.5 transition-all duration-300 hover:-translate-y-0.5 hover:border-emerald-700/25 hover:bg-emerald-50/40 hover:shadow-md">
                        <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl {{ $assessment->skill_type->value === 'kalam' ? 'bg-sky-50 text-sky-700' : 'bg-amber-50 text-amber-700' }}">
                            @if ($assessment->skill_type->value === 'kalam')
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 18.75a6 6 0 006-6v-1.5m-6 7.5a6 6 0 01-6-6v-1.5m6 7.5v3.75m-3.75 0h7.5M12 15.75a3 3 0 01-3-3V4.5a3 3 0 116 0v8.25a3 3 0 01-3 3z"/></svg>
                            @else
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z"/></svg>
                            @endif
                        </span>
                        <span class="min-w-0 flex-1">
                            <span class="block truncate text-sm font-bold text-emerald-950">{{ $assessment->title }}</span>
                            <span class="mt-0.5 block text-[11px] font-medium text-slate-500">
                                {{ $assessment->skill_type->label() }} · {{ $assessment->level->label() }} · {{ $assessment->mode->label() }}
                            </span>
                        </span>
                        <span class="shrink-0 text-emerald-700/40 transition-transform duration-300 group-hover:translate-x-1 group-hover:text-emerald-800">→</span>
                    </a>
                @empty
                    <div class="rounded-2xl border border-dashed border-emerald-900/15 px-5 py-10 text-center">
                        <p class="font-arabic text-3xl text-emerald-800/30" dir="rtl">لَا يُوجَدُ سُؤَالٌ</p>
                        <p class="mt-2 text-sm text-slate-500">Belum ada soal aktif saat ini.</p>
                    </div>
                @endforelse
            </div>
        </section>

        {{-- Hasil terakhir --}}
        <section class="rounded-3xl border border-emerald-900/10 bg-white p-6 shadow-sm">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <h2 class="text-base font-bold text-emerald-950">Hasil Terakhir</h2>
                    <p class="mt-1 text-xs text-slate-500">Penilaian guru terbaru.</p>
                </div>
                <a href="{{ route('student.history') }}" wire:navigate class="text-xs font-bold text-emerald-800 transition hover:text-emerald-950">Riwayat →</a>
            </div>

            <div class="mt-5 space-y-3">
                @forelse ($recentResults as $submission)
                    <div class="rounded-2xl border border-emerald-900/10 px-4 py-3">
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <p class="truncate text-sm font-bold text-emerald-950">{{ $submission->assessment?->title ?? 'Soal dihapus' }}</p>
                                <p class="mt-0.5 text-[11px] text-slate-500">{{ $submission->assessment?->skill_type?->label() }} · {{ $submission->updated_at->diffForHumans() }}</p>
                            </div>
                            <span class="shrink-0 rounded-lg px-2.5 py-1 text-sm font-extrabold {{ $submission->total_score >= 70 ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                                {{ $submission->total_score }}
                            </span>
                        </div>
                        @if ($submission->teacher_feedback)
                            <p class="mt-2 line-clamp-2 rounded-lg bg-[#f8fafc] px-3 py-2 text-[11px] leading-relaxed text-slate-600">{{ $submission->teacher_feedback }}</p>
                        @endif
                    </div>
                @empty
                    <div class="rounded-2xl border border-dashed border-emerald-900/15 px-5 py-10 text-center">
                        <p class="font-arabic text-3xl text-emerald-800/30" dir="rtl">لَمْ تُقَيَّمْ بَعْد</p>
                        <p class="mt-2 text-sm text-slate-500">Belum ada jawaban yang dinilai.</p>
                    </div>
                @endforelse
            </div>
        </section>
    </div>
</div>
