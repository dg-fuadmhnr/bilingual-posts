<?php

use DgFuadmhnr\BilingualCategories\Models\Category;
use DgFuadmhnr\BilingualPosts\BilingualPosts;
use DgFuadmhnr\BilingualPosts\Enums\PostStatus;
use DgFuadmhnr\BilingualPosts\Models\Post;

it('maps translated categories when creating a secondary post translation', function () {
    $catId = Category::create(['name' => 'Berita', 'slug' => 'berita', 'language' => 'id']);
    $catEn = $catId->createSecondaryTranslation();

    $post = Post::create([
        'title' => 'Artikel Pertama',
        'slug' => 'artikel-pertama',
        'language' => 'id',
        'content' => '<p>Konten</p>',
        'status' => PostStatus::Published,
        'published_at' => now()->subMinute(),
    ]);
    $post->categories()->attach($catId->id);

    $postEn = $post->createSecondaryTranslation();

    expect($postEn->language)->toBe('en')
        ->and($postEn->parent_id)->toBe($post->id)
        ->and($postEn->categories->pluck('id')->all())->toBe([$catEn->id]);
});

it('renders blog index, category archive, and post detail using fallback views', function () {
    BilingualPosts::routes();

    $category = Category::create(['name' => 'Berita', 'slug' => 'berita', 'language' => 'id']);
    $post = Post::create([
        'title' => 'Artikel Pertama',
        'slug' => 'artikel-pertama',
        'language' => 'id',
        'content' => '<p>Halo Dunia</p>',
        'status' => PostStatus::Published,
        'published_at' => now()->subMinute(),
    ]);
    $post->categories()->attach($category->id);

    $this->get('/blog')->assertOk()->assertSee('Artikel Pertama');
    $this->get('/blog/category/berita')->assertOk()->assertSee('Artikel Pertama');
    $this->get('/blog/artikel-pertama')->assertOk()->assertSee('Halo Dunia');
});
