<?php

namespace App\Livewire\Student;

use App\Models\Assessment;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Layout('layouts.student')]
class AssessmentBrowser extends Component
{
    #[Url]
    public string $skill = '';

    #[Url]
    public string $mode = '';

    public function setSkill(string $skill): void
    {
        $this->skill = $this->skill === $skill ? '' : $skill;
    }

    public function setMode(string $mode): void
    {
        $this->mode = $this->mode === $mode ? '' : $mode;
    }

    public function render(): View
    {
        $assessments = Assessment::query()
            ->active()
            ->when($this->skill !== '', fn ($query) => $query->where('skill_type', $this->skill))
            ->when($this->mode !== '', fn ($query) => $query->where('mode', $this->mode))
            ->get();

        return view('livewire.student.assessment-browser', [
            'assessments' => $assessments,
        ]);
    }
}
