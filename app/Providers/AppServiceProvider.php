<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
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
        Paginator::useBootstrapFour();
        View::share('club', 'نادي البرمجة');
        View::share('logo', 'img/logo.png');
        View::share('icon', 'img/icons/favicon.webp');
        View::share('apple_icon', 'img/icons/apple-touch-icon.webp');
        View::share('cover', 'img/cover.jpg');
    }
}
