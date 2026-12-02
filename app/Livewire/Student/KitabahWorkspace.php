<?php

namespace App\Livewire\Student;

use App\Enums\AssessmentMode;
use App\Enums\SkillType;
use App\Models\Assessment;
use App\Models\Submission;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.student')]
class KitabahWorkspace extends Component
{
    public Assessment $assessment;

    public string $transcriptAr = '';

    public int $durationUsed = 0;

    public function mount(Assessment $assessment): void
    {
        abort_unless($assessment->is_active && $assessment->skill_type === SkillType::Kitabah, 404);

        $this->assessment = $assessment;
    }

    public function submit(): void
    {
        $this->validate([
            'transcriptAr' => ['required', 'string', 'min:5', 'max:10000'],
            'durationUsed' => ['integer', 'min:0', 'max:86400'],
        ], [
            'transcriptAr.required' => 'Tulisan jawaban belum diisi.',
            'transcriptAr.min' => 'Tulisan jawaban terlalu pendek.',
        ]);

        Submission::create([
            'user_id' => auth()->id(),
            'assessment_id' => $this->assessment->id,
            'transcript_ar' => trim($this->transcriptAr),
            'duration_used' => max(0, $this->durationUsed),
            'status' => 'pending',
        ]);

        session()->flash('status', 'Tulisan berhasil dikirim dan menunggu penilaian guru.');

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

        $wordCount = $this->transcriptAr === ''
            ? 0
            : count(preg_split('/\s+/u', trim($this->transcriptAr)) ?: []);

        return view('livewire.student.kitabah-workspace', [
            'keywords' => $keywords,
            'matchedKeywords' => $matched,
            'wordCount' => $wordCount,
            'isExam' => $this->assessment->mode === AssessmentMode::Exam,
        ]);
    }
}
