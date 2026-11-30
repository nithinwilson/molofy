<?php

namespace App\Modules\Core\Providers;

use Illuminate\Support\ServiceProvider;

/**
 * Service provider for the Core module.
 */
class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Register any core bindings here.
    }

    public function boot(): void
    {
        // Core boot logic if needed.
    }
}
