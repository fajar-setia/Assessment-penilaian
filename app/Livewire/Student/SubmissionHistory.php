<?php

namespace App\Livewire\Student;

use App\Enums\SubmissionStatus;
use App\Models\Submission;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.student')]
class SubmissionHistory extends Component
{
    public function render(): View
    {
        $submissions = Submission::query()
            ->with('assessment')
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        $graded = $submissions->where('status', SubmissionStatus::Graded);

        return view('livewire.student.submission-history', [
            'submissions' => $submissions,
            'gradedCount' => $graded->count(),
            'pendingCount' => $submissions->where('status', SubmissionStatus::Pending)->count(),
            'averageScore' => $graded->isEmpty() ? null : (int) round($graded->avg('total_score')),
        ]);
    }
}
