<?php

use App\Models\Blog;
use App\Models\User;
use App\Policies\BlogPolicy;

test('only the blog owner can update or delete it', function (): void {
    $owner = new User;
    $owner->id = 10;

    $otherUser = new User;
    $otherUser->id = 20;

    $blog = new Blog(['title' => 'Test', 'content' => 'Content']);
    $blog->user_id = 10;

    $policy = new BlogPolicy;

    expect($policy->update($owner, $blog))->toBeTrue()
        ->and($policy->delete($owner, $blog))->toBeTrue()
        ->and($policy->update($otherUser, $blog))->toBeFalse()
        ->and($policy->delete($otherUser, $blog))->toBeFalse();
});

test('example', function () {
    expect(true)->toBeTrue();
});
