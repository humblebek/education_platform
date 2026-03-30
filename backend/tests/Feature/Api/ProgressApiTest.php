<?php

namespace Tests\Feature\Api;

use App\Enums\ModuleProgressStatus;
use App\Models\Course;
use App\Models\Module;
use App\Models\User;
use Database\Seeders\LmsDemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ProgressApiTest extends TestCase
{
    use RefreshDatabase;

    private User $user;
    private Course $course;
    private Module $module;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(LmsDemoSeeder::class);
        $this->user = User::where('username', 'student_ali')->firstOrFail();
        $this->course = Course::with('modules')->firstOrFail();
        $this->module = $this->course->modules->sortBy('order')->first();

        Sanctum::actingAs($this->user);
        $this->postJson("/api/courses/{$this->course->id}/start");
    }

    public function test_user_can_view_course_progress(): void
    {
        $response = $this->getJson("/api/courses/{$this->course->id}/progress");

        $response->assertOk()
            ->assertJsonFragment([
                'status' => 'started',
                'progress_percent' => 0,
            ]);
    }

    public function test_user_can_view_module_progress(): void
    {
        $response = $this->getJson("/api/modules/{$this->module->id}/progress");

        $response->assertOk()
            ->assertJsonFragment([
                'status' => ModuleProgressStatus::InProgress->value,
            ]);
    }
}

