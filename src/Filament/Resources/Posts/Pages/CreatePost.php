<?php

namespace DgFuadmhnr\BilingualPosts\Filament\Resources\Posts\Pages;

use DgFuadmhnr\BilingualPosts\Filament\Resources\Posts\PostResource;
use DgFuadmhnr\BilingualPosts\Models\Post;
use Filament\Resources\Pages\CreateRecord;

class CreatePost extends CreateRecord
{
    protected static string $resource = PostResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $language = $data['language'] ?? Post::defaultLocale();

        if ($language === Post::defaultLocale()) {
            $data['parent_id'] = null;
        }

        if (! isset($data['author_id'])) {
            $data['author_id'] = auth()->id();
        }

        return $data;
    }
}
