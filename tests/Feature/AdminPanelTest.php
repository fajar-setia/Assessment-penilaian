<?php

namespace Tests\Feature;

use App\Models\Assessment;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    public function test_staff_can_access_dashboard_and_resources(): void
    {
        $admin = User::factory()->admin()->create();
        Assessment::factory()->count(2)->create();
        Submission::factory()->create();

        $this->actingAs($admin)->get('/admin')->assertOk();
        $this->actingAs($admin)->get('/admin/assessments')->assertOk();
        $this->actingAs($admin)->get('/admin/assessments/create')->assertOk();
        $this->actingAs($admin)->get('/admin/submissions')->assertOk();
        $this->actingAs($admin)->get('/admin/users')->assertOk();
        $this->actingAs($admin)->get('/admin/users/create')->assertOk();
    }

    public function test_staff_can_open_submission_correction_page(): void
    {
        $admin = User::factory()->admin()->create();
        $submission = Submission::factory()->create([
            'transcript_ar' => 'اسمي أحمد وأنا طالب.',
        ]);

        $this->actingAs($admin)
            ->get('/admin/submissions/'.$submission->id.'/edit')
            ->assertOk()
            ->assertSee('Penilaian Rubrik')
            ->assertSee('اسمي أحمد وأنا طالب.');
    }

    public function test_student_cannot_access_admin_panel(): void
    {
        $student = User::factory()->student()->create();

        $this->actingAs($student)->get('/admin')->assertForbidden();
    }
}
