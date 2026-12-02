<div style="display: grid; gap: 1.25rem;">
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 1rem; padding: 1rem 1.25rem; border: 1px solid rgba(148, 163, 184, .35); border-radius: .75rem; background: rgba(148, 163, 184, .06);">
        <div>
            <div style="font-size: .75rem; text-transform: uppercase; letter-spacing: .06em; opacity: .65;">Siswa</div>
            <div style="font-weight: 600;">{{ $submission->user?->name }}</div>
            <div style="font-size: .8rem; opacity: .7;">{{ $submission->user?->student_id_number ?: '—' }}</div>
        </div>
        <div>
            <div style="font-size: .75rem; text-transform: uppercase; letter-spacing: .06em; opacity: .65;">Kelas</div>
            <div style="font-weight: 600;">{{ $submission->user?->class_name ?: '—' }}</div>
        </div>
        <div>
            <div style="font-size: .75rem; text-transform: uppercase; letter-spacing: .06em; opacity: .65;">Soal</div>
            <div style="font-weight: 600;">{{ $submission->assessment?->title }}</div>
        </div>
        <div>
            <div style="font-size: .75rem; text-transform: uppercase; letter-spacing: .06em; opacity: .65;">Maharah</div>
            <div style="font-weight: 600;">{{ $submission->assessment?->skill_type?->label() }}</div>
        </div>
        <div>
            <div style="font-size: .75rem; text-transform: uppercase; letter-spacing: .06em; opacity: .65;">Durasi</div>
            <div style="font-weight: 600;">{{ gmdate('i:s', (int) $submission->duration_used) }}</div>
        </div>
        <div>
            <div style="font-size: .75rem; text-transform: uppercase; letter-spacing: .06em; opacity: .65;">Dikumpulkan</div>
            <div style="font-weight: 600;">{{ $submission->created_at?->format('d M Y H:i') }}</div>
        </div>
    </div>

    <div style="padding: 1rem 1.25rem; border: 1px solid rgba(148, 163, 184, .35); border-radius: .75rem;">
        <div style="font-size: .75rem; text-transform: uppercase; letter-spacing: .06em; opacity: .65; margin-bottom: .4rem;">Instruksi Soal</div>
        <div dir="rtl" lang="ar" style="font-family: 'Amiri', 'Cairo', serif; font-size: 1.35rem; line-height: 2.2;">
            {{ $submission->assessment?->prompt_ar }}
        </div>
        @if ($submission->assessment?->prompt_id)
            <div style="margin-top: .5rem; font-size: .85rem; opacity: .75;">{{ $submission->assessment->prompt_id }}</div>
        @endif
    </div>

    @if ($submission->assessment?->skill_type?->value === 'kalam' && $submission->audio_path)
        <div style="padding: 1rem 1.25rem; border: 1px solid rgba(148, 163, 184, .35); border-radius: .75rem;">
            <div style="font-size: .75rem; text-transform: uppercase; letter-spacing: .06em; opacity: .65; margin-bottom: .5rem;">Rekaman Suara Siswa</div>
            <audio controls preload="metadata" style="width: 100%;" src="{{ $submission->audioUrl() }}"></audio>
        </div>
    @endif

    <div style="padding: 1rem 1.25rem; border: 1px solid rgba(148, 163, 184, .35); border-radius: .75rem;">
        <div style="font-size: .75rem; text-transform: uppercase; letter-spacing: .06em; opacity: .65; margin-bottom: .4rem;">Jawaban Siswa (Transkrip)</div>
        <div dir="rtl" lang="ar" style="font-family: 'Amiri', 'Cairo', serif; font-size: 1.5rem; line-height: 2.4; min-height: 6rem; padding: 1rem; border-radius: .5rem; background: rgba(148, 163, 184, .08); white-space: pre-wrap;">
            {{ $submission->transcript_ar ?: 'Tidak ada transkrip.' }}
        </div>
    </div>

    <div style="padding: 1rem 1.25rem; border: 1px solid rgba(148, 163, 184, .35); border-radius: .75rem;">
        <div style="display: flex; align-items: center; justify-content: space-between; gap: 1rem; flex-wrap: wrap; margin-bottom: .6rem;">
            <div style="font-size: .75rem; text-transform: uppercase; letter-spacing: .06em; opacity: .65;">Deteksi Kata Kunci</div>
            <div style="font-size: .8rem; font-weight: 600;">{{ count($submission->matchedKeywords()) }} / {{ count((array) ($submission->assessment?->keywords ?? [])) }} ({{ $submission->keywordPercentage() }}%)</div>
        </div>
        <div style="display: flex; flex-wrap: wrap; gap: .5rem;">
            @forelse ((array) ($submission->assessment?->keywords ?? []) as $keyword)
                @php($matched = in_array($keyword, $submission->matchedKeywords(), true))
                <span dir="rtl" lang="ar" @style([
                    'display: inline-flex',
                    'align-items: center',
                    'gap: .35rem',
                    'padding: .3rem .7rem',
                    'border-radius: 999px',
                    "font-family: 'Amiri', 'Cairo', serif",
                    'font-size: 1.05rem',
                    'border: 1px solid '.($matched ? 'rgba(34, 197, 94, .45)' : 'rgba(148, 163, 184, .4)'),
                    'background: '.($matched ? 'rgba(34, 197, 94, .12)' : 'rgba(148, 163, 184, .08)'),
                    'color: '.($matched ? 'rgb(22, 101, 52)' : 'inherit'),
                    'opacity: '.($matched ? '1' : '.65'),
                ])>
                    {{ $matched ? '✓' : '○' }} {{ $keyword }}
                </span>
            @empty
                <span style="font-size: .85rem; opacity: .7;">Belum ada kata kunci untuk soal ini.</span>
            @endforelse
        </div>
    </div>
</div>
