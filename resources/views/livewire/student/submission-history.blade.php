<div class="space-y-7">
    <section class="relative overflow-hidden rounded-3xl border border-emerald-900/10 bg-white px-6 py-8 shadow-sm sm:px-10">
        <div class="absolute -right-16 -top-20 h-56 w-56 rounded-full bg-emerald-50"></div>
        <div class="relative flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.22em] text-emerald-700/70">Rapor Saya</p>
                <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-emerald-950">Riwayat &amp; Hasil Penilaian</h1>
                <p class="mt-2 max-w-xl text-sm leading-relaxed text-emerald-900/60">
                    Dengarkan ulang rekaman, baca catatan koreksi guru, dan pantau perkembangan nilai kalam serta kitabahmu.
                </p>
            </div>

            <div class="grid grid-cols-3 gap-3">
                <div class="rounded-2xl border border-emerald-900/10 bg-[#f7f5ef] px-4 py-3 text-center">
                    <div class="text-2xl font-extrabold text-emerald-950">{{ $submissions->count() }}</div>
                    <div class="mt-1 text-[10px] font-bold uppercase tracking-[0.12em] text-emerald-900/45">Total</div>
                </div>
                <div class="rounded-2xl border border-emerald-900/10 bg-[#f7f5ef] px-4 py-3 text-center">
                    <div class="text-2xl font-extrabold text-emerald-950">{{ $averageScore ?? '—' }}</div>
                    <div class="mt-1 text-[10px] font-bold uppercase tracking-[0.12em] text-emerald-900/45">Rata-rata</div>
                </div>
                <div class="rounded-2xl border border-amber-200 bg-amber-50 px-4 py-3 text-center">
                    <div class="text-2xl font-extrabold text-amber-700">{{ $pendingCount }}</div>
                    <div class="mt-1 text-[10px] font-bold uppercase tracking-[0.12em] text-amber-700/60">Menunggu</div>
                </div>
            </div>
        </div>
    </section>

    @if ($submissions->isEmpty())
        <section class="rounded-3xl border border-dashed border-emerald-900/20 bg-white/60 px-6 py-20 text-center">
            <p class="font-arabic text-4xl text-emerald-800/40" dir="rtl">لَا تَزَالُ البِدَايَةُ</p>
            <h2 class="mt-4 text-lg font-bold text-emerald-950">Belum ada riwayat pengerjaan</h2>
            <p class="mt-2 text-sm text-emerald-900/55">Mulai latihan pertamamu dan hasilnya akan muncul di sini.</p>
            <a href="{{ route('student.learn') }}" wire:navigate
               class="mt-6 inline-flex items-center gap-2 rounded-xl bg-emerald-800 px-5 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-emerald-900">
                Pilih Soal
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12l-7.5 7.5M21 12H3"/></svg>
            </a>
        </section>
    @else
        <div class="space-y-5">
            @foreach ($submissions as $submission)
                @php
                    $isGraded = $submission->status === \App\Enums\SubmissionStatus::Graded;
                    $isKalam = $submission->assessment?->skill_type?->value === 'kalam';
                @endphp

                <article class="overflow-hidden rounded-3xl border border-emerald-900/10 bg-white shadow-sm">
                    <div class="flex flex-wrap items-start justify-between gap-4 border-b border-emerald-900/10 px-6 py-5">
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="rounded-full px-2.5 py-1 text-[11px] font-bold uppercase tracking-wide {{ $isKalam ? 'bg-sky-50 text-sky-700' : 'bg-amber-50 text-amber-700' }}">
                                    {{ $submission->assessment?->skill_type?->label() }}
                                </span>
                                <span class="rounded-full px-2.5 py-1 text-[11px] font-bold uppercase tracking-wide {{ $isGraded ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                                    {{ $submission->status->label() }}
                                </span>
                                <span class="text-xs font-medium text-emerald-900/45">{{ $submission->created_at->format('d M Y · H:i') }}</span>
                            </div>
                            <h2 class="mt-2 truncate text-lg font-bold text-emerald-950">{{ $submission->assessment?->title }}</h2>
                        </div>

                        <div class="shrink-0 rounded-2xl px-5 py-3 text-center {{ $isGraded ? 'bg-emerald-800 text-white' : 'bg-emerald-900/5 text-emerald-900/55' }}">
                            <div class="text-2xl font-extrabold leading-none">{{ $isGraded ? $submission->total_score : '—' }}</div>
                            <div class="mt-1 text-[10px] font-bold uppercase tracking-[0.12em] opacity-60">Nilai</div>
                        </div>
                    </div>

                    <div class="grid gap-6 px-6 py-5 lg:grid-cols-[1.4fr_1fr]">
                        <div>
                            <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-emerald-900/40">Jawabanmu</p>
                            <div dir="rtl" lang="ar" class="mt-2 whitespace-pre-wrap rounded-2xl border border-emerald-900/10 bg-[#f7f5ef] px-5 py-4 font-arabic text-xl leading-[2] text-emerald-950">
                                {{ $submission->transcript_ar ?: 'Tidak ada transkrip.' }}
                            </div>

                            @if ($isKalam && $submission->audio_path)
                                <div class="mt-4">
                                    <p class="mb-2 text-[11px] font-bold uppercase tracking-[0.16em] text-emerald-900/40">Rekaman Suara</p>
                                    <audio controls preload="metadata" src="{{ $submission->audioUrl() }}" class="w-full"></audio>
                                </div>
                            @endif
                        </div>

                        <div>
                            @if ($isGraded)
                                <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-emerald-900/40">Rincian Rubrik</p>
                                <div class="mt-2 grid grid-cols-3 gap-2">
                                    <div class="rounded-xl border border-emerald-900/10 bg-[#f7f5ef] px-3 py-2 text-center">
                                        <div class="text-lg font-extrabold text-emerald-950">{{ $submission->score_fluency }}</div>
                                        <div class="mt-0.5 text-[9px] font-bold uppercase tracking-wide text-emerald-900/45">Kelancaran</div>
                                    </div>
                                    <div class="rounded-xl border border-emerald-900/10 bg-[#f7f5ef] px-3 py-2 text-center">
                                        <div class="text-lg font-extrabold text-emerald-950">{{ $submission->score_grammar }}</div>
                                        <div class="mt-0.5 text-[9px] font-bold uppercase tracking-wide text-emerald-900/45">Qawaid</div>
                                    </div>
                                    <div class="rounded-xl border border-emerald-900/10 bg-[#f7f5ef] px-3 py-2 text-center">
                                        <div class="text-lg font-extrabold text-emerald-950">{{ $submission->score_pronunciation }}</div>
                                        <div class="mt-0.5 text-[9px] font-bold uppercase tracking-wide text-emerald-900/45">Makhraj</div>
                                    </div>
                                </div>

                                @if ($submission->teacher_feedback)
                                    <p class="mt-4 text-[11px] font-bold uppercase tracking-[0.16em] text-emerald-900/40">Catatan Guru</p>
                                    <div dir="rtl" lang="ar" class="mt-2 whitespace-pre-wrap rounded-2xl border border-amber-200 bg-amber-50/70 px-4 py-3 font-arabic text-lg leading-loose text-amber-900">
                                        {{ $submission->teacher_feedback }}
                                    </div>
                                @endif
                            @else
                                <div class="rounded-2xl border border-dashed border-amber-300 bg-amber-50/60 px-5 py-6 text-center">
                                    <p class="font-arabic text-2xl text-amber-800/50" dir="rtl">قَيْدَ التَّصْحِيحِ</p>
                                    <p class="mt-2 text-sm font-semibold text-amber-800">Menunggu penilaian guru</p>
                                    <p class="mt-1 text-xs text-amber-800/60">Nilai dan catatan koreksi akan tampil di sini.</p>
                                </div>
                            @endif

                            <p class="mt-4 text-[11px] font-medium text-emerald-900/40">
                                Durasi pengerjaan: {{ gmdate('i:s', (int) $submission->duration_used) }}
                                · Kata kunci: {{ $submission->keywordPercentage() }}%
                            </p>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</div>
