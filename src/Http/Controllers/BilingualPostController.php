<?php

namespace DgFuadmhnr\BilingualPosts\Http\Controllers;

use DgFuadmhnr\BilingualPosts\Models\Post;
use Illuminate\Routing\Controller;
use Illuminate\View\View;

class BilingualPostController extends Controller
{
    public function show(string $slug): View
    {
        $locale = Post::defaultLocale();
        app()->setLocale($locale);

        $post = Post::query()
            ->with(['categories', 'author'])
            ->withTranslation()
            ->forLocale($locale)
            ->published()
            ->where('slug', $slug)
            ->firstOrFail();

        return $this->renderPost($post);
    }

    public function showEn(string $slug): View
    {
        $locale = Post::secondaryLocale();
        app()->setLocale($locale);

        $post = Post::query()
            ->with(['categories', 'author'])
            ->withTranslation()
            ->forLocale($locale)
            ->published()
            ->where('slug', $slug)
            ->firstOrFail();

        return $this->renderPost($post);
    }

    protected function renderPost(Post $post): View
    {
        $view = view()->exists('posts.show')
            ? 'posts.show'
            : 'bilingual-posts::posts.show';

        return view($view, [
            'post' => $post,
        ]);
    }
}
