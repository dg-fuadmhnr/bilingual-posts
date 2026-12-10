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

        Route::prefix($prefix)->group(function () use ($controller): void {
            Route::get('/', [$controller, 'index'])->name('post.index');
            Route::get('/category/{slug}', [$controller, 'category'])->name('post.category');
            Route::get('/{slug}', [$controller, 'show'])->name('post.show');
        });

        Route::prefix($secondaryLocale.'/'.$prefix)->group(function () use ($controller): void {
            Route::get('/', [$controller, 'indexEn'])->name('post.index.en');
            Route::get('/category/{slug}', [$controller, 'categoryEn'])->name('post.category.en');
            Route::get('/{slug}', [$controller, 'showEn'])->name('post.en');
        });
    }
}
