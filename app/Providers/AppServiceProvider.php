<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
// tambahkan
use Illuminate\Pagination\Paginator;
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
        // menandakan pagination menggunakan bootstrap
        Paginator::useBootstrap();
    }
}
