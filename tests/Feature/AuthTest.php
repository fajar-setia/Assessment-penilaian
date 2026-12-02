<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_sees_landing_page_and_protected_routes_redirect_to_login(): void
    {
        $this->get('/')->assertOk()->assertSee('Lisan Arabi');

        $this->get('/learn')->assertRedirect(route('login'));
        $this->get('/dashboard')->assertRedirect(route('login'));
        $this->get('/riwayat')->assertRedirect(route('login'));
    }

    public function test_student_is_redirected_to_dashboard_after_login(): void
    {
        $student = User::factory()->student()->create();

        $response = $this->post('/login', [
            'email' => $student->email,
            'password' => 'password',
        ]);

        $response->assertRedirect(route('student.dashboard'));
        $this->assertAuthenticatedAs($student);
    }

    public function test_staff_is_redirected_to_admin_panel_after_login(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->post('/login', [
            'email' => $admin->email,
            'password' => 'password',
        ]);

        $response->assertRedirect('/admin');
        $this->assertAuthenticatedAs($admin);
    }

    public function test_invalid_credentials_are_rejected(): void
    {
        $student = User::factory()->student()->create();

        $this->post('/login', [
            'email' => $student->email,
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_student_can_register_and_is_redirected_to_dashboard(): void
    {
        $response = $this->post('/register', [
            'name' => 'Aisyah Nur',
            'student_id_number' => '2026009999',
            'class_name' => 'Kelas X-A',
            'email' => 'aisyah@sekolah.sch.id',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect(route('student.dashboard'));

        $user = User::where('email', 'aisyah@sekolah.sch.id')->firstOrFail();

        $this->assertAuthenticatedAs($user);
        $this->assertSame(UserRole::Student, $user->role);
        $this->assertSame('2026009999', $user->student_id_number);
        $this->assertSame('Kelas X-A', $user->class_name);
    }

    public function test_registration_ignores_privileged_role_input(): void
    {
        $this->post('/register', [
            'name' => 'Siswa Nakal',
            'student_id_number' => '2026008888',
            'class_name' => 'Kelas XI-B',
            'email' => 'nakal@sekolah.sch.id',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => UserRole::Admin->value,
        ]);

        $user = User::where('email', 'nakal@sekolah.sch.id')->firstOrFail();

        $this->assertSame(UserRole::Student, $user->role);
    }

    public function test_registration_validates_duplicate_identity(): void
    {
        User::factory()->student()->create([
            'student_id_number' => '2026001111',
            'email' => 'lama@sekolah.sch.id',
        ]);

        $this->post('/register', [
            'name' => 'Siswa Baru',
            'student_id_number' => '2026001111',
            'class_name' => 'Kelas X-A',
            'email' => 'lama@sekolah.sch.id',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertSessionHasErrors(['student_id_number', 'email']);

        $this->assertGuest();
    }

    public function test_student_can_logout(): void
    {
        $student = User::factory()->student()->create();

        $this->actingAs($student)
            ->post('/logout')
            ->assertRedirect(route('landing'));

        $this->assertGuest();
    }
}
