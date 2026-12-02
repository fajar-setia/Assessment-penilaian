<?php

namespace App\Livewire\Student;

use App\Enums\SkillType;
use App\Models\Assessment;
use App\Models\Submission;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;

#[Layout('layouts.student')]
class KalamWorkspace extends Component
{
    use WithFileUploads;

    public Assessment $assessment;

    public ?TemporaryUploadedFile $recording = null;

    public string $transcriptAr = '';

    public int $durationUsed = 0;

    public function mount(Assessment $assessment): void
    {
        abort_unless($assessment->is_active && $assessment->skill_type === SkillType::Kalam, 404);

        $this->assessment = $assessment;
    }

    public function submit(): void
    {
        $this->validate([
            'recording' => ['nullable', 'file', 'mimes:webm,mp3,ogg,wav,m4a,mp4', 'max:20480'],
            'transcriptAr' => ['nullable', 'string', 'max:10000'],
            'durationUsed' => ['integer', 'min:0', 'max:86400'],
        ]);

        if (! $this->recording && trim($this->transcriptAr) === '') {
            $this->addError('transcriptAr', 'Rekam suara atau isi transkrip terlebih dahulu.');

            return;
        }

        $path = $this->recording?->store('recordings', 'public');

        Submission::create([
            'user_id' => auth()->id(),
            'assessment_id' => $this->assessment->id,
            'audio_path' => $path,
            'transcript_ar' => trim($this->transcriptAr) ?: null,
            'duration_used' => max(0, $this->durationUsed),
            'status' => 'pending',
        ]);

        session()->flash('status', 'Rekaman berhasil dikirim dan menunggu penilaian guru.');

        $this->redirectRoute('student.history', navigate: true);
    }

    public function render(): View
    {
        $keywords = (array) ($this->assessment->keywords ?? []);
        $matched = array_values(array_filter(
            $keywords,
            fn (string $keyword): bool => $keyword !== ''
                && str_contains(Submission::normalizeArabic($this->transcriptAr), Submission::normalizeArabic($keyword))
        ));

        return view('livewire.student.kalam-workspace', [
            'keywords' => $keywords,
            'matchedKeywords' => $matched,
        ]);
    }
}
