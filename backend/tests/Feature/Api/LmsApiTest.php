<?php

namespace Tests\Feature\Api;

use App\Models\Course;
use App\Models\Module;
use App\Models\User;
use Database\Seeders\LmsDemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Arr;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class LmsApiTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(LmsDemoSeeder::class);
        $this->user = User::where('username', 'student_ali')->firstOrFail();
    }

    public function test_login_returns_token_and_user(): void
    {
        $response = $this->postJson('/api/login', [
            'username' => 'student_ali',
            'password' => 'password',
        ]);

        $response->assertOk()
            ->assertJsonStructure([
                'token',
                'user' => ['id', 'username', 'first_name', 'last_name'],
            ]);
    }

    public function test_authenticated_user_can_view_and_start_courses(): void
    {
        Sanctum::actingAs($this->user);

        $coursesResponse = $this->getJson('/api/courses');
        $coursesResponse->assertOk();
        $courseId = Arr::get($coursesResponse->json('data.0'), 'id') ?? Course::first()->id;

        $startResponse = $this->postJson("/api/courses/{$courseId}/start");
        $startResponse->assertStatus(201)
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'course' => ['id', 'title'],
                ],
            ]);

        $myCourses = $this->getJson('/api/my-courses');
        $myCourses->assertOk()->assertJsonCount(1, 'data');
    }

    public function test_user_can_list_modules_and_materials(): void
    {
        Sanctum::actingAs($this->user);

        $course = Course::first();
        $this->postJson("/api/courses/{$course->id}/start");

        $modulesResponse = $this->getJson("/api/courses/{$course->id}/modules");
        $modulesResponse->assertOk()->assertJsonCount(10, 'data');

        $moduleId = Arr::get($modulesResponse->json('data.0'), 'id');
        $moduleResponse = $this->getJson("/api/modules/{$moduleId}");
        $moduleResponse->assertOk()
            ->assertJsonStructure([
                'data' => [
                    'id', 'title',
                    'materials',
                    'tests',
                ],
            ]);

        $materialsResponse = $this->getJson("/api/modules/{$moduleId}/materials");
        $materialsResponse->assertOk()->assertJsonCount(2, 'data');
    }

    public function test_user_can_submit_test_and_view_result(): void
    {
        Sanctum::actingAs($this->user);

        $course = Course::with('modules.tests.answers')->first();
        $this->postJson("/api/courses/{$course->id}/start");

        /** @var Module $module */
        $module = $course->modules->sortBy('order')->first();
        $module = Module::with('tests.answers', 'course.modules')->findOrFail($module->id);

        $answers = [];
        foreach ($module->tests as $test) {
            $answers[$test->id] = $test->answers->first()->id;
        }

        $submit = $this->postJson("/api/modules/{$module->id}/submit-test", [
            'answers' => $answers,
        ]);

        $submit->assertOk()->assertJsonStructure([
            'score', 'correct', 'total', 'passed', 'pass_threshold',
        ]);

        $result = $this->getJson("/api/modules/{$module->id}/result");
        $result->assertOk()->assertJsonStructure([
            'data' => ['status', 'score', 'attempts'],
        ]);
    }
}

