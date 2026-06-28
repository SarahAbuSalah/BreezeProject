<?php

use App\Models\Blog;
use App\Models\Category;

it('supports full CRUD for blogs through the api', function () {
    $category = Category::factory()->create();

    $listResponse = $this->getJson('/api/blogs');
    $listResponse->assertStatus(200)
        ->assertJsonStructure([
            'success',
            'message',
            'data' => [
                'data' => []
            ],
        ]);

    $createResponse = $this->postJson('/api/blogs', [
        'title' => 'My First Blog',
        'content' => 'This is the blog content.',
        'category_id' => $category->id,
    ]);

    $createResponse->assertStatus(201)
        ->assertJsonPath('success', true)
        ->assertJsonPath('data.title', 'My First Blog');

    $blog = Blog::where('title', 'My First Blog')->firstOrFail();

    $showResponse = $this->getJson('/api/blogs/' . $blog->id);
    $showResponse->assertStatus(200)
        ->assertJsonPath('data.id', $blog->id);

    $updateResponse = $this->patchJson('/api/blogs/' . $blog->id, [
        'title' => 'Updated Blog Title',
        'content' => 'Updated content.',
        'category_id' => $category->id,
    ]);

    $updateResponse->assertStatus(200)
        ->assertJsonPath('data.title', 'Updated Blog Title');

    $deleteResponse = $this->deleteJson('/api/blogs/' . $blog->id);
    $deleteResponse->assertStatus(200)
        ->assertJsonPath('success', true);
});
