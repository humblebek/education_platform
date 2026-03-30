<?php

namespace Tests\Feature\Api;

use App\Models\Course;
use App\Models\Module;
use App\Models\User;
use Database\Seeders\LmsDemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ModulesApiTest extends TestCase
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

    public function test_user_can_list_modules_for_course(): void
    {
        $response = $this->getJson("/api/courses/{$this->course->id}/modules");

        $response->assertOk()->assertJsonCount(10, 'data');
    }

    public function test_user_can_view_single_module(): void
    {
        $response = $this->getJson("/api/modules/{$this->module->id}");

        $response->assertOk()
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'materials',
                    'tests',
                    'user_progress',
                ],
            ]);
    }

    public function test_user_can_list_module_materials(): void
    {
        $response = $this->getJson("/api/modules/{$this->module->id}/materials");

        $response->assertOk()->assertJsonCount(2, 'data');
    }
}

