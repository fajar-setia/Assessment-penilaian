@php
    $isKalamTips = $skill === 'kalam';
@endphp

<details class="group rounded-3xl border border-emerald-900/10 bg-white shadow-sm">
    <summary class="flex cursor-pointer list-none items-center justify-between gap-3 px-6 py-5 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-600/40">
        <span class="flex items-center gap-3">
            <span class="grid h-9 w-9 place-items-center rounded-xl bg-amber-50 text-amber-700">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 18v-5.25m0 0a6.01 6.01 0 001.5-.189m-1.5.189a6.01 6.01 0 01-1.5-.189m3.75 7.478a12.06 12.06 0 01-4.5 0m3.75 2.383a14.406 14.406 0 01-3 0M14.25 18v-.192c0-.983.658-1.823 1.508-2.316a7.5 7.5 0 10-7.517 0c.85.493 1.509 1.333 1.509 2.316V18"/></svg>
            </span>
            <span>
                <span class="block text-sm font-bold text-emerald-950">Tips &amp; Kriteria Penilaian</span>
                <span class="block text-[11px] text-slate-500">Pahami rubrik sebelum mengirim jawaban.</span>
            </span>
        </span>
        <svg class="h-5 w-5 shrink-0 text-emerald-800/50 transition-transform duration-300 group-open:rotate-180" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/></svg>
    </summary>

    <div class="border-t border-emerald-900/10 px-6 py-5">
        <div class="grid gap-3 sm:grid-cols-3">
            <div class="rounded-xl bg-emerald-50/60 px-3.5 py-3">
                <p class="text-[10px] font-bold uppercase tracking-[0.14em] text-emerald-700/60">Kelancaran</p>
                <p class="mt-1 text-xs leading-relaxed text-emerald-900/70">{{ $isKalamTips ? 'Bicara mengalir, jeda wajar, dan tidak banyak mengulang.' : 'Alur tulisan runtut dan mudah dipahami pembaca.' }}</p>
            </div>
            <div class="rounded-xl bg-amber-50/60 px-3.5 py-3">
                <p class="text-[10px] font-bold uppercase tracking-[0.14em] text-amber-700/60">Tata Bahasa</p>
                <p class="mt-1 text-xs leading-relaxed text-amber-900/70">Struktur kalimat benar, sesuai kaidah nahwu dan sharaf dasar.</p>
            </div>
            <div class="rounded-xl bg-sky-50/60 px-3.5 py-3">
                <p class="text-[10px] font-bold uppercase tracking-[0.14em] text-sky-700/60">{{ $isKalamTips ? 'Pengucapan' : 'Ketepatan Tulisan' }}</p>
                <p class="mt-1 text-xs leading-relaxed text-sky-900/70">{{ $isKalamTips ? 'Makhraj jelas dan harakat terbaca tepat.' : 'Imla benar, harakat lengkap, dan tulisan rapi.' }}</p>
            </div>
        </div>

        <ul class="mt-4 space-y-2.5 text-xs leading-relaxed text-slate-600">
            <li class="flex items-start gap-2.5"><span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-amber-500"></span>Gunakan kata kunci yang diminta soal agar nilainya maksimal.</li>
            <li class="flex items-start gap-2.5"><span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-amber-500"></span>Mulai dengan kalimat pembuka yang jelas, lalu isi, lalu penutup singkat.</li>
            <li class="flex items-start gap-2.5"><span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-amber-500"></span>{{ $isKalamTips ? 'Latihan boleh diulang; perbaiki pelafalan sebelum mode ujian.' : 'Periksa kembali harakat dan tanda baca sebelum mengirim.' }}</li>
            <li class="flex items-start gap-2.5"><span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-amber-500"></span>Nilai akhir adalah rata-rata tiga aspek, dibulatkan ke bilangan bulat.</li>
        </ul>
    </div>
</details>
