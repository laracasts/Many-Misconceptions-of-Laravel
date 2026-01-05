<?php

namespace App\Providers;

use App\Contracts\Logger;
use App\Http\Controllers\PostController;
use App\Models\User;
use App\Services\ApiClient;
use App\Services\Billing\StripeGateway;
use App\Services\Logging\DatabaseLogger;
use App\Services\Logging\FileLogger;
use Illuminate\Support\Lottery;
use Illuminate\Support\ServiceProvider;
use Laravel\Pennant\Feature;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->when(StripeGateway::class)
            ->needs(Logger::class)
            ->give(FileLogger::class);

        $this->app->when(PostController::class)
            ->needs(Logger::class)
            ->give(DatabaseLogger::class);

        $this->app->singleton(ApiClient::class);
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

        Feature::define('api-v2', function(User $user) {
            return Lottery::odds(1, 4);
        });
    }
}
