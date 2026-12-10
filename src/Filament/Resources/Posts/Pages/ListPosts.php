<?php

namespace DgFuadmhnr\BilingualPosts\Filament\Resources\Posts\Pages;

use DgFuadmhnr\BilingualCore\Concerns\HasLanguageTabs;
use DgFuadmhnr\BilingualPosts\Filament\Resources\Posts\PostResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPosts extends ListRecords
{
    use HasLanguageTabs;

    protected static string $resource = PostResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
