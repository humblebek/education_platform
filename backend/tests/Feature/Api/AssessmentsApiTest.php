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

class AssessmentsApiTest extends TestCase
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
        $this->course = Course::with('modules.tests.answers')->firstOrFail();
        $this->module = $this->course->modules->sortBy('order')->first();

        Sanctum::actingAs($this->user);
        $this->postJson("/api/courses/{$this->course->id}/start");
    }

    public function test_user_can_view_module_tests(): void
    {
        $response = $this->getJson("/api/modules/{$this->module->id}/tests");

        $response->assertOk()
            ->assertJsonStructure([
                'data' => [
                    'tests' => [
                        [
                            'id',
                            'answers',
                        ],
                    ],
                ],
            ]);
    }

    public function test_user_can_submit_test_and_view_result(): void
    {
        $answers = [];
        foreach ($this->module->tests as $test) {
            $answers[$test->id] = $test->answers->first()->id;
        }

        $submitResponse = $this->postJson("/api/modules/{$this->module->id}/submit-test", [
            'answers' => $answers,
        ]);

        $submitResponse->assertOk()
            ->assertJsonStructure([
                'score',
                'correct',
                'total',
                'passed',
                'pass_threshold',
            ]);

        $resultResponse = $this->getJson("/api/modules/{$this->module->id}/result");

        $resultResponse->assertOk()
            ->assertJsonStructure([
                'data' => [
                    'status',
                    'score',
                    'attempts',
                ],
            ]);
    }
}

