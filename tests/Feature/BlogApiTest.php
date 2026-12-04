<?php

use App\Models\Blog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Passport\Passport;

uses(RefreshDatabase::class);

test('a guest can list and view blogs', function (): void {
    $user = User::factory()->create();
    $blog = Blog::create([
        'title' => 'Public Article',
        'content' => 'Public content',
        'user_id' => $user->id,
    ]);

    $this->getJson('/api/blogs')
        ->assertOk()
        ->assertJsonFragment(['title' => 'Public Article']);

    $this->getJson("/api/blogs/{$blog->id}")
        ->assertOk()
        ->assertJsonPath('data.title', 'Public Article');
});

test('an authenticated user can create a blog', function (): void {
    $user = User::factory()->create();
    Passport::actingAs($user);

    $this->postJson('/api/blogs', [
        'title' => 'My Article',
        'content' => 'Article content',
    ])
        ->assertCreated()
        ->assertJsonPath('data.title', 'My Article');

    $this->assertDatabaseHas('blogs', [
        'title' => 'My Article',
        'user_id' => $user->id,
    ]);
});

test('blog creation validates title', function (): void {
    Passport::actingAs(User::factory()->create());

    $this->postJson('/api/blogs', [
        'title' => '',
        'content' => 'Article content',
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['title']);
});

test('only the owner can update or delete a blog', function (): void {
    $owner = User::factory()->create();
    $otherUser = User::factory()->create();
    $blog = Blog::create([
        'title' => 'Original',
        'content' => 'Original content',
        'user_id' => $owner->id,
    ]);

    Passport::actingAs($otherUser);

    $this->putJson("/api/blogs/{$blog->id}", [
        'title' => 'Unauthorized',
    ])
        ->assertForbidden();

    $this->deleteJson("/api/blogs/{$blog->id}")
        ->assertForbidden();

    Passport::actingAs($owner);

    $this->patchJson("/api/blogs/{$blog->id}", [
        'title' => 'Updated',
    ])
        ->assertOk()
        ->assertJsonPath('data.title', 'Updated');

    $this->deleteJson("/api/blogs/{$blog->id}")
        ->assertOk();

    $this->assertDatabaseMissing('blogs', ['id' => $blog->id]);
});

test('unauthenticated users cannot create blogs', function (): void {
    $this->postJson('/api/blogs', [
        'title' => 'Unauthorized',
        'content' => 'Content',
    ])
        ->assertUnauthorized();
});

test('example', function () {
    $response = $this->get('/');

    $response->assertStatus(200);
});
