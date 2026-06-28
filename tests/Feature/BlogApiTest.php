<?php

use App\Models\Blog;
use App\Models\Category;
use function Pest\Laravel\getJson;
use function Pest\Laravel\postJson;
use function Pest\Laravel\patchJson;
use function Pest\Laravel\deleteJson;

it('supports full CRUD for blogs through the api', function () {
    $category = Category::factory()->create();

    $listResponse = getJson('/api/blogs');
    $listResponse->assertStatus(200)
        ->assertJsonStructure([
            'success',
            'message',
            'data' => [
                'current_page',
                'data' => [],
                'first_page_url',
                'from',
                'last_page',
            ],
        ]);

    $createResponse = postJson('/api/blogs', [
        'title' => 'My First Blog',
        'content' => 'This is the blog content.',
        'category_id' => $category->id,
    ]);

    $createResponse->assertStatus(201)
        ->assertJsonPath('success', true)
        ->assertJsonPath('data.title', 'My First Blog');

    $blog = Blog::where('title', 'My First Blog')->firstOrFail();

    $showResponse = getJson('/api/blogs/' . $blog->id);
    $showResponse->assertStatus(200)
        ->assertJsonPath('success', true)
        ->assertJsonPath('data.id', $blog->id);

    $updateResponse = patchJson('/api/blogs/' . $blog->id, [
        'title' => 'Updated Blog Title',
        'content' => 'Updated content.',
        'category_id' => $category->id,
    ]);

    $updateResponse->assertStatus(200)
        ->assertJsonPath('success', true)
        ->assertJsonPath('data.title', 'Updated Blog Title');

    $deleteResponse = deleteJson('/api/blogs/' . $blog->id);
    $deleteResponse->assertStatus(200)
        ->assertJsonPath('success', true)
        ->assertJsonPath('message', 'Blog deleted successfully.');
});
