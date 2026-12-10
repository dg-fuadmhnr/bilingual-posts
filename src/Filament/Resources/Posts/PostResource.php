<?php

namespace DgFuadmhnr\BilingualPosts\Filament\Resources\Posts;

use BackedEnum;
use DgFuadmhnr\BilingualPosts\Filament\Resources\Posts\Pages\CreatePost;
use DgFuadmhnr\BilingualPosts\Filament\Resources\Posts\Pages\EditPost;
use DgFuadmhnr\BilingualPosts\Filament\Resources\Posts\Pages\ListPosts;
use DgFuadmhnr\BilingualPosts\Filament\Resources\Posts\Schemas\PostForm;
use DgFuadmhnr\BilingualPosts\Filament\Resources\Posts\Tables\PostsTable;
use DgFuadmhnr\BilingualPosts\Models\Post;
use DgFuadmhnr\BilingualPosts\PostsPlugin;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

class PostResource extends Resource
{
    protected static ?string $model = Post::class;

    protected static ?string $recordTitleAttribute = 'title';

    public static function getModel(): string
    {
        return config('bilingual-posts.model', static::$model);
    }

    public static function getNavigationIcon(): string|BackedEnum|null
    {
        return PostsPlugin::get()->getNavigationIcon() ?? Heroicon::OutlinedRectangleStack;
    }

    public static function getNavigationGroup(): string|UnitEnum|null
    {
        return PostsPlugin::get()->getNavigationGroup();
    }

    public static function getNavigationSort(): ?int
    {
        return PostsPlugin::get()->getNavigationSort();
    }

    public static function getModelLabel(): string
    {
        return __('bilingual-posts::post.resource.label');
    }

    public static function getPluralModelLabel(): string
    {
        return __('bilingual-posts::post.resource.plural_label');
    }

    public static function form(Schema $schema): Schema
    {
        return PostForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PostsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getEloquentQuery(): Builder
    {
        return PostsPlugin::get()->applyQueryModifier(parent::getEloquentQuery());
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPosts::route('/'),
            'create' => CreatePost::route('/create'),
            'edit' => EditPost::route('/{record}/edit'),
        ];
    }
}
