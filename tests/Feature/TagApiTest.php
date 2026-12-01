<?php

use App\Models\Tag;

test('tags api returns the expected structure', function () {
    $response = $this->getJson('/api/tags');

    $response->assertOk()
        ->assertJsonStructure([
            'data' => [
                '*' => [
                    'id',
                    'name',
                    'slug',
                    'posts_count',
                ],
            ],
        ]);
});

test('posts api filters posts by tag slug', function () {
    $tag = Tag::factory()->create();

    $postWithTag = \App\Models\Post::factory()
        ->published()
        ->create();

    $postWithoutTag = \App\Models\Post::factory()
        ->published()
        ->create();

    $postWithTag->tags()->attach($tag);

    $response = $this->getJson('/api/posts?tag=' . $tag->slug);

    $response->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.id', $postWithTag->id);
});

test('unknown tag returns 404', function () {
    $response = $this->getJson('/api/tags/999999');

    $response->assertNotFound();
});