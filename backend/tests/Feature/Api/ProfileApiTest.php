<?php

namespace Tests\Feature\Api;

use App\Models\User;
use Database\Seeders\LmsDemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ProfileApiTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(LmsDemoSeeder::class);
        $this->user = User::where('username', 'student_ali')->firstOrFail();
        Sanctum::actingAs($this->user);
    }

    public function test_user_can_view_profile(): void
    {
        $response = $this->getJson('/api/profile');

        $response->assertOk()
            ->assertJsonFragment([
                'username' => $this->user->username,
                'email' => $this->user->email,
            ]);
    }

    public function test_user_can_update_profile_fields(): void
    {
        $payload = [
            'first_name' => 'Ali Updated',
            'last_name' => 'Karimov',
            'group' => 'Guruh 99',
        ];

        $response = $this->putJson('/api/profile', $payload);

        $response->assertOk()
            ->assertJsonFragment($payload);

        $this->assertDatabaseHas('users', [
            'id' => $this->user->id,
            'first_name' => 'Ali Updated',
            'group' => 'Guruh 99',
        ]);
    }
}

