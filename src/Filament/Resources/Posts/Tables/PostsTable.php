<?php

namespace DgFuadmhnr\BilingualPosts\Filament\Resources\Posts\Tables;

use DgFuadmhnr\BilingualPosts\Enums\PostStatus;
use DgFuadmhnr\BilingualPosts\Models\Post;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class PostsTable
{
    public static function configure(Table $table): Table
    {
        $defaultLocale = Post::defaultLocale();
        $secondaryLocale = Post::secondaryLocale();

        return $table
            ->modifyQueryUsing(fn ($query) => $query->with(['author', 'categories']))
            ->columns([
                ImageColumn::make('featured_image')
                    ->label(__('bilingual-posts::post.table.image'))
                    ->disk(config('bilingual-posts.media_disk', 'public'))
                    ->square(),

                TextColumn::make('title')
                    ->label(__('bilingual-posts::post.table.title'))
                    ->searchable()
                    ->sortable(),

                TextColumn::make('categories.name')
                    ->label(__('bilingual-posts::post.table.categories'))
                    ->badge()
                    ->separator(', '),

                TextColumn::make('slug')
                    ->label(__('bilingual-posts::post.table.slug'))
                    ->searchable()
                    ->copyable()
                    ->copyMessage(__('bilingual-posts::post.table.slug_copied')),

                TextColumn::make('language')
                    ->label(__('bilingual-posts::post.table.language'))
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        $defaultLocale => __('bilingual-core::core.badges.id'),
                        $secondaryLocale => __('bilingual-core::core.badges.en'),
                        default => strtoupper($state),
                    })
                    ->colors([
                        'success' => $defaultLocale,
                        'info' => $secondaryLocale,
                    ])
                    ->sortable(),

                IconColumn::make('status')
                    ->label(__('bilingual-posts::post.table.status'))
                    ->icon(fn (PostStatus $state): string => match ($state) {
                        PostStatus::Draft => 'heroicon-o-pencil-square',
                        PostStatus::Published => 'heroicon-o-check-circle',
                    })
                    ->color(fn (PostStatus $state): string => match ($state) {
                        PostStatus::Draft => 'warning',
                        PostStatus::Published => 'success',
                    })
                    ->sortable(),

                TextColumn::make('published_at')
                    ->label(__('bilingual-posts::post.table.published_at'))
                    ->dateTime()
                    ->sortable(),

                TextColumn::make('author.name')
                    ->label(__('bilingual-posts::post.table.author'))
                    ->searchable()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('language')
                    ->label(__('bilingual-core::core.filters.language'))
                    ->options(Post::supportedLocales())
                    ->default($defaultLocale)
                    ->query(function ($query, array $data) use ($defaultLocale, $secondaryLocale) {
                        if (($data['value'] ?? null) === $defaultLocale) {
                            return $query->where('language', $defaultLocale)->whereNull('parent_id');
                        }

                        if (($data['value'] ?? null) === $secondaryLocale) {
                            return $query->where('language', $secondaryLocale)->whereNotNull('parent_id');
                        }

                        return $query;
                    })
                    ->indicator(__('bilingual-core::core.filters.language')),
            ], layout: FiltersLayout::AboveContent)
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
