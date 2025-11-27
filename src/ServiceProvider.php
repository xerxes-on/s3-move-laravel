<?php

declare(strict_types=1);

namespace Xerxes\S3Move;

use Illuminate\Filesystem\FilesystemManager;
use Illuminate\Support\ServiceProvider as LaravelServiceProvider;
use Xerxes\S3Move\Commands\MigrateCommand;

class ServiceProvider extends LaravelServiceProvider
{
    /**
     * Register the service provider.
     */
    public function register(): void
    {
        $this->app->bind('file-collector', function ($app) {
            return new FileCollector(
                new FilesystemManager($app)
            );
        });

        $this->app->bind('s3-migrator', function ($app) {
            return new Migrator;
        });

        if ($this->app->runningInConsole()) {
            $this->commands([
                MigrateCommand::class,
            ]);
        }

        $this->mergeConfigFrom(
            __DIR__ . '/config/s3move.php', 's3move'
        );
    }

    /**
     * Boot the service provider.
     */
    public function boot(): void
    {
        $this->publishes([
            __DIR__ . '/config/s3move.php' => config_path('s3move.php'),
        ], 's3move-config');
    }
}
