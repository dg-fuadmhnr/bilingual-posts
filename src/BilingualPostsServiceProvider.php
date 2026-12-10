<?php

namespace DgFuadmhnr\BilingualPosts;

use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;

class BilingualPostsServiceProvider extends PackageServiceProvider
{
    public function configurePackage(Package $package): void
    {
        $package
            ->name('bilingual-posts')
            ->hasConfigFile()
            ->hasTranslations()
            ->hasMigrations([
                'create_posts_table',
                'create_category_post_table',
            ]);
    }
}
