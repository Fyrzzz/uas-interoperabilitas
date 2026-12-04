<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Passport\ClientRepository;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    app(ClientRepository::class)->createPersonalAccessGrantClient('Testing Personal Access');
});

test('a user can register and receive an access token', function (): void {
    $response = $this->postJson('/api/register', [
        'name' => 'Ada Lovelace',
        'email' => 'ada@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ]);

    $response
        ->assertCreated()
        ->assertJsonPath('token_type', 'Bearer')
        ->assertJsonStructure(['access_token', 'user', 'message']);

    $this->assertDatabaseHas('users', [
        'name' => 'Ada Lovelace',
        'email' => 'ada@example.com',
    ]);
});

test('registration validates required and duplicate fields', function (): void {
    User::factory()->create(['email' => 'used@example.com']);

    $this->postJson('/api/register', [
        'name' => '',
        'email' => 'used@example.com',
        'password' => 'short',
        'password_confirmation' => 'different',
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['name', 'email', 'password']);
});

test('a user can login and logout', function (): void {
    $user = User::factory()->create([
        'email' => 'login@example.com',
        'password' => 'password123',
    ]);

    $login = $this->postJson('/api/login', [
        'email' => 'login@example.com',
        'password' => 'password123',
    ]);

    $login
        ->assertOk()
        ->assertJsonStructure(['access_token', 'token_type', 'user']);

    $token = $login->json('access_token');

    $this->withToken($token)
        ->getJson('/api/user')
        ->assertOk()
        ->assertJsonPath('user.email', 'login@example.com');

    $this->withToken($token)
        ->postJson('/api/logout')
        ->assertOk()
        ->assertJsonPath('message', 'Logout successful');
});

test('login rejects invalid credentials', function (): void {
    User::factory()->create([
        'email' => 'valid@example.com',
        'password' => 'password123',
    ]);

    $this->postJson('/api/login', [
        'email' => 'valid@example.com',
        'password' => 'wrong-password',
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['email']);
});

test('example', function () {
    $response = $this->get('/');

    $response->assertStatus(200);
});
