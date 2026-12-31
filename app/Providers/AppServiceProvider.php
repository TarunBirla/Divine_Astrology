<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\NavigationItem;
use App\Models\ProductType;
use App\Models\Setting;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Throwable;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::useTailwind();

        View::composer('layouts.app', function ($view) {
            $announcement = 'Complimentary Pan-India Shipping on Orders Above ₹2,000 • Energized & Ethically Sourced Crystals';
            $siteName = 'Crystal ऊर्जा';
            $headerMenus = collect();
            $headerCategories = collect();
            $headerProductTypes = collect();

            try {
                if (Schema::hasTable('settings')) {
                    $announcement = Setting::getValue('announcement_bar', $announcement);
                    $siteName = Setting::getValue('site_name', $siteName);
                }
                if (Schema::hasTable('categories')) {
                    $headerCategories = Category::active()
                        ->whereNull('parent_id')
                        ->orderBy('sort_order')
                        ->orderBy('id')
                        ->get();
                }
                if (Schema::hasTable('navigation_items')) {
                    $headerMenus = NavigationItem::active()
                        ->roots()
                        ->whereNotIn('group_key', ['color', 'decor', 'jewellery', 'meaning', 'crystal', 'category'])
                        ->with(['children' => fn ($q) => $q->active()->orderBy('sort_order')->orderBy('id')])
                        ->orderBy('sort_order')
                        ->orderBy('id')
                        ->get();
                }
                if (Schema::hasTable('product_types')) {
                    $headerProductTypes = ProductType::active()
                        ->orderBy('sort_order')
                        ->orderBy('id')
                        ->get();
                }
            } catch (Throwable $e) {
                // Database may not be initialized yet prior to /setup
            }

            $view->with([
                'announcement' => $announcement,
                'siteName' => $siteName,
                'headerMenus' => $headerMenus,
                'headerCategories' => $headerCategories,
                'headerProductTypes' => $headerProductTypes,
            ]);
        });
    }
}
