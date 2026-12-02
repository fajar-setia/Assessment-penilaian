<div class="space-y-8">
    <section class="relative overflow-hidden rounded-3xl border border-emerald-900/10 bg-white px-6 py-8 shadow-sm sm:px-10 sm:py-10">
        <div class="absolute -right-16 -top-20 h-64 w-64 rounded-full bg-emerald-50"></div>
        <div class="absolute -bottom-24 right-24 h-48 w-48 rounded-full bg-amber-50"></div>

        <div class="relative flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
            <div class="max-w-2xl">
                <p class="text-xs font-bold uppercase tracking-[0.22em] text-emerald-700/70">Ahlan wa Sahlan</p>
                <h1 class="mt-2 text-balance text-3xl font-extrabold tracking-tight text-emerald-950 sm:text-4xl">
                    Pilih maharah, tentukan mode, lalu mulai berlatih.
                </h1>
                <p class="mt-3 max-w-xl text-sm leading-relaxed text-emerald-900/60">
                    Kerjakan latihan bebas tanpa batas waktu, atau uji kemampuanmu dalam mode ujian dengan timer berjalan.
                    Semua jawaban akan dikoreksi guru dengan rubrik penilaian.
                </p>
            </div>

            <div class="relative shrink-0 rounded-2xl border border-emerald-900/10 bg-[#f7f5ef] px-5 py-4">
                <p class="font-arabic text-2xl leading-relaxed text-emerald-800" dir="rtl">العِلْمُ نُورٌ وَالجَهْلُ ظَلَامٌ</p>
                <p class="mt-1 text-[11px] uppercase tracking-[0.16em] text-emerald-900/45">Ilmu adalah cahaya, kebodohan adalah kegelapan</p>
            </div>
        </div>
    </section>

    <section class="rounded-3xl border border-emerald-900/10 bg-white p-5 shadow-sm sm:p-6">
        <div class="grid gap-5 lg:grid-cols-[1fr_auto] lg:items-end">
            <div>
                <p class="mb-2 text-xs font-bold uppercase tracking-[0.16em] text-emerald-900/45">Jenis Maharah</p>
                <div class="flex flex-wrap gap-2">
                    <button type="button" wire:click="setSkill('')"
                            class="rounded-full border px-4 py-2 text-sm font-semibold transition {{ $skill === '' ? 'border-emerald-800 bg-emerald-800 text-white' : 'border-emerald-900/15 bg-white text-emerald-900 hover:border-emerald-700/40' }}">
                        Semua
                    </button>
                    <button type="button" wire:click="setSkill('kalam')"
                            class="rounded-full border px-4 py-2 text-sm font-semibold transition {{ $skill === 'kalam' ? 'border-emerald-800 bg-emerald-800 text-white' : 'border-emerald-900/15 bg-white text-emerald-900 hover:border-emerald-700/40' }}">
                        Maharah Kalam
                    </button>
                    <button type="button" wire:click="setSkill('kitabah')"
                            class="rounded-full border px-4 py-2 text-sm font-semibold transition {{ $skill === 'kitabah' ? 'border-emerald-800 bg-emerald-800 text-white' : 'border-emerald-900/15 bg-white text-emerald-900 hover:border-emerald-700/40' }}">
                        Maharah Kitabah
                    </button>
                </div>
            </div>

            <div class="lg:text-right">
                <p class="mb-2 text-xs font-bold uppercase tracking-[0.16em] text-emerald-900/45">Mode</p>
                <div class="flex flex-wrap gap-2 lg:justify-end">
                    <button type="button" wire:click="setMode('')"
                            class="rounded-full border px-4 py-2 text-sm font-semibold transition {{ $mode === '' ? 'border-amber-500 bg-amber-500 text-white' : 'border-emerald-900/15 bg-white text-emerald-900 hover:border-amber-500/50' }}">
                        Semua Mode
                    </button>
                    <button type="button" wire:click="setMode('practice')"
                            class="rounded-full border px-4 py-2 text-sm font-semibold transition {{ $mode === 'practice' ? 'border-amber-500 bg-amber-500 text-white' : 'border-emerald-900/15 bg-white text-emerald-900 hover:border-amber-500/50' }}">
                        Latihan
                    </button>
                    <button type="button" wire:click="setMode('exam')"
                            class="rounded-full border px-4 py-2 text-sm font-semibold transition {{ $mode === 'exam' ? 'border-amber-500 bg-amber-500 text-white' : 'border-emerald-900/15 bg-white text-emerald-900 hover:border-amber-500/50' }}">
                        Ujian
                    </button>
                </div>
            </div>
        </div>
    </section>

    <section>
        <div class="mb-4 flex items-center justify-between gap-4">
            <h2 class="text-lg font-bold text-emerald-950">Daftar Soal</h2>
            <span class="rounded-full bg-emerald-900/5 px-3 py-1 text-xs font-semibold text-emerald-900/60">
                {{ $assessments->count() }} soal tersedia
            </span>
        </div>

        @if ($assessments->isEmpty())
            <div class="rounded-3xl border border-dashed border-emerald-900/20 bg-white/60 px-6 py-16 text-center">
                <p class="font-arabic text-4xl text-emerald-800/40" dir="rtl">لَا يُوجَدُ سُؤَالٌ</p>
                <p class="mt-3 text-sm font-semibold text-emerald-900/70">Belum ada soal pada filter ini.</p>
                <p class="mt-1 text-xs text-emerald-900/50">Coba pilih jenis maharah atau mode lain.</p>
            </div>
        @else
            <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
                @foreach ($assessments as $assessment)
                    @php
                        $isKalam = $assessment->skill_type->value === 'kalam';
                        $isExam = $assessment->mode->value === 'exam';
                    @endphp

                    <article class="group flex flex-col overflow-hidden rounded-3xl border border-emerald-900/10 bg-white shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                        <div class="flex items-center justify-between gap-3 border-b border-emerald-900/10 px-5 py-3">
                            <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-[11px] font-bold uppercase tracking-wide {{ $isKalam ? 'bg-sky-50 text-sky-700' : 'bg-amber-50 text-amber-700' }}">
                                <span class="h-1.5 w-1.5 rounded-full {{ $isKalam ? 'bg-sky-500' : 'bg-amber-500' }}"></span>
                                {{ $assessment->skill_type->label() }}
                            </span>
                            <span class="rounded-full px-2.5 py-1 text-[11px] font-bold uppercase tracking-wide {{ $isExam ? 'bg-red-50 text-red-600' : 'bg-emerald-50 text-emerald-700' }}">
                                {{ $assessment->mode->label() }}
                            </span>
                        </div>

                        <div class="flex flex-1 flex-col px-5 py-5">
                            <div class="flex items-center gap-2 text-[11px] font-semibold uppercase tracking-wide text-emerald-900/45">
                                <span>{{ $assessment->level->arabicLabel() }}</span>
                                <span>·</span>
                                <span>{{ $assessment->level->label() }}</span>
                            </div>

                            <h3 class="mt-2 text-balance text-lg font-bold leading-snug text-emerald-950">{{ $assessment->title }}</h3>

                            <p class="mt-3 line-clamp-2 font-arabic text-xl leading-loose text-emerald-900/80" dir="rtl" lang="ar">
                                {{ $assessment->prompt_ar }}
                            </p>

                            <div class="mt-auto flex items-center gap-4 pt-5 text-xs font-medium text-emerald-900/50">
                                <span class="inline-flex items-center gap-1.5">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2m6-2a10 10 0 11-20 0 10 10 0 0120 0z"/></svg>
                                    {{ gmdate('i:s', $assessment->duration_seconds) }}
                                </span>
                                <span class="inline-flex items-center gap-1.5">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 7h10M7 12h10M7 17h6"/></svg>
                                    {{ count((array) $assessment->keywords) }} kata kunci
                                </span>
                            </div>
                        </div>

                        <div class="px-5 pb-5">
                            <a href="{{ route($isKalam ? 'student.kalam' : 'student.kitabah', $assessment) }}"
                               wire:navigate
                               class="flex w-full items-center justify-center gap-2 rounded-xl px-4 py-2.5 text-sm font-bold text-white shadow-sm transition {{ $isExam ? 'bg-red-600 hover:bg-red-700' : 'bg-emerald-800 hover:bg-emerald-900' }}">
                                {{ $isExam ? 'Mulai Ujian' : 'Mulai Latihan' }}
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12l-7.5 7.5M21 12H3"/></svg>
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>
</div>
