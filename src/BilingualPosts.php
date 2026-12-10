<?php

namespace DgFuadmhnr\BilingualPosts;

use DgFuadmhnr\BilingualPosts\Http\Controllers\BilingualPostController;
use DgFuadmhnr\BilingualPosts\Models\Post;
use Illuminate\Support\Facades\Route;

class BilingualPosts
{
    public static function routes(?string $controller = null, ?string $prefix = null): void
    {
        $controller ??= BilingualPostController::class;
        $prefix = trim($prefix ?? (string) config('bilingual-posts.url_prefix', 'blog'), '/');
        $secondaryLocale = Post::secondaryLocale();

        Route::get('/'.$prefix.'/{slug}', [$controller, 'show'])->name('post.show');

        Route::prefix($secondaryLocale)->group(function () use ($controller, $prefix): void {
            Route::get('/'.$prefix.'/{slug}', [$controller, 'showEn'])->name('post.en');
        });
    }
}
