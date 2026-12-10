<?php

namespace DgFuadmhnr\BilingualPosts\Filament\Resources\Posts\Schemas;

use DgFuadmhnr\BilingualCategories\Models\Category;
use DgFuadmhnr\BilingualPosts\Enums\PostStatus;
use DgFuadmhnr\BilingualPosts\Filament\Resources\Posts\PostResource;
use DgFuadmhnr\BilingualPosts\Models\Post;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PostForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components(static::schema());
    }

    public static function schema(): array
    {
        return [
            Grid::make(3)
                ->schema([
                    Group::make()
                        ->schema([
                            static::buildPostContentSection(),
                            static::buildSeoMetaTagsSection(),
                        ])
                        ->columnSpan(2),
                    Group::make()
                        ->schema([
                            static::buildPostInfoSection(),
                            static::buildCategorySection(),
                            static::buildPublishSection(),
                            static::buildFeaturedImageSection(),
                        ])
                        ->columnSpan(1),
                ])
                ->columnSpanFull(),
        ];
    }

    protected static function buildPostContentSection(): Section
    {
        return Section::make(__('bilingual-posts::post.sections.content.title'))
            ->schema([
                TextInput::make('title')
                    ->label(__('bilingual-posts::post.fields.title'))
                    ->required()
                    ->maxLength(255)
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn (Set $set, ?string $state) => $set('slug', Str::slug($state ?? ''))),

                TextInput::make('slug')
                    ->label(__('bilingual-posts::post.fields.slug'))
                    ->required()
                    ->rules([
                        function (Get $get, $livewire) {
                            $language = static::resolvePostLanguage($livewire->record, $get('language'));

                            return Rule::unique(Post::class, 'slug')
                                ->where('language', $language)
                                ->ignore($livewire->record?->id);
                        },
                    ])
                    ->maxLength(255)
                    ->live(onBlur: true),

                TextEntry::make('post_url')
                    ->label(__('bilingual-posts::post.fields.post_url'))
                    ->state(fn ($record, Get $get) => static::generatePostUrlPreview($record, $get))
                    ->html()
                    ->live(),

                Textarea::make('excerpt')
                    ->label(__('bilingual-posts::post.fields.excerpt'))
                    ->rows(3),

                RichEditor::make('content')
                    ->label(__('bilingual-posts::post.fields.content'))
                    ->required()
                    ->columnSpanFull(),
            ])
            ->collapsible()
            ->description(__('bilingual-posts::post.sections.content.description'))
            ->icon(Heroicon::DocumentText);
    }

    protected static function buildFeaturedImageSection(): Section
    {
        return Section::make(__('bilingual-posts::post.sections.featured_image.title'))
            ->schema([
                FileUpload::make('featured_image')
                    ->label(__('bilingual-posts::post.fields.featured_image'))
                    ->image()
                    ->disk(config('bilingual-posts.media_disk', 'public'))
                    ->directory(config('bilingual-posts.media_directory', 'posts')),
            ])
            ->collapsible()
            ->description(__('bilingual-posts::post.sections.featured_image.description'))
            ->icon(Heroicon::Photo);
    }

    protected static function buildCategorySection(): Section
    {
        $defaultLocale = Post::defaultLocale();
        $secondaryLocale = Post::secondaryLocale();

        return Section::make(__('bilingual-posts::post.sections.category.title'))
            ->schema([
                Hidden::make('language')
                    ->default($defaultLocale),

                Select::make('categories')
                    ->label(__('bilingual-posts::post.fields.categories'))
                    ->relationship(
                        'categories',
                        'name',
                        function (Builder $query, ?Post $record) use ($defaultLocale) {
                            $language = static::resolvePostLanguage($record, null);

                            $query->where('language', $language);

                            if ($language === $defaultLocale) {
                                $query->whereNull('parent_id');
                            } else {
                                $query->whereNotNull('parent_id');
                            }

                            $query->orderBy('name');
                        }
                    )
                    ->multiple()
                    ->searchable()
                    ->preload()
                    ->saveRelationshipsUsing(function (Post $record, array $state) use ($defaultLocale, $secondaryLocale) {
                        $language = $record->language ?? $defaultLocale;

                        $filteredCategoryIds = Category::query()
                            ->whereIn('id', $state)
                            ->where('language', $language)
                            ->when($language === $defaultLocale, fn (Builder $query) => $query->whereNull('parent_id'))
                            ->when($language === $secondaryLocale, fn (Builder $query) => $query->whereNotNull('parent_id'))
                            ->pluck('id')
                            ->all();

                        $record->categories()->sync($filteredCategoryIds);
                    })
                    ->helperText(__('bilingual-posts::post.helpers.categories')),
            ])
            ->collapsible()
            ->description(__('bilingual-posts::post.sections.category.description'))
            ->icon(Heroicon::Tag);
    }

    protected static function buildSeoMetaTagsSection(): Section
    {
        return Section::make(__('bilingual-posts::post.sections.seo.title'))
            ->schema([
                TextInput::make('meta_title')
                    ->label(__('bilingual-posts::post.fields.meta_title'))
                    ->maxLength(255)
                    ->helperText(__('bilingual-posts::post.helpers.meta_title')),

                Textarea::make('meta_description')
                    ->label(__('bilingual-posts::post.fields.meta_description'))
                    ->rows(3)
                    ->maxLength(500)
                    ->helperText(__('bilingual-posts::post.helpers.meta_description')),

                Textarea::make('meta_keywords')
                    ->label(__('bilingual-posts::post.fields.meta_keywords'))
                    ->rows(2)
                    ->helperText(__('bilingual-posts::post.helpers.meta_keywords'))
                    ->placeholder(__('bilingual-posts::post.placeholders.meta_keywords')),

                TextInput::make('canonical_url')
                    ->label(__('bilingual-posts::post.fields.canonical_url'))
                    ->url()
                    ->maxLength(255)
                    ->helperText(__('bilingual-posts::post.helpers.canonical_url'))
                    ->placeholder(__('bilingual-posts::post.placeholders.canonical_url')),
            ])
            ->collapsible()
            ->description(__('bilingual-posts::post.sections.seo.description'))
            ->icon(Heroicon::MagnifyingGlass);
    }

    protected static function buildPostInfoSection(): Section
    {
        return Section::make(__('bilingual-posts::post.sections.info.title'))
            ->schema([
                TextEntry::make('language')
                    ->label(__('bilingual-posts::post.fields.language'))
                    ->state(fn ($record) => static::getLanguageDisplayName($record)),

                TextEntry::make('parent_info')
                    ->label(__('bilingual-posts::post.fields.parent_id'))
                    ->state(fn ($record) => static::getParentPostInfo($record))
                    ->html()
                    ->visible(fn ($record) => $record && $record->parent_id !== null),

                TextEntry::make('translation_status')
                    ->label(__('bilingual-posts::post.fields.translation_status'))
                    ->state(fn ($record) => static::getTranslationStatus($record))
                    ->html()
                    ->visible(fn ($record) => $record !== null),
            ])
            ->collapsible()
            ->description(__('bilingual-posts::post.sections.info.description'))
            ->icon(Heroicon::Language)
            ->visible(fn ($record) => $record !== null);
    }

    protected static function buildPublishSection(): Section
    {
        return Section::make(__('bilingual-posts::post.sections.publish.title'))
            ->schema([
                Select::make('status')
                    ->label(__('bilingual-posts::post.fields.status'))
                    ->options(PostStatus::options())
                    ->default(PostStatus::Draft->value)
                    ->required(),

                DateTimePicker::make('published_at')
                    ->label(__('bilingual-posts::post.fields.published_at'))
                    ->default(now())
                    ->required(),
            ])
            ->collapsible()
            ->description(__('bilingual-posts::post.sections.publish.description'))
            ->icon(Heroicon::Clock);
    }

    protected static function getLanguageDisplayName($record): string
    {
        $locales = Post::supportedLocales();

        if (! $record) {
            return $locales[Post::defaultLocale()] ?? strtoupper(Post::defaultLocale());
        }

        return $locales[$record->language] ?? strtoupper($record->language);
    }

    protected static function generatePostUrlPreview($record, Get $get): HtmlString
    {
        $slug = $get('slug');

        if (empty($slug) && $record) {
            $slug = $record->slug;
        }

        if (empty($slug)) {
            return new HtmlString(
                '<span class="text-gray-400">'.e(__('bilingual-posts::post.placeholders.url_empty')).'</span>'
            );
        }

        $language = static::resolvePostLanguage($record, $get('language'));
        $baseUrl = rtrim((string) config('app.url'), '/');
        $prefix = trim((string) config('bilingual-posts.url_prefix', 'blog'), '/');

        $url = $language === Post::secondaryLocale()
            ? $baseUrl.'/'.$language.'/'.$prefix.'/'.$slug
            : $baseUrl.'/'.$prefix.'/'.$slug;

        return new HtmlString(
            '<a href="'.$url.'" target="_blank" class="text-primary-600 hover:text-primary-700 hover:underline font-mono text-sm break-all">'.
            e($url).
            '</a>'
        );
    }

    protected static function resolvePostLanguage(?Post $record, ?string $formLanguage): string
    {
        return $record?->language ?? $formLanguage ?? Post::defaultLocale();
    }

    protected static function getParentPostInfo($record): string|HtmlString
    {
        if (! $record || ! $record->parent_id) {
            return '-';
        }

        $parent = $record->parent;

        if (! $parent) {
            return '-';
        }

        $url = PostResource::getUrl('edit', ['record' => $parent]);

        return new HtmlString(
            '<a href="'.$url.'" class="text-primary-600 hover:text-primary-700 hover:underline font-medium">'.
            e($parent->title).' ('.strtoupper(Post::defaultLocale()).')'.
            '</a>'
        );
    }

    protected static function getTranslationStatus($record): string|HtmlString
    {
        if (! $record) {
            return '-';
        }

        if ($record->isParentPost()) {
            $translation = $record->translation(Post::secondaryLocale());

            if ($translation) {
                $url = PostResource::getUrl('edit', ['record' => $translation]);

                return new HtmlString(
                    '<div class="flex flex-col gap-2">'.
                    '<span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">'.
                    e(__('bilingual-posts::post.translation_status.available')).
                    '</span>'.
                    '<a href="'.$url.'" class="text-primary-600 hover:text-primary-700 hover:underline font-medium text-sm">'.
                    e(__('bilingual-posts::post.translation_status.edit_secondary')).
                    '</a>'.
                    '</div>'
                );
            }

            return new HtmlString(
                '<span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">'.
                e(__('bilingual-posts::post.translation_status.missing')).
                '</span>'
            );
        }

        if ($record->isChildPost()) {
            $parent = $record->parent;

            if ($parent) {
                $url = PostResource::getUrl('edit', ['record' => $parent]);

                return new HtmlString(
                    '<div class="flex flex-col gap-2">'.
                    '<span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">'.
                    e(__('bilingual-posts::post.translation_status.is_child')).
                    '</span>'.
                    '<a href="'.$url.'" class="text-primary-600 hover:text-primary-700 hover:underline font-medium text-sm">'.
                    e(__('bilingual-posts::post.translation_status.edit_primary')).
                    '</a>'.
                    '</div>'
                );
            }
        }

        return '-';
    }
}
