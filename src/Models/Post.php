<?php

namespace DgFuadmhnr\BilingualPosts\Models;

use DgFuadmhnr\BilingualCategories\Models\Category;
use DgFuadmhnr\BilingualCore\Concerns\HasOptionalActivityLog;
use DgFuadmhnr\BilingualCore\Concerns\HasParentChildTranslations;
use DgFuadmhnr\BilingualPosts\Enums\PostStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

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
            Category::class,
            config('bilingual-posts.pivot_table_name', 'category_post')
        )->withTimestamps();
    }

    public function isParentPost(): bool
    {
        return $this->isParentRecord();
    }

    public function isChildPost(): bool
    {
        return $this->isChildRecord();
    }

    public function getUrl(): string
    {
        $baseUrl = rtrim((string) config('app.url'), '/');
        $prefix = trim((string) config('bilingual-posts.url_prefix', 'blog'), '/');

        if ($this->language === static::secondaryLocale()) {
            return $baseUrl.'/'.$this->language.'/'.$prefix.'/'.$this->slug;
        }

        return $baseUrl.'/'.$prefix.'/'.$this->slug;
    }
}
