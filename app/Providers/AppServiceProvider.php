<?php

namespace App\Providers;

use App\Models\Menu;
use App\Models\SiteSetting;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;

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
        View::composer('*', function ($view): void {
            $view->with([
                'primaryMenu' => Menu::query()->where('location', 'primary')->where('is_active', true)->with('items.page')->first(),
                'footerMenu' => Menu::query()->where('location', 'footer')->where('is_active', true)->with('items.page')->first(),
                'siteSettings' => SiteSetting::query()->pluck('value', 'key'),
            ]);
        });
    }
}
