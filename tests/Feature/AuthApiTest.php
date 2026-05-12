<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_register_with_valid_data(): void
    {
        $this->postJson('/api/register', [
            'name' => 'PSTORE Customer',
            'email' => 'customer@example.com',
            'password' => 'password123',
        ])
            ->assertCreated()
            ->assertJsonPath('message', 'Account created successfully.')
            ->assertJsonPath('user.email', 'customer@example.com')
            ->assertJsonMissing(['password']);

        $this->assertDatabaseHas('users', [
            'email' => 'customer@example.com',
        ]);
    }

    public function test_register_validates_unique_email_and_password_length(): void
    {
        User::factory()->create([
            'email' => 'taken@example.com',
        ]);

        $this->postJson('/api/register', [
            'name' => 'PSTORE Customer',
            'email' => 'taken@example.com',
            'password' => 'short',
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['email', 'password']);
    }

    public function test_user_can_login_and_receive_jwt_token(): void
    {
        User::factory()->create([
            'email' => 'customer@example.com',
            'password' => Hash::make('password123'),
        ]);

        $response = $this->postJson('/api/login', [
            'email' => 'customer@example.com',
            'password' => 'password123',
        ])
            ->assertOk()
            ->assertJsonPath('message', 'Logged in successfully.')
            ->assertJsonPath('token_type', 'Bearer')
            ->assertJsonPath('user.email', 'customer@example.com');

        $token = $response->json('token');

        $this->assertIsString($token);
        $this->assertCount(3, explode('.', $token));
    }

    public function test_login_rejects_invalid_credentials(): void
    {
        User::factory()->create([
            'email' => 'customer@example.com',
            'password' => Hash::make('password123'),
        ]);

        $this->postJson('/api/login', [
            'email' => 'customer@example.com',
            'password' => 'wrong-password',
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('email');
    }
}
