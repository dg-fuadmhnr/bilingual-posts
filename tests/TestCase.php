<?php

namespace DgFuadmhnr\BilingualPosts\Tests;

use DgFuadmhnr\BilingualCategories\BilingualCategoriesServiceProvider;
use DgFuadmhnr\BilingualCore\BilingualCoreServiceProvider;
use DgFuadmhnr\BilingualPosts\BilingualPostsServiceProvider;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Orchestra\Testbench\TestCase as Orchestra;

class TestCase extends Orchestra
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamps();
        });

        (include __DIR__.'/../vendor/dg-fuadmhnr/bilingual-categories/database/migrations/create_categories_table.php.stub')->up();
        (include __DIR__.'/../database/migrations/create_posts_table.php.stub')->up();
        (include __DIR__.'/../database/migrations/create_category_post_table.php.stub')->up();
    }

    protected function getPackageProviders($app): array
    {
        return [
            BilingualCoreServiceProvider::class,
            BilingualCategoriesServiceProvider::class,
            BilingualPostsServiceProvider::class,
        ];
    }

    protected function getEnvironmentSetUp($app): void
    {
        $app['config']->set('app.key', 'base64:'.base64_encode(random_bytes(32)));
    }
}
