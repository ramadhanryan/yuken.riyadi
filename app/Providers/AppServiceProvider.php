<?php

namespace App\Providers;

use App\Models\Application;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\ProductVariant;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
         if (app()->environment('production')) {
        $this->app->usePublicPath('/home/admriyadico/public_html/yuken');
        }
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $contentVersionCache = Cache::store('file');
        $contentVersionCache->add('cms.website_content_version', 1, now()->addYears(10));

        foreach ([Product::class, ProductCategory::class, ProductVariant::class, Application::class] as $model) {
            $model::saved(fn () => Cache::store('file')->increment('cms.website_content_version'));
            $model::deleted(fn () => Cache::store('file')->increment('cms.website_content_version'));
        }
    }
}
