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
        // Register route middleware alias for role checks
        try {
            $router = $this->app['router'];
            $router->aliasMiddleware('role', \App\Http\Middleware\EnsureRole::class);
        } catch (\Throwable $e) {
            // If router not available in this context, ignore
        }
    }
}
