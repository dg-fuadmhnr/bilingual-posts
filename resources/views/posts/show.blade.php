<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $post->meta_title ?: $post->title }}</title>
    @if ($post->meta_description)
        <meta name="description" content="{{ $post->meta_description }}">
    @endif
    @if ($post->meta_keywords)
        <meta name="keywords" content="{{ $post->meta_keywords }}">
    @endif
    @if ($post->canonical_url)
        <link rel="canonical" href="{{ $post->canonical_url }}">
    @endif
    <style>
        body { font-family: system-ui, -apple-system, sans-serif; line-height: 1.7; color: #1f2937; max-width: 780px; margin: 2rem auto; padding: 0 1.25rem; }
        .meta { color: #6b7280; font-size: 0.9rem; margin-bottom: 1.5rem; display: flex; gap: 1rem; flex-wrap: wrap; align-items: center; }
        .badge { background: #f3f4f6; padding: 0.15rem 0.6rem; border-radius: 9999px; font-size: 0.8rem; color: #374151; }
        .featured { width: 100%; max-height: 420px; object-fit: cover; border-radius: 0.5rem; margin-bottom: 1.5rem; }
        .lang-switch { margin-left: auto; }
        .lang-switch a { color: #2563eb; text-decoration: none; font-weight: 500; }
        .content img { max-width: 100%; height: auto; }
    </style>
</head>
<body>
    <article>
        <div class="meta">
            @if ($post->published_at)
                <time datetime="{{ $post->published_at->toIso8601String() }}">
                    {{ $post->published_at->translatedFormat('d M Y') }}
                </time>
            @endif

            @if ($post->author)
                <span>{{ $post->author->name }}</span>
            @endif

            @foreach ($post->categories as $category)
                <span class="badge">{{ $category->name }}</span>
            @endforeach

            @php
                $targetLocale = $post->language === $post::defaultLocale()
                    ? $post::secondaryLocale()
                    : $post::defaultLocale();
                $translationUrl = $post->getTranslationUrl($targetLocale);
            @endphp

            @if ($translationUrl)
                <span class="lang-switch">
                    <a href="{{ $translationUrl }}">{{ strtoupper($targetLocale) }}</a>
                </span>
            @endif
        </div>

        <h1>{{ $post->title }}</h1>

        @if ($post->featured_image)
            <img
                class="featured"
                src="{{ \Illuminate\Support\Facades\Storage::disk(config('bilingual-posts.media_disk', 'public'))->url($post->featured_image) }}"
                alt="{{ $post->title }}"
            >
        @endif

        <div class="content">
            {!! $post->content !!}
        </div>
    </article>
</body>
</html>
