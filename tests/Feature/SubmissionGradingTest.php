<?php

namespace Tests\Feature;

use App\Filament\Resources\SubmissionResource\Pages\EditSubmission;
use App\Models\Assessment;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class SubmissionGradingTest extends TestCase
{
    use RefreshDatabase;

    public function test_keyword_matching_ignores_harakat_and_letter_variants(): void
    {
        $assessment = Assessment::factory()->create([
            'keywords' => ['اسمي', 'طالب', 'المدرسة'],
        ]);

        $submission = Submission::factory()->create([
            'assessment_id' => $assessment->id,
            'transcript_ar' => 'اِسْمِي أَحْمَد وَأَنَا طَالِبٌ فِي الْمَدْرَسَةِ.',
        ]);

        $this->assertSame(['اسمي', 'طالب', 'المدرسة'], $submission->matchedKeywords());
        $this->assertSame(100, $submission->keywordPercentage());
        $this->assertSame([], $submission->missingKeywords());
    }

    public function test_missing_keywords_are_reported(): void
    {
        $assessment = Assessment::factory()->create([
            'keywords' => ['اسمي', 'طالب'],
        ]);

        $submission = Submission::factory()->create([
            'assessment_id' => $assessment->id,
            'transcript_ar' => 'اسمي أحمد.',
        ]);

        $this->assertSame(['اسمي'], $submission->matchedKeywords());
        $this->assertSame(['طالب'], $submission->missingKeywords());
        $this->assertSame(50, $submission->keywordPercentage());
    }

    public function test_grading_calculates_average_and_marks_as_graded(): void
    {
        $submission = Submission::factory()->create([
            'score_fluency' => 90,
            'score_grammar' => 80,
            'score_pronunciation' => 70,
            'status' => 'pending',
        ]);

        $submission->grade();

        $this->assertSame(80, $submission->total_score);
        $this->assertSame('graded', $submission->status->value);
    }

    public function test_staff_can_export_grades_as_csv(): void
    {
        $admin = User::factory()->admin()->create();
        Submission::factory()->graded()->create();

        $response = $this->actingAs($admin)->get(route('submissions.export'));

        $response->assertOk();
        $response->assertHeader('content-type', 'text/csv; charset=UTF-8');
        $this->assertStringContainsString('Nama Siswa', $response->streamedContent());
    }

    public function test_student_cannot_export_grades(): void
    {
        $student = User::factory()->student()->create();

        $this->actingAs($student)
            ->get(route('submissions.export'))
            ->assertForbidden();
    }

    public function test_teacher_can_grade_through_correction_page(): void
    {
        $admin = User::factory()->admin()->create();
        $submission = Submission::factory()->create(['status' => 'pending']);

        Livewire::actingAs($admin)
            ->test(EditSubmission::class, ['record' => $submission->getKey()])
            ->fillForm([
                'score_fluency' => 90,
                'score_grammar' => 80,
                'score_pronunciation' => 70,
                'teacher_feedback' => 'Jawaban baik, perhatikan harakat.',
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $submission->refresh();

        $this->assertSame(80, $submission->total_score);
        $this->assertSame('graded', $submission->status->value);
        $this->assertSame('Jawaban baik, perhatikan harakat.', $submission->teacher_feedback);
    }
}
