<?php

use App\Models\Post;
use Illuminate\Support\Str;

test('home page shows newest posts with truncated body excerpts', function () {
    Post::factory()->create([
        'title' => 'Older post',
        'body' => 'Older post body.',
        'created_at' => now()->subDay(),
    ]);

    $latestBody = str_repeat('Latest post body. ', 20);

    Post::factory()->create([
        'title' => 'Newest post',
        'body' => $latestBody,
        'created_at' => now(),
    ]);

    $response = $this->get('/');

    $response
        ->assertOk()
        ->assertSeeInOrder(['Newest post', 'Older post'])
        ->assertSee('card-title', false)
        ->assertSee(Str::limit($latestBody, 150))
        ->assertDontSee($latestBody);
});

test('home page paginates posts into 12 per page', function () {
    Post::factory(13)->create();

    $this->get('/')
        ->assertOk()
        ->assertViewHas('posts', fn ($posts) => $posts->count() === 12)
        ->assertSee('page=2', false);

    $this->get('/?page=2')
        ->assertOk()
        ->assertViewHas('posts', fn ($posts) => $posts->count() === 1);
});
