@php
    $isExam = $isExam ?? $assessment->mode->value === 'exam';
    $isPractice = ! $isExam;

    $letterRows = [
        ['ض', 'ص', 'ث', 'ق', 'ف', 'غ', 'ع', 'ه', 'خ', 'ح', 'ج', 'د'],
        ['ش', 'س', 'ي', 'ب', 'ل', 'ا', 'ت', 'ن', 'م', 'ك', 'ط'],
        ['ئ', 'ء', 'ؤ', 'ر', 'لا', 'ى', 'ة', 'و', 'ز', 'ظ'],
    ];

    $harakat = [
        ['Fathah', 'َ', 'بَ'],
        ['Kasrah', 'ِ', 'بِ'],
        ['Dhammah', 'ُ', 'بُ'],
        ['Sukun', 'ْ', 'بْ'],
        ['Tasydid', 'ّ', 'بّ'],
        ['Fathatan', 'ً', 'بً'],
        ['Kasratan', 'ٍ', 'بٍ'],
        ['Dammatan', 'ٌ', 'بٌ'],
    ];
@endphp

<div x-data="examTimer({ duration: {{ $assessment->duration_seconds }}, isExam: {{ $isExam ? 'true' : 'false' }} })" class="space-y-6">
    <div class="flex flex-wrap items-center gap-3 text-sm">
        <a href="{{ route('student.learn') }}" wire:navigate class="inline-flex items-center gap-1.5 font-semibold text-emerald-800/70 transition hover:text-emerald-950">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12l7.5-7.5M3 12h18"/></svg>
            Kembali
        </a>
        <span class="text-emerald-900/25">/</span>
        <span class="font-semibold text-emerald-900/60">Maharah Kitabah</span>
    </div>

    <section class="overflow-hidden rounded-3xl border border-emerald-900/10 bg-white shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-emerald-900/10 px-6 py-4">
            <div class="flex flex-wrap items-center gap-2">
                <span class="rounded-full bg-amber-50 px-2.5 py-1 text-[11px] font-bold uppercase tracking-wide text-amber-700">Maharah Kitabah</span>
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

    <div class="grid gap-6 lg:grid-cols-[1.7fr_1fr]">
        <div class="space-y-6">
            <section x-data="arabicKeyboard()" class="rounded-3xl border border-emerald-900/10 bg-white p-6 shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h2 class="text-base font-bold text-emerald-950">Lembar Jawaban</h2>
                        <p class="mt-1 text-xs text-emerald-900/55">Tulis jawaban bahasa Arab. Gunakan keyboard virtual di bawah bila perlu.</p>
                    </div>
                    <div class="flex items-center gap-2 rounded-full bg-emerald-900/5 px-3 py-1.5 text-[11px] font-bold uppercase tracking-wide text-emerald-900/55">
                        <span x-text="words()">0</span> kata
                    </div>
                </div>

                <textarea x-ref="area"
                          wire:model.live.debounce.400ms="transcriptAr"
                          dir="rtl"
                          lang="ar"
                          rows="10"
                          placeholder="اُكْتُبْ إِجَابَتَكَ هُنَا..."
                          class="mt-4 w-full resize-y rounded-2xl border border-emerald-900/15 bg-[#f7f5ef] px-5 py-4 font-arabic text-2xl leading-[2.2] text-emerald-950 outline-none transition placeholder:text-emerald-900/25 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/20"></textarea>

                <div class="mt-5 rounded-2xl border border-emerald-900/10 bg-[#faf9f5] p-4">
                    <div class="mb-3 flex flex-wrap items-center justify-between gap-2">
                        <p class="text-xs font-bold uppercase tracking-[0.16em] text-emerald-900/45">Keyboard Arab Virtual</p>
                        <button type="button" @click="backspace()"
                                class="inline-flex items-center gap-1.5 rounded-lg border border-emerald-900/15 bg-white px-3 py-1.5 text-xs font-semibold text-emerald-900 transition hover:bg-emerald-50">
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9.75L14.25 12m0 0l2.25 2.25M14.25 12l2.25-2.25M14.25 12L12 14.25M17.25 4.5H6.75a3 3 0 00-3 3v9a3 3 0 003 3h10.5a3 3 0 003-3v-9a3 3 0 00-3-3z"/></svg>
                            Hapus
                        </button>
                    </div>

                    <div class="space-y-2" dir="rtl">
                        @foreach ($letterRows as $row)
                            <div class="flex flex-wrap justify-center gap-1.5">
                                @foreach ($row as $letter)
                                    <button type="button" @click="insert('{{ $letter }}')"
                                            class="min-w-9 rounded-lg border border-emerald-900/15 bg-white px-2.5 py-1.5 font-arabic text-xl text-emerald-950 shadow-sm transition hover:border-emerald-600 hover:bg-emerald-50 focus:outline-none focus:ring-2 focus:ring-emerald-600/30">
                                        {{ $letter }}
                                    </button>
                                @endforeach
                            </div>
                        @endforeach

                        <div class="flex flex-wrap justify-center gap-1.5 border-t border-emerald-900/10 pt-2">
                            @foreach ($harakat as [$name, $character, $preview])
                                <button type="button" @click="insert('{{ $character }}')" title="{{ $name }}"
                                        class="rounded-lg border border-amber-300 bg-amber-50 px-2.5 py-1.5 font-arabic text-xl text-amber-900 shadow-sm transition hover:border-amber-500 hover:bg-amber-100 focus:outline-none focus:ring-2 focus:ring-amber-500/30">
                                    {{ $preview }}
                                </button>
                            @endforeach
                            <button type="button" @click="insert(' ')"
                                    class="rounded-lg border border-emerald-900/15 bg-white px-3 py-1.5 text-xs font-semibold text-emerald-900 shadow-sm transition hover:bg-emerald-50">
                                Spasi
                            </button>
                        </div>
                    </div>
                </div>
            </section>
        </div>

        <aside class="space-y-6">
            <section class="rounded-3xl border border-emerald-900/10 bg-white p-6 shadow-sm">
                <p class="text-xs font-bold uppercase tracking-[0.16em] text-emerald-900/45">Waktu</p>
                <div class="mt-2 rounded-2xl px-4 py-4 text-center" :class="isExam && secondsLeft <= 30 ? 'bg-red-50 text-red-600' : 'bg-emerald-900/5 text-emerald-900'">
                    <div class="font-mono text-3xl font-bold leading-none" x-text="formatDuration(isExam ? secondsLeft : elapsed)"></div>
                    <div class="mt-1 text-[10px] font-bold uppercase tracking-[0.16em] opacity-60" x-text="isExam ? 'Sisa waktu ujian' : 'Durasi latihan'"></div>
                </div>
                @if ($isExam)
                    <p class="mt-3 text-xs leading-relaxed text-red-700/70">Jawaban otomatis terkirim saat waktu habis.</p>
                @else
                    <p class="mt-3 text-xs leading-relaxed text-emerald-900/50">Mode latihan bebas waktu. Kamu boleh mengulang.</p>
                @endif
            </section>

            <section class="rounded-3xl border border-emerald-900/10 bg-white p-6 shadow-sm">
                <div class="flex items-center justify-between gap-2">
                    <h2 class="text-base font-bold text-emerald-950">Kata Kunci</h2>
                    <span class="rounded-full bg-emerald-900/5 px-2.5 py-1 text-[11px] font-bold text-emerald-900/55">{{ count($matchedKeywords) }}/{{ count($keywords) }}</span>
                </div>
                <p class="mt-1 text-xs leading-relaxed text-emerald-900/50">Terdeteksi otomatis saat kamu menulis (harakat diabaikan).</p>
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

            @if ($isPractice)
                <section class="rounded-3xl border border-amber-200 bg-amber-50/70 p-6">
                    <h2 class="text-base font-bold text-amber-900">Bantuan Mufradat</h2>
                    <p class="mt-2 text-xs leading-relaxed text-amber-800/80">Gunakan kosakata berikut agar jawabanmu lebih lengkap dan sesuai tema.</p>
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
            @endif

            @include('partials.assessment-tips', ['skill' => 'kitabah'])

            <button type="button"
                    wire:click="submit"
                    wire:loading.attr="disabled"
                    wire:target="submit"
                    class="w-full rounded-2xl bg-emerald-800 px-5 py-3.5 text-sm font-bold text-white shadow-sm transition hover:bg-emerald-900 disabled:cursor-wait disabled:opacity-60">
                <span wire:loading.remove wire:target="submit">Kirim Jawaban</span>
                <span wire:loading wire:target="submit">Mengirim...</span>
            </button>

            @error('transcriptAr')
                <p class="rounded-xl bg-red-50 px-4 py-3 text-xs font-medium text-red-700">{{ $message }}</p>
            @enderror
        </aside>
    </div>
</div>
