<?php

namespace DgFuadmhnr\BilingualPosts\Models;

use DgFuadmhnr\BilingualCategories\Models\Category;
use DgFuadmhnr\BilingualCore\Concerns\HasOptionalActivityLog;
use DgFuadmhnr\BilingualCore\Concerns\HasParentChildTranslations;
use DgFuadmhnr\BilingualPosts\Enums\PostStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\Route;

class Post extends Model
{
    use HasOptionalActivityLog;
    use HasParentChildTranslations;

    protected $fillable = [
        'title',
        'slug',
        'language',
        'parent_id',
        'excerpt',
        'featured_image',
        'content',
        'status',
        'published_at',
        'author_id',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'canonical_url',
    ];

    protected $casts = [
        'published_at' => 'datetime',
        'status' => PostStatus::class,
    ];

    public function getTable(): string
    {
        return config('bilingual-posts.table_name', parent::getTable());
    }

    public function author(): BelongsTo
    {
        $userModel = config('bilingual-core.user_model', 'App\\Models\\User');

        return $this->belongsTo($userModel, 'author_id');
    }

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(
            config('bilingual-categories.model', Category::class),
            config('bilingual-posts.pivot_table_name', 'category_post')
        )->withTimestamps();
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query
            ->where('status', PostStatus::Published->value)
            ->where(function (Builder $q): void {
                $q->whereNull('published_at')
                    ->orWhere('published_at', '<=', now());
            });
    }

    public function isParentPost(): bool
    {
        return $this->isParentRecord();
    }

    public function isChildPost(): bool
    {
        return $this->isChildRecord();
    }

    public function createSecondaryTranslation(?int $authorId = null): static
    {
        $secondaryLocale = static::secondaryLocale();

        $secondaryPost = static::create([
            'title' => $this->title.' ('.strtoupper($secondaryLocale).')',
            'slug' => $this->generateUniqueTranslationSlug($secondaryLocale),
            'language' => $secondaryLocale,
            'parent_id' => $this->id,
            'excerpt' => $this->excerpt,
            'featured_image' => $this->featured_image,
            'content' => $this->content,
            'status' => PostStatus::Draft,
            'published_at' => $this->published_at,
            'author_id' => $authorId ?? auth()->id(),
            'meta_title' => $this->meta_title,
            'meta_description' => $this->meta_description,
            'meta_keywords' => $this->meta_keywords,
            'canonical_url' => $this->canonical_url,
        ]);

        $translatedCategoryIds = $this->categories()
            ->with('children')
            ->get()
            ->map(fn (Category $category) => $category->translation($secondaryLocale))
            ->filter()
            ->pluck('id')
            ->all();

        if (! empty($translatedCategoryIds)) {
            $secondaryPost->categories()->sync($translatedCategoryIds);
        }

        return $secondaryPost;
    }

    public function getUrl(): string
    {
        return static::buildUrlFor($this->slug, $this->language);
    }

    public static function buildUrlFor(string $slug, ?string $language = null): string
    {
        $language ??= static::defaultLocale();
        $isSecondary = $language === static::secondaryLocale();

        $routeName = $isSecondary ? 'post.en' : 'post.show';

        if (Route::has($routeName)) {
            return route($routeName, ['slug' => $slug]);
        }

        $baseUrl = rtrim((string) config('app.url'), '/');
        $prefix = trim((string) config('bilingual-posts.url_prefix', 'blog'), '/');

        if ($isSecondary) {
            return $baseUrl.'/'.$language.'/'.$prefix.'/'.$slug;
        }

        return $baseUrl.'/'.$prefix.'/'.$slug;
    }

    public function getTranslationUrl(?string $locale = null): ?string
    {
        return $this->translation($locale)?->getUrl();
    }
}
