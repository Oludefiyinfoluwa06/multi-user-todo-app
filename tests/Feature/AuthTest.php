<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_register_and_login()
    {
        $payload = [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ];

        $this->postJson('/api/v1/register', $payload)->assertStatus(201)->assertJsonStructure(['data' => ['user','token']]);

        $this->postJson('/api/v1/login', ['email' => 'test@example.com', 'password' => 'password'])->assertStatus(200)->assertJsonStructure(['data' => ['user','token']]);
    }
}
