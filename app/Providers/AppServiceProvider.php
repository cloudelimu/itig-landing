<?php

namespace App\Providers;

use App\Models\HeroSlide;
use App\Policies\HeroSlidePolicy;
use App\Services\SiteContextService;
use Illuminate\Support\Facades\Gate;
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
        Gate::policy(HeroSlide::class, HeroSlidePolicy::class);

        View::composer('*', function ($view) {
            $view->with('site', app(SiteContextService::class));
        });
    }
}
