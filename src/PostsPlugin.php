<?php

namespace DgFuadmhnr\BilingualPosts;

use Closure;
use DgFuadmhnr\BilingualPosts\Filament\Resources\Posts\PostResource;
use Filament\Contracts\Plugin;
use Filament\Panel;
use Illuminate\Database\Eloquent\Builder;

class PostsPlugin implements Plugin
{
    protected ?string $navigationGroup = null;

    protected ?int $navigationSort = null;

    protected ?string $navigationIcon = null;

    protected ?Closure $modifyQueryUsing = null;

    protected ?Closure $previewUrlUsing = null;

    public static function make(): static
    {
        return app(static::class);
    }

    public static function get(): static
    {
        /** @var static $plugin */
        $plugin = filament(app(static::class)->getId());

        return $plugin;
    }

    public function getId(): string
    {
        return 'bilingual-posts';
    }

    public function navigationGroup(?string $group): static
    {
        $this->navigationGroup = $group;

        return $this;
    }

    public function getNavigationGroup(): ?string
    {
        return $this->navigationGroup ?? config('bilingual-posts.navigation.group', 'Content');
    }

    public function navigationSort(?int $sort): static
    {
        $this->navigationSort = $sort;

        return $this;
    }

    public function getNavigationSort(): ?int
    {
        return $this->navigationSort ?? config('bilingual-posts.navigation.sort', 3);
    }

    public function navigationIcon(?string $icon): static
    {
        $this->navigationIcon = $icon;

        return $this;
    }

    public function getNavigationIcon(): ?string
    {
        return $this->navigationIcon ?? config('bilingual-posts.navigation.icon');
    }

    public function modifyQueryUsing(?Closure $callback): static
    {
        $this->modifyQueryUsing = $callback;

        return $this;
    }

    public function applyQueryModifier(Builder $query): Builder
    {
        if ($this->modifyQueryUsing instanceof Closure) {
            return ($this->modifyQueryUsing)($query) ?? $query;
        }

        return $query;
    }

    public function previewUrlUsing(?Closure $callback): static
    {
        $this->previewUrlUsing = $callback;

        return $this;
    }

    public function getPreviewUrlCallback(): ?Closure
    {
        return $this->previewUrlUsing;
    }

    public function register(Panel $panel): void
    {
        $panel->resources([
            PostResource::class,
        ]);
    }

    public function boot(Panel $panel): void
    {
        //
    }
}
