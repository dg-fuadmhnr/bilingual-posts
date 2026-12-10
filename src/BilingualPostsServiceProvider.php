<?php

namespace DgFuadmhnr\BilingualPosts;

use Illuminate\Support\Facades\Route;
use Spatie\LaravelPackageTools\Commands\InstallCommand;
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
            ->hasViews()
            ->hasMigrations([
                'create_posts_table',
                'create_category_post_table',
            ])
            ->hasInstallCommand(function (InstallCommand $command): void {
                $command
                    ->startWith(function (InstallCommand $command): void {
                        $command->callSilently('vendor:publish', [
                            '--tag' => 'bilingual-categories-migrations',
                        ]);
                    })
                    ->publishMigrations()
                    ->askToRunMigrations()
                    ->endWith(function (InstallCommand $command): void {
                        if (class_exists('BezhanSalleh\\FilamentShield\\FilamentShieldPlugin')
                            && $command->confirm('Generate Filament Shield permissions now?', true)) {
                            $command->call('shield:generate', ['--all' => true]);
                        }
                    })
                    ->askToStarRepoOnGitHub('dg-fuadmhnr/bilingual-posts');
            });
    }

    public function packageBooted(): void
    {
        Route::macro('bilingualPosts', function (?string $controller = null, ?string $prefix = null): void {
            BilingualPosts::routes($controller, $prefix);
        });
    }
}
