<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\NavigationItem;
use App\Models\ProductType;
use App\Models\Setting;
use App\Models\ShippingMethod;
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

        View::composer(['layouts.app', 'pages.product.show'], function ($view) {
            $freeShippingThreshold = 2000.0;
            try {
                if (Schema::hasTable('shipping_methods')) {
                    $dbThreshold = ShippingMethod::where('is_active', true)
                        ->whereNotNull('free_above_amount')
                        ->orderBy('sort_order')
                        ->value('free_above_amount');
                    if ($dbThreshold !== null && (float) $dbThreshold > 0) {
                        $freeShippingThreshold = (float) $dbThreshold;
                    }
                }
            } catch (Throwable $e) {
            }

            $formattedThreshold = number_format($freeShippingThreshold, 0);
            $announcement = "Complimentary Pan-India Shipping on Orders Above ₹{$formattedThreshold} • Energized & Ethically Sourced Crystals";
            $siteName = 'Crystal ऊर्जा';
            $headerMenus = collect();
            $headerCategories = collect();
            $headerProductTypes = collect();

            try {
                if (Schema::hasTable('settings')) {
                    $dbAnnouncement = Setting::getValue('announcement_bar', $announcement);
                    $announcement = preg_replace('/Orders Above ₹[\d,]+/i', "Orders Above ₹{$formattedThreshold}", (string) $dbAnnouncement) ?? $dbAnnouncement;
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
                'freeShippingThreshold' => $freeShippingThreshold,
            ]);
        });
    }
}
