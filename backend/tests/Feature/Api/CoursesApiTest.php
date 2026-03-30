<?php

namespace Tests\Feature\Api;

use App\Models\Course;
use App\Models\User;
use Database\Seeders\LmsDemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Arr;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class CoursesApiTest extends TestCase
{
    use RefreshDatabase;

    private User $user;
    private Course $course;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(LmsDemoSeeder::class);
        $this->user = User::where('username', 'student_ali')->firstOrFail();
        $this->course = Course::with('modules')->firstOrFail();
        Sanctum::actingAs($this->user);
    }

    public function test_user_can_list_courses(): void
    {
        $response = $this->getJson('/api/courses');

        $response->assertOk();
        $this->assertGreaterThan(0, count($response->json('data')));
    }

    public function test_user_can_start_course(): void
    {
        $response = $this->postJson("/api/courses/{$this->course->id}/start");

        $response->assertStatus(201)
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'course' => ['id', 'title'],
                    'progress_percent',
                ],
            ]);
    }

    public function test_user_can_view_my_courses(): void
    {
        $this->postJson("/api/courses/{$this->course->id}/start");

        $response = $this->getJson('/api/my-courses');

        $response->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonStructure([
                'data' => [
                    [
                        'id',
                        'course' => ['id', 'title'],
                        'progress_percent',
                    ],
                ],
            ]);
    }

    public function test_user_can_view_course_details_with_modules(): void
    {
        $this->postJson("/api/courses/{$this->course->id}/start");

        $response = $this->getJson("/api/courses/{$this->course->id}");

        $response->assertOk()
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'modules' => [
                        ['id', 'title', 'user_progress'],
                    ],
                ],
            ]);
    }
}

