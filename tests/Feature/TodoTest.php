<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Todo;

class TodoTest extends TestCase
{
    use RefreshDatabase;

    protected function createUserAndToken()
    {
        $user = User::factory()->create(['password' => 'password']);
        $token = $user->createToken('test')->plainTextToken;
        return [$user, $token];
    }

    public function test_todo_crud()
    {
        [$user, $token] = $this->createUserAndToken();

        $headers = ['Authorization' => "Bearer $token"];

        $create = $this->postJson('/api/v1/todos', ['title' => 'Buy milk'], $headers)->assertStatus(201)->json('data');

        $this->getJson('/api/v1/todos/'.$create['id'], $headers)->assertStatus(200);

        $this->patchJson('/api/v1/todos/'.$create['id'], ['title' => 'Buy bread'], $headers)->assertStatus(200)->assertJsonPath('data.title','Buy bread');

        $this->postJson('/api/v1/todos/'.$create['id'].'/complete', [], $headers)->assertStatus(200)->assertJsonPath('data.status','completed');

        $this->deleteJson('/api/v1/todos/'.$create['id'], $headers)->assertStatus(204);
    }
}
