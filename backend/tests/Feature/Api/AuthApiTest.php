<?php

namespace Tests\Feature\Api;

use App\Models\User;
use Database\Seeders\LmsDemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthApiTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(LmsDemoSeeder::class);
        $this->user = User::where('username', 'student_ali')->firstOrFail();
    }

    public function test_login_returns_token_and_user_payload(): void
    {
        $response = $this->postJson('/api/login', [
            'username' => $this->user->username,
            'password' => 'password',
        ]);

        $response->assertOk()
            ->assertJsonStructure([
                'token',
                'user' => ['id', 'username', 'first_name', 'last_name'],
            ]);
    }

    public function test_login_rejects_invalid_credentials(): void
    {
        $response = $this->postJson('/api/login', [
            'username' => $this->user->username,
            'password' => 'wrong-password',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['username']);
    }

    public function test_logout_revokes_current_token(): void
    {
        $token = $this->user->createToken('tests');

        $response = $this->withHeader('Authorization', 'Bearer ' . $token->plainTextToken)
            ->postJson('/api/logout');

        $response->assertOk();
        $this->assertDatabaseMissing('personal_access_tokens', [
            'id' => $token->accessToken->id,
        ]);
    }
}

