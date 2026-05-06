<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Use Tailwind pagination views (matches existing Tailwind UI)
        Paginator::useTailwind();

        // If you switch to Bootstrap, use this instead:
        // Paginator::useBootstrapFive();
    }
}