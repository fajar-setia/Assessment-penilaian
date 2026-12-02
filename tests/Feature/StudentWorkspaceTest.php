<?php

namespace Tests\Feature;

use App\Enums\AssessmentLevel;
use App\Enums\AssessmentMode;
use App\Enums\SkillType;
use App\Livewire\Student\KitabahWorkspace;
use App\Models\Assessment;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class StudentWorkspaceTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_browse_active_assessments(): void
    {
        $student = User::factory()->student()->create();
        $assessment = $this->assessment(SkillType::Kalam);

        $this->actingAs($student)
            ->get('/learn')
            ->assertOk()
            ->assertSee($assessment->title)
            ->assertSee('Maharah Kalam');
    }

    public function test_student_can_open_kalam_workspace(): void
    {
        $student = User::factory()->student()->create();
        $assessment = $this->assessment(SkillType::Kalam);

        $this->actingAs($student)
            ->get(route('student.kalam', $assessment))
            ->assertOk()
            ->assertSee($assessment->title)
            ->assertSee('Rekam Suara');
    }

    public function test_workspace_rejects_mismatched_skill_type(): void
    {
        $student = User::factory()->student()->create();
        $assessment = $this->assessment(SkillType::Kalam);

        $this->actingAs($student)
            ->get(route('student.kitabah', $assessment))
            ->assertNotFound();
    }

    public function test_inactive_assessment_is_not_accessible(): void
    {
        $student = User::factory()->student()->create();
        $assessment = $this->assessment(SkillType::Kitabah, ['is_active' => false]);

        $this->actingAs($student)
            ->get(route('student.kitabah', $assessment))
            ->assertNotFound();
    }

    public function test_kitabah_submission_is_saved_as_pending(): void
    {
        $student = User::factory()->student()->create();
        $assessment = $this->assessment(SkillType::Kitabah);

        Livewire::actingAs($student)
            ->test(KitabahWorkspace::class, ['assessment' => $assessment])
            ->set('transcriptAr', 'أنا طالب في المدرسة وأتعلم اللغة العربية كل يوم.')
            ->set('durationUsed', 95)
            ->call('submit')
            ->assertHasNoErrors()
            ->assertRedirect(route('student.history'));

        $this->assertDatabaseHas('submissions', [
            'user_id' => $student->id,
            'assessment_id' => $assessment->id,
            'status' => 'pending',
            'duration_used' => 95,
        ]);
    }

    public function test_student_can_see_history_and_grades(): void
    {
        $student = User::factory()->student()->create();
        $assessment = $this->assessment(SkillType::Kitabah);

        Submission::factory()->graded()->create([
            'user_id' => $student->id,
            'assessment_id' => $assessment->id,
            'total_score' => 87,
        ]);

        $this->actingAs($student)
            ->get(route('student.history'))
            ->assertOk()
            ->assertSee($assessment->title)
            ->assertSee('87');
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function assessment(SkillType $skill, array $attributes = []): Assessment
    {
        return Assessment::factory()->create(array_merge([
            'title' => 'Soal Uji Coba',
            'skill_type' => $skill,
            'mode' => AssessmentMode::Practice,
            'level' => AssessmentLevel::Mubtadi,
            'prompt_ar' => 'تَحَدَّثْ عَنْ نَفْسِكَ.',
            'prompt_id' => 'Ceritakan tentang dirimu.',
            'keywords' => ['المدرسة', 'طالب'],
            'duration_seconds' => 120,
            'is_active' => true,
        ], $attributes));
    }
}
