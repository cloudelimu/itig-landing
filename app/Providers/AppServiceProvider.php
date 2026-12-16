<?php

namespace App\Providers;

use App\Services\SiteContextService;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(SiteContextService::class);
    }

    public function boot(): void
    {
        View::composer('*', function ($view) {
            $view->with('site', app(SiteContextService::class));
        });
    }
}
