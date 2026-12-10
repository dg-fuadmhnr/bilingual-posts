<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $category ? $category->name : __('bilingual-posts::post.resource.plural_label') }}</title>
    <style>
        body { font-family: system-ui, -apple-system, sans-serif; line-height: 1.6; color: #1f2937; max-width: 960px; margin: 2rem auto; padding: 0 1.25rem; }
        .header { display: flex; justify-content: space-between; align-items: baseline; margin-bottom: 2rem; border-bottom: 1px solid #e5e7eb; padding-bottom: 1rem; }
        .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 1.5rem; }
        .card { border: 1px solid #e5e7eb; border-radius: 0.5rem; overflow: hidden; display: flex; flex-direction: column; }
        .card img { width: 100%; height: 180px; object-fit: cover; }
        .card-body { padding: 1rem; flex: 1; }
        .card-title { margin: 0 0 0.5rem; font-size: 1.125rem; }
        .card-title a { color: #111827; text-decoration: none; }
        .card-title a:hover { color: #2563eb; }
        .meta { color: #6b7280; font-size: 0.85rem; margin-bottom: 0.5rem; }
        .badge { background: #f3f4f6; padding: 0.1rem 0.5rem; border-radius: 9999px; font-size: 0.75rem; color: #374151; text-decoration: none; }
        .pagination { margin-top: 2rem; }
    </style>
</head>
<body>
    <div class="header">
        <div>
            <h1>{{ $category ? $category->name : __('bilingual-posts::post.resource.plural_label') }}</h1>
            @if ($category?->description)
                <p>{{ $category->description }}</p>
            @endif
        </div>
        @if ($category && $category->translation())
            @php
                $targetLocale = $category->language === $category::defaultLocale()
                    ? $category::secondaryLocale()
                    : $category::defaultLocale();
                $routeName = $targetLocale === $category::secondaryLocale() ? 'post.category.en' : 'post.category';
            @endphp
            @if (\Illuminate\Support\Facades\Route::has($routeName))
                <a href="{{ route($routeName, ['slug' => $category->translation($targetLocale)->slug]) }}">
                    {{ strtoupper($targetLocale) }}
                </a>
            @endif
        @endif
    </div>

    @if ($posts->isEmpty())
        <p>No posts found.</p>
    @else
        <div class="grid">
            @foreach ($posts as $post)
                <article class="card">
                    @if ($post->featured_image)
                        <a href="{{ $post->getUrl() }}">
                            <img
                                src="{{ \Illuminate\Support\Facades\Storage::disk(config('bilingual-posts.media_disk', 'public'))->url($post->featured_image) }}"
                                alt="{{ $post->title }}"
                            >
                        </a>
                    @endif
                    <div class="card-body">
                        <div class="meta">
                            @if ($post->published_at)
                                {{ $post->published_at->translatedFormat('d M Y') }}
                            @endif
                        </div>
                        <h2 class="card-title">
                            <a href="{{ $post->getUrl() }}">{{ $post->title }}</a>
                        </h2>
                        @if ($post->excerpt)
                            <p>{{ $post->excerpt }}</p>
                        @endif
                        <div>
                            @foreach ($post->categories as $cat)
                                @php
                                    $catRoute = $post->language === $post::secondaryLocale() ? 'post.category.en' : 'post.category';
                                @endphp
                                <a class="badge" href="{{ \Illuminate\Support\Facades\Route::has($catRoute) ? route($catRoute, ['slug' => $cat->slug]) : '#' }}">
                                    {{ $cat->name }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="pagination">
            {{ $posts->links() }}
        </div>
    @endif
</body>
</html>
