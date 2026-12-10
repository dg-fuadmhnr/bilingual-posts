<?php

namespace DgFuadmhnr\BilingualPosts\Filament\Resources\Posts\Tables;

use DgFuadmhnr\BilingualPosts\Enums\PostStatus;
use DgFuadmhnr\BilingualPosts\Filament\Resources\Posts\PostResource;
use DgFuadmhnr\BilingualPosts\Models\Post;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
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
            ->modifyQueryUsing(fn ($query) => $query->with(['author', 'categories', 'parent', 'children']))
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

                TextColumn::make('translation_status')
                    ->label(__('bilingual-core::core.table.translation'))
                    ->badge()
                    ->state(function (Post $record) use ($defaultLocale, $secondaryLocale): string {
                        if ($record->isParentPost()) {
                            return $record->hasTranslation($secondaryLocale)
                                ? __('bilingual-core::core.table.translated', ['locale' => strtoupper($secondaryLocale)])
                                : __('bilingual-core::core.table.missing_translation', ['locale' => strtoupper($secondaryLocale)]);
                        }

                        return $record->parent
                            ? __('bilingual-core::core.table.linked_parent', ['locale' => strtoupper($defaultLocale)])
                            : '-';
                    })
                    ->color(function (Post $record) use ($secondaryLocale): string {
                        if ($record->isParentPost()) {
                            return $record->hasTranslation($secondaryLocale) ? 'success' : 'warning';
                        }

                        return $record->parent ? 'info' : 'gray';
                    }),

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
                Action::make('translate')
                    ->label(__('bilingual-core::core.table.translate_action'))
                    ->icon('heroicon-o-language')
                    ->color('success')
                    ->visible(fn (Post $record) => $record->isParentPost() && ! $record->hasTranslation())
                    ->requiresConfirmation()
                    ->modalHeading(__('bilingual-posts::post.actions.translate_modal_heading'))
                    ->modalDescription(__('bilingual-posts::post.actions.translate_modal_description'))
                    ->action(function (Post $record) {
                        $translation = $record->createSecondaryTranslation(auth()->id());

                        Notification::make()
                            ->title(__('bilingual-posts::post.notifications.translated_title'))
                            ->body(__('bilingual-posts::post.notifications.translated_body'))
                            ->success()
                            ->send();

                        return redirect(PostResource::getUrl('edit', ['record' => $translation]));
                    }),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
