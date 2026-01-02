<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->app->resolving(function($object) {
            if (!is_object($object)) {
                return;
            }

            file_put_contents(
                storage_path('logs/resolving.log'),
                '[' .now() .'] Resolving: ' . get_class($object) . "\n",
                FILE_APPEND
            );
        });
    }
}
