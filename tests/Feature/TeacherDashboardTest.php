<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TeacherDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_is_redirected_to_student_dashboard(): void
    {
        $student = User::factory()->create(['role' => 'student']);

        $response = $this
            ->actingAs($student)
            ->get('/dashboard');

        $response->assertStatus(200);
        $response->assertSee('Dashboard');
        $response->assertDontSee('Teacher Dashboard');
    }

    public function test_teacher_is_redirected_to_teacher_dashboard(): void
    {
        $teacher = User::factory()->create(['role' => 'teacher']);

        $response = $this
            ->actingAs($teacher)
            ->get('/dashboard');

        $response->assertRedirect(route('teacher.dashboard'));
    }

    public function test_teacher_cannot_access_timer_or_subjects(): void
    {
        $teacher = User::factory()->create(['role' => 'teacher']);

        $this->actingAs($teacher)
            ->get('/timer')
            ->assertRedirect(route('teacher.dashboard'));

        $this->actingAs($teacher)
            ->get('/subjects')
            ->assertRedirect(route('teacher.dashboard'));
    }

    public function test_teacher_dashboard_shows_overview_metrics(): void
    {
        $teacher = User::factory()->create(['role' => 'teacher']);

        // create a couple of students & subjects to generate metrics
        User::factory()->create(['role' => 'student']);
        User::factory()->create(['role' => 'student']);

        \App\Models\Subject::factory()->count(3)->create();

        $response = $this
            ->actingAs($teacher)
            ->get(route('teacher.dashboard'));

        $response->assertStatus(200);
        $response->assertSee('Students');
        $response->assertSee('Subjects (all)');
    }
}
