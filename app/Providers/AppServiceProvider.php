<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;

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
    public function boot()
    {
        Blade::if('admin', function () {
            return auth()->check() && auth()->user()->role === 'admin';
        });

        Blade::if('user', function () {
            return auth()->check() && auth()->user()->role === 'user';
        });

        Blade::if('konsultan', function () {
            return auth()->check() && auth()->user()->role === 'konsultan';
        });
    }
}
