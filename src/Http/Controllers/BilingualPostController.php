<?php

namespace DgFuadmhnr\BilingualPosts\Http\Controllers;

use DgFuadmhnr\BilingualCategories\Models\Category;
use DgFuadmhnr\BilingualPosts\Models\Post;
use Illuminate\Routing\Controller;
use Illuminate\View\View;

class BilingualPostController extends Controller
{
    public function index(): View
    {
        return $this->renderIndex(Post::defaultLocale());
    }

    public function indexEn(): View
    {
        return $this->renderIndex(Post::secondaryLocale());
    }

    public function category(string $slug): View
    {
        return $this->renderCategory(Post::defaultLocale(), $slug);
    }

    public function categoryEn(string $slug): View
    {
        return $this->renderCategory(Post::secondaryLocale(), $slug);
    }

    public function show(string $slug): View
    {
        return $this->renderShow(Post::defaultLocale(), $slug);
    }

    public function showEn(string $slug): View
    {
        return $this->renderShow(Post::secondaryLocale(), $slug);
    }

    protected function renderIndex(string $locale): View
    {
        app()->setLocale($locale);

        $postModel = config('bilingual-posts.model', Post::class);

        $posts = $postModel::query()
            ->with(['categories', 'author'])
            ->withTranslation()
            ->forLocale($locale)
            ->published()
            ->latest('published_at')
            ->paginate(12);

        return $this->renderIndexView($posts);
    }

    protected function renderCategory(string $locale, string $slug): View
    {
        app()->setLocale($locale);

        $categoryModel = config('bilingual-categories.model', Category::class);
        $postModel = config('bilingual-posts.model', Post::class);

        $category = $categoryModel::query()
            ->withTranslation()
            ->forLocale($locale)
            ->where('slug', $slug)
            ->firstOrFail();

        $posts = $postModel::query()
            ->with(['categories', 'author'])
            ->withTranslation()
            ->forLocale($locale)
            ->published()
            ->whereHas('categories', fn ($q) => $q->whereKey($category->getKey()))
            ->latest('published_at')
            ->paginate(12);

        return $this->renderIndexView($posts, $category);
    }

    protected function renderShow(string $locale, string $slug): View
    {
        app()->setLocale($locale);

        $postModel = config('bilingual-posts.model', Post::class);

        $post = $postModel::query()
            ->with(['categories', 'author'])
            ->withTranslation()
            ->forLocale($locale)
            ->published()
            ->where('slug', $slug)
            ->firstOrFail();

        return $this->renderPost($post);
    }

    protected function renderIndexView($posts, ?Category $category = null): View
    {
        $view = view()->exists('posts.index')
            ? 'posts.index'
            : 'bilingual-posts::posts.index';

        return view($view, [
            'posts' => $posts,
            'category' => $category,
        ]);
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
