<?php

namespace DgFuadmhnr\BilingualPosts\Filament\Resources\Posts\Pages;

use Closure;
use DgFuadmhnr\BilingualPosts\Enums\PostStatus;
use DgFuadmhnr\BilingualPosts\Filament\Resources\Posts\PostResource;
use DgFuadmhnr\BilingualPosts\Models\Post;
use DgFuadmhnr\BilingualPosts\PostsPlugin;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;

class EditPost extends EditRecord
{
    protected static string $resource = PostResource::class;

    protected function mutateFormDataBeforeSave(array $data): array
    {
        if (! isset($data['author_id'])) {
            $data['author_id'] = auth()->id();
        }

        return $data;
    }

    protected function getHeaderActions(): array
    {
        return [
            $this->buildPreviewPostAction(),
            $this->buildTranslatePostAction(),
            $this->buildBackToParentAction(),
            DeleteAction::make(),
        ];
    }

    protected function buildPreviewPostAction(): Action
    {
        return Action::make('previewPost')
            ->label(__('bilingual-posts::post.actions.preview'))
            ->icon('heroicon-o-eye')
            ->color('gray')
            ->visible(fn () => $this->resolvePreviewUrl() !== null)
            ->url(fn () => $this->resolvePreviewUrl())
            ->openUrlInNewTab();
    }

    protected function buildTranslatePostAction(): Action
    {
        return Action::make('translatePost')
            ->label(__('bilingual-posts::post.actions.translate'))
            ->icon('heroicon-o-language')
            ->color('success')
            ->visible(fn () => $this->canCreateTranslation())
            ->requiresConfirmation()
            ->modalHeading(__('bilingual-posts::post.actions.translate_modal_heading'))
            ->modalDescription(__('bilingual-posts::post.actions.translate_modal_description'))
            ->action(function () {
                $secondaryPost = $this->createSecondaryTranslation();

                Notification::make()
                    ->title(__('bilingual-posts::post.notifications.translated_title'))
                    ->body(__('bilingual-posts::post.notifications.translated_body'))
                    ->success()
                    ->send();

                $this->redirect(PostResource::getUrl('edit', ['record' => $secondaryPost]));
            });
    }

    protected function buildBackToParentAction(): Action
    {
        return Action::make('backToParent')
            ->label(__('bilingual-posts::post.actions.back_to_parent'))
            ->icon('heroicon-o-arrow-left')
            ->color('gray')
            ->visible(fn () => $this->record->isChildPost())
            ->url(fn () => PostResource::getUrl('edit', ['record' => $this->record->parent]));
    }

    protected function canCreateTranslation(): bool
    {
        return $this->record->isParentPost()
            && ! $this->record->translation(Post::secondaryLocale());
    }

    protected function createSecondaryTranslation(): Post
    {
        $secondaryLocale = Post::secondaryLocale();

        $secondaryPost = Post::create([
            'title' => $this->record->title.' ('.strtoupper($secondaryLocale).')',
            'slug' => $this->generateUniqueSlug($secondaryLocale),
            'language' => $secondaryLocale,
            'parent_id' => $this->record->id,
            'excerpt' => $this->record->excerpt,
            'featured_image' => $this->record->featured_image,
            'content' => $this->record->content,
            'status' => PostStatus::Draft,
            'published_at' => $this->record->published_at,
            'author_id' => auth()->id(),
            'meta_title' => $this->record->meta_title,
            'meta_description' => $this->record->meta_description,
            'meta_keywords' => $this->record->meta_keywords,
            'canonical_url' => $this->record->canonical_url,
        ]);

        $translatedCategoryIds = $this->mapTranslatedCategoryIds($this->record, $secondaryLocale);

        if (! empty($translatedCategoryIds)) {
            $secondaryPost->categories()->sync($translatedCategoryIds);
        }

        return $secondaryPost;
    }

    protected function generateUniqueSlug(string $locale): string
    {
        $baseSlug = $this->record->slug.'-'.$locale;
        $slug = $baseSlug;
        $counter = 1;

        while (Post::where('slug', $slug)->where('language', $locale)->exists()) {
            $slug = $baseSlug.'-'.$counter;
            $counter++;
        }

        return $slug;
    }

    /**
     * @return array<int>
     */
    protected function mapTranslatedCategoryIds(Post $sourcePost, string $targetLanguage): array
    {
        return $sourcePost->categories
            ->map(fn ($category) => $category->translation($targetLanguage))
            ->filter()
            ->pluck('id')
            ->all();
    }

    protected function resolvePreviewUrl(): ?string
    {
        $callback = PostsPlugin::get()->getPreviewUrlCallback();

        if ($callback instanceof Closure) {
            return $callback($this->record);
        }

        $routeName = $this->record->language === Post::secondaryLocale()
            ? config('bilingual-posts.preview_routes.secondary')
            : config('bilingual-posts.preview_routes.default');

        if (! $routeName || ! Route::has($routeName)) {
            return null;
        }

        return URL::temporarySignedRoute(
            $routeName,
            now()->addMinutes(30),
            ['slug' => $this->record->slug]
        );
    }
}
