<?php

namespace App\Providers;

use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Vite;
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
        // KHẮC PHỤC LỖI MYSQL (LỖI 1071): Specified key was too long
        Schema::defaultStringLength(191); 

        Vite::prefetch(concurrency: 3);
    }
}