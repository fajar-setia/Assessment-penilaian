@php
    $isExam = $assessment->mode->value === 'exam';
    $isPractice = ! $isExam;
@endphp

<div x-data="kalamRecorder({ duration: {{ $assessment->duration_seconds }}, isExam: {{ $isExam ? 'true' : 'false' }} })" class="space-y-6">
    <div class="flex flex-wrap items-center gap-3 text-sm">
        <a href="{{ route('student.learn') }}" wire:navigate class="inline-flex items-center gap-1.5 font-semibold text-emerald-800/70 transition hover:text-emerald-950">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12l7.5-7.5M3 12h18"/></svg>
            Kembali
        </a>
        <span class="text-emerald-900/25">/</span>
        <span class="font-semibold text-emerald-900/60">Maharah Kalam</span>
    </div>

    <section class="overflow-hidden rounded-3xl border border-emerald-900/10 bg-white shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-emerald-900/10 px-6 py-4">
            <div class="flex flex-wrap items-center gap-2">
                <span class="rounded-full bg-sky-50 px-2.5 py-1 text-[11px] font-bold uppercase tracking-wide text-sky-700">Maharah Kalam</span>
                <span class="rounded-full px-2.5 py-1 text-[11px] font-bold uppercase tracking-wide {{ $isExam ? 'bg-red-50 text-red-600' : 'bg-emerald-50 text-emerald-700' }}">{{ $assessment->mode->label() }}</span>
                <span class="rounded-full bg-emerald-900/5 px-2.5 py-1 text-[11px] font-bold uppercase tracking-wide text-emerald-900/55">{{ $assessment->level->label() }}</span>
            </div>
            <span class="font-arabic text-lg text-emerald-900/50" dir="rtl">{{ $assessment->level->arabicLabel() }}</span>
        </div>

        <div class="px-6 py-6 sm:px-8">
            <h1 class="text-balance text-2xl font-extrabold leading-tight text-emerald-950 sm:text-3xl">{{ $assessment->title }}</h1>
            <div class="mt-5 rounded-2xl border border-emerald-900/10 bg-[#f7f5ef] px-5 py-5">
                <p class="font-arabic text-2xl leading-[2.1] text-emerald-950 sm:text-3xl" dir="rtl" lang="ar">{{ $assessment->prompt_ar }}</p>
                @if ($assessment->prompt_id)
                    <p class="mt-3 border-t border-emerald-900/10 pt-3 text-sm leading-relaxed text-emerald-900/60">{{ $assessment->prompt_id }}</p>
                @endif
            </div>
        </div>
    </section>

    <div class="grid gap-6 lg:grid-cols-[1.6fr_1fr]">
        <div class="space-y-6">
            <section class="rounded-3xl border border-emerald-900/10 bg-white p-6 shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h2 class="text-base font-bold text-emerald-950">Rekam Suara</h2>
                        <p class="mt-1 text-xs text-emerald-900/55">Gunakan mikrofon. Transkrip Arab akan muncul otomatis saat berbicara.</p>
                    </div>
                    <div class="rounded-xl px-4 py-2 text-center" :class="isExam && secondsLeft <= 30 ? 'bg-red-50 text-red-600' : 'bg-emerald-900/5 text-emerald-900'">
                        <div class="font-mono text-2xl font-bold leading-none" x-text="formatDuration(isExam ? secondsLeft : elapsed)"></div>
                        <div class="mt-1 text-[10px] font-bold uppercase tracking-[0.14em] opacity-60" x-text="isExam ? 'Sisa waktu' : 'Durasi latihan'"></div>
                    </div>
                </div>

                <div class="mt-6 rounded-2xl border border-dashed border-emerald-900/20 bg-[#f7f5ef] px-5 py-8 text-center">
                    <div class="mx-auto grid h-16 w-16 place-items-center rounded-full transition"
                         :class="isRecording ? 'recording-pulse bg-red-600 text-white' : 'bg-emerald-800 text-white'">
                        <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 18.75a6 6 0 006-6v-1.5m-6 7.5a6 6 0 01-6-6v-1.5m6 7.5v3.75m-3.75 0h7.5M12 15.75a3 3 0 01-3-3V4.5a3 3 0 116 0v8.25a3 3 0 01-3 3z"/></svg>
                    </div>

                    <p class="mt-4 text-sm font-semibold text-emerald-950" x-show="state === 'idle'">Siap merekam</p>
                    <p class="mt-4 text-sm font-semibold text-red-600" x-show="state === 'recording'" x-cloak>Sedang merekam... bicara dengan jelas.</p>
                    <p class="mt-4 text-sm font-semibold text-emerald-800" x-show="state === 'processing'" x-cloak>Memproses rekaman...</p>
                    <p class="mt-4 text-sm font-semibold text-emerald-800" x-show="state === 'recorded'" x-cloak>Rekaman siap dikirim.</p>

                    <p class="mt-2 text-xs text-emerald-900/50" x-show="state === 'idle'">Pastikan izin mikrofon aktif pada browser.</p>
                    <p class="mt-2 text-xs text-emerald-900/50" x-show="state === 'recording'" x-cloak>Tekan berhenti jika sudah selesai.</p>

                    <p class="mt-4 rounded-xl bg-red-50 px-4 py-2 text-xs font-medium text-red-700" x-show="error" x-text="error" x-cloak></p>

                    <div class="mt-5 flex flex-wrap items-center justify-center gap-3">
                        <button type="button"
                                x-show="state === 'idle' || state === 'recorded'"
                                @click="start()"
                                class="inline-flex items-center gap-2 rounded-xl bg-emerald-800 px-5 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-emerald-900">
                            <span class="h-2.5 w-2.5 rounded-full bg-red-400"></span>
                            <span x-text="state === 'recorded' ? 'Rekam Ulang' : 'Mulai Merekam'"></span>
                        </button>

                        <button type="button"
                                x-show="state === 'recording'"
                                @click="stop(false)"
                                x-cloak
                                class="inline-flex items-center gap-2 rounded-xl bg-red-600 px-5 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-red-700">
                            <span class="h-2.5 w-2.5 rounded-sm bg-white"></span>
                            Berhenti Merekam
                        </button>

                        <span class="text-xs font-semibold text-emerald-900/50" x-show="state === 'processing'" x-cloak x-text="'Mengunggah ' + uploadProgress + '%'"></span>
                    </div>

                    <div class="mt-5" x-show="audioUrl" x-cloak>
                        <audio :src="audioUrl" controls class="mx-auto w-full max-w-md"></audio>
                    </div>
                </div>

                <div class="mt-4 flex items-start gap-2 rounded-xl bg-amber-50 px-4 py-3 text-xs leading-relaxed text-amber-800" x-show="isExam" x-cloak>
                    <svg class="mt-0.5 h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m0 3.75h.008v.008H12v-.008zM12 3l9 16.5H3L12 3z"/></svg>
                    <span>Mode ujian: rekaman otomatis dikirim ketika waktu habis. Kata kunci bantuan disembunyikan.</span>
                </div>
            </section>

            <section class="rounded-3xl border border-emerald-900/10 bg-white p-6 shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h2 class="text-base font-bold text-emerald-950">Transkrip Jawaban</h2>
                        <p class="mt-1 text-xs text-emerald-900/55">Hasil speech-to-text. Kamu juga bisa memperbaiki teks secara manual.</p>
                    </div>
                    <span class="rounded-full bg-emerald-900/5 px-3 py-1 text-[11px] font-bold uppercase tracking-wide text-emerald-900/55">Arab · RTL</span>
                </div>

                <textarea x-ref="transcript"
                          wire:model.live.debounce.500ms="transcriptAr"
                          dir="rtl"
                          lang="ar"
                          rows="6"
                          placeholder="سَيَظْهَرُ نَصُّ إِجَابَتِكَ هُنَا..."
                          class="mt-4 w-full resize-y rounded-2xl border border-emerald-900/15 bg-[#f7f5ef] px-5 py-4 font-arabic text-2xl leading-[2.1] text-emerald-950 outline-none transition placeholder:text-emerald-900/25 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/20"></textarea>

                <div class="mt-4 flex flex-wrap gap-2">
                    @forelse ($keywords as $keyword)
                        @php($matched = in_array($keyword, $matchedKeywords, true))
                        <span dir="rtl" lang="ar" class="inline-flex items-center gap-1.5 rounded-full border px-3 py-1 font-arabic text-base transition {{ $matched ? 'border-emerald-300 bg-emerald-50 text-emerald-800' : 'border-emerald-900/10 bg-white text-emerald-900/40' }}">
                            {{ $matched ? '✓' : '○' }} {{ $keyword }}
                        </span>
                    @empty
                        <span class="text-xs text-emerald-900/45">Soal ini tidak memiliki kata kunci.</span>
                    @endforelse
                </div>
            </section>
        </div>

        <aside class="space-y-6">
            <section class="rounded-3xl border border-emerald-900/10 bg-white p-6 shadow-sm">
                <h2 class="text-base font-bold text-emerald-950">Petunjuk Pengerjaan</h2>
                <ol class="mt-4 space-y-3 text-sm leading-relaxed text-emerald-900/70">
                    <li class="flex gap-3"><span class="grid h-6 w-6 shrink-0 place-items-center rounded-full bg-emerald-900/5 text-xs font-bold text-emerald-900">1</span>Tekan tombol mulai dan izinkan akses mikrofon.</li>
                    <li class="flex gap-3"><span class="grid h-6 w-6 shrink-0 place-items-center rounded-full bg-emerald-900/5 text-xs font-bold text-emerald-900">2</span>Bicaralah dalam bahasa Arab sesuai instruksi soal.</li>
                    <li class="flex gap-3"><span class="grid h-6 w-6 shrink-0 place-items-center rounded-full bg-emerald-900/5 text-xs font-bold text-emerald-900">3</span>Periksa transkrip, lalu tekan kirim untuk dinilai guru.</li>
                </ol>
            </section>

            @if ($isPractice)
                <section class="rounded-3xl border border-amber-200 bg-amber-50/70 p-6">
                    <div class="flex items-center gap-2">
                        <svg class="h-5 w-5 text-amber-700" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25"/></svg>
                        <h2 class="text-base font-bold text-amber-900">Bantuan Mufradat</h2>
                    </div>
                    <p class="mt-2 text-xs leading-relaxed text-amber-800/80">Kosakata berikut sebaiknya muncul dalam jawabanmu. Latihan bebas boleh diulang kapan saja.</p>
                    <div class="mt-4 flex flex-wrap gap-2">
                        @forelse ($keywords as $keyword)
                            <button type="button"
                                    onclick='speakArabic(@json($keyword))'
                                    title="Dengarkan pelafalan"
                                    class="inline-flex items-center gap-1.5 rounded-full border border-amber-300 bg-white/80 px-3 py-1 text-amber-900 transition hover:border-amber-500 hover:bg-white hover:shadow-sm focus:outline-none focus:ring-2 focus:ring-amber-500/30">
                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.114 5.636a9 9 0 010 12.728M16.463 8.288a5.25 5.25 0 010 7.424M6.75 8.25l4.72-4.72a.75.75 0 011.28.53v15.88a.75.75 0 01-1.28.53l-4.72-4.72H4.51c-.88 0-1.704-.507-1.938-1.354A9.01 9.01 0 012.25 12c0-.83.112-1.633.322-2.396C2.806 8.756 3.63 8.25 4.51 8.25H6.75z"/></svg>
                                <span dir="rtl" lang="ar" class="font-arabic text-base">{{ $keyword }}</span>
                            </button>
                        @empty
                            <span class="text-xs text-amber-800/70">Tidak ada kosakata khusus.</span>
                        @endforelse
                    </div>
                </section>
            @else
                <section class="rounded-3xl border border-emerald-900/10 bg-emerald-900 p-6 text-amber-50">
                    <h2 class="text-base font-bold">Mode Ujian</h2>
                    <p class="mt-2 text-xs leading-relaxed text-emerald-100/70">
                        Kerjakan dengan fokus. Waktu berjalan otomatis dan jawaban langsung terkirim saat waktu habis.
                    </p>
                    <div class="mt-4 rounded-xl bg-white/10 px-4 py-3 text-center">
                        <div class="font-mono text-3xl font-bold" x-text="formatDuration(secondsLeft)"></div>
                        <div class="mt-1 text-[10px] font-bold uppercase tracking-[0.16em] text-emerald-100/60">Sisa waktu</div>
                    </div>
                </section>
            @endif

            @include('partials.assessment-tips', ['skill' => 'kalam'])

            <button type="button"
                    @click="finishAndSubmit()"
                    :disabled="state === 'processing' || state === 'starting'"
                    class="w-full rounded-2xl bg-emerald-800 px-5 py-3.5 text-sm font-bold text-white shadow-sm transition hover:bg-emerald-900 disabled:cursor-wait disabled:opacity-60">
                <span x-show="state !== 'processing'">Kirim Jawaban</span>
                <span x-show="state === 'processing'" x-cloak x-text="'Mengunggah ' + uploadProgress + '% ...'"></span>
            </button>

            @error('transcriptAr')
                <p class="rounded-xl bg-red-50 px-4 py-3 text-xs font-medium text-red-700">{{ $message }}</p>
            @enderror
            @error('recording')
                <p class="rounded-xl bg-red-50 px-4 py-3 text-xs font-medium text-red-700">{{ $message }}</p>
            @enderror
        </aside>
    </div>
</div>
