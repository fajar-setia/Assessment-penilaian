<?php

namespace Tests\Feature;

use App\Enums\AssessmentLevel;
use App\Enums\AssessmentMode;
use App\Enums\SkillType;
use App\Models\Assessment;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_dashboard_shows_progress_and_daily_vocabulary(): void
    {
        $student = User::factory()->student()->create(['name' => 'Muhammad Rizki']);
        $assessment = Assessment::factory()->create([
            'title' => 'Perkenalan Diri',
            'skill_type' => SkillType::Kalam,
            'mode' => AssessmentMode::Exam,
            'level' => AssessmentLevel::Mubtadi,
            'is_active' => true,
        ]);

        Submission::factory()->graded()->create([
            'user_id' => $student->id,
            'assessment_id' => $assessment->id,
            'total_score' => 88,
        ]);

        $this->actingAs($student)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Muhammad Rizki')
            ->assertSee('Kosakata Hari Ini')
            ->assertSee('Al-Mufradat Al-Yaumiyah')
            ->assertSee('Perkenalan Diri')
            ->assertSee('88');
    }

    public function test_dashboard_requires_authentication(): void
    {
        $this->get('/dashboard')->assertRedirect(route('login'));
    }

    public function test_authenticated_user_visiting_landing_is_redirected_to_their_area(): void
    {
        $student = User::factory()->student()->create();
        $admin = User::factory()->admin()->create();

        $this->actingAs($student)->get('/')->assertRedirect(route('student.dashboard'));
        $this->actingAs($admin)->get('/')->assertRedirect('/admin');
    }
}
