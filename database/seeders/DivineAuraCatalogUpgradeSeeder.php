<?php

namespace Database\Seeders;

use App\Http\Controllers\Admin\ConsultationSlotController;
use App\Models\Category;
use App\Models\ConsultationSlot;
use App\Models\Crystal;
use App\Models\NavigationItem;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use App\Models\Setting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class DivineAuraCatalogUpgradeSeeder extends Seeder
{
    /**
     * Additive live upgrade seeder triggered by /db-upgrade:
     * 1. Rebrands untouched site_name / bank settings to Divine Aura.
     * 2. Hides By Color, Decor, and Jewellery header menu items cleanly.
     * 3. Seeds Retail Price List products (28 crystals/rudraksha + Multi Fluorite + Amazonite)
     *    and 7 Crystal Tumble products with 50gm & 100gm weight variants + images.
     * 4. Seeds 7 days of 50-min consultation slots (₹1,100) if none exist yet.
     */
    public function run(): void
    {
        if (Schema::hasTable('settings')) {
            Setting::where('key', 'site_name')->where('value', 'Divine Astrology')->update(['value' => 'Divine Aura']);
            Setting::where('key', 'support_phone')->update(['value' => '+91 95753 70343']);
        }

        if (Schema::hasTable('navigation_items')) {
            NavigationItem::whereNull('parent_id')
                ->whereIn('group_key', ['color', 'decor', 'jewellery'])
                ->update(['is_active' => false]);
        }

        $braceletCat = Category::firstOrCreate(
            ['slug' => 'bracelets'],
            ['name' => 'Crystal Bracelets', 'description' => 'Hand-strung natural crystal bracelets for daily wear.', 'sort_order' => 1, 'is_active' => true]
        );
        $rudrakshaCat = Category::firstOrCreate(
            ['slug' => 'rudraksha'],
            ['name' => 'Rudraksha', 'description' => 'Authentic Nepalese & Indonesian sacred Rudraksha beads.', 'sort_order' => 2, 'is_active' => true]
        );
        $tumbleCat = Category::firstOrCreate(
            ['slug' => 'tumble-stones'],
            ['name' => 'Raw & Tumble Stones', 'description' => 'Pocket-sized polished tumbles and natural crystal weight packs.', 'sort_order' => 4, 'is_active' => true]
        );

        // 1. Official Retail Price Schedule + Multi Fluorite + Amazonite
        $priceList = [
            ['name' => 'Green Aventurine', 'slug' => 'green-aventurine', 'price' => 900, 'cat' => $braceletCat->id, 'img' => 'images/products/prod-green-jade-guasha.jpg', 'color' => 'Green'],
            ['name' => 'Tiger Eye', 'slug' => 'tiger-eye', 'price' => 900, 'cat' => $braceletCat->id, 'img' => 'images/products/prod-gemstone-jewellery.jpg', 'color' => 'Yellow'],
            ['name' => 'Amethyst', 'slug' => 'amethyst', 'price' => 1060, 'cat' => $braceletCat->id, 'img' => 'images/products/prod-amethyst-cluster.jpg', 'color' => 'Purple'],
            ['name' => 'Rose Quartz', 'slug' => 'rose-quartz', 'price' => 900, 'cat' => $braceletCat->id, 'img' => 'images/products/prod-rose-quartz.jpg', 'color' => 'Pink'],
            ['name' => 'Smoky Quartz', 'slug' => 'smoky-quartz', 'price' => 1150, 'cat' => $braceletCat->id, 'img' => 'images/products/prod-black-tourmaline.jpg', 'color' => 'Grey'],
            ['name' => 'Black Tourmaline', 'slug' => 'black-tourmaline', 'price' => 980, 'cat' => $braceletCat->id, 'img' => 'images/products/prod-black-tourmaline.jpg', 'color' => 'Black'],
            ['name' => 'Sulemani Hakik', 'slug' => 'sulemani-hakik', 'price' => 1100, 'cat' => $braceletCat->id, 'img' => 'images/products/prod-black-tourmaline.jpg', 'color' => 'Black'],
            ['name' => 'Citrine', 'slug' => 'citrine', 'price' => 1080, 'cat' => $braceletCat->id, 'img' => 'images/products/prod-pyrite-abundance.jpg', 'color' => 'Yellow'],
            ['name' => 'Carnelian', 'slug' => 'carnelian', 'price' => 900, 'cat' => $braceletCat->id, 'img' => 'images/products/prod-chakra-tumbles-selenite.jpg', 'color' => 'Orange'],
            ['name' => 'Red Jasper', 'slug' => 'red-jasper', 'price' => 950, 'cat' => $braceletCat->id, 'img' => 'images/products/prod-chakra-tumbles-selenite.jpg', 'color' => 'Red'],
            ['name' => 'Unakite', 'slug' => 'unakite', 'price' => 1000, 'cat' => $braceletCat->id, 'img' => 'images/products/prod-green-jade-guasha.jpg', 'color' => 'Green'],
            ['name' => 'Labradorite', 'slug' => 'labradorite', 'price' => 1100, 'cat' => $braceletCat->id, 'img' => 'images/products/prod-black-tourmaline.jpg', 'color' => 'Grey'],
            ['name' => 'Feroza', 'slug' => 'feroza', 'price' => 1150, 'cat' => $braceletCat->id, 'img' => 'images/products/prod-gemstone-jewellery.jpg', 'color' => 'Blue'],
            ['name' => 'Lapis Lazuli', 'slug' => 'lapis-lazuli', 'price' => 1020, 'cat' => $braceletCat->id, 'img' => 'images/products/prod-gemstone-jewellery.jpg', 'color' => 'Blue'],
            ['name' => 'Black Obsidian', 'slug' => 'black-obsidian', 'price' => 930, 'cat' => $braceletCat->id, 'img' => 'images/products/prod-black-tourmaline.jpg', 'color' => 'Black'],
            ['name' => 'Sodalite', 'slug' => 'sodalite', 'price' => 900, 'cat' => $braceletCat->id, 'img' => 'images/products/prod-gemstone-jewellery.jpg', 'color' => 'Blue'],
            ['name' => 'Blood Stone', 'slug' => 'blood-stone', 'price' => 1000, 'cat' => $braceletCat->id, 'img' => 'images/products/prod-chakra-tumbles-selenite.jpg', 'color' => 'Green'],
            ['name' => 'Howlite', 'slug' => 'howlite', 'price' => 930, 'cat' => $braceletCat->id, 'img' => 'images/products/prod-buddha-decor.jpg', 'color' => 'White'],
            ['name' => 'Moon Stone', 'slug' => 'moon-stone', 'price' => 1450, 'cat' => $braceletCat->id, 'img' => 'images/products/prod-rose-quartz.jpg', 'color' => 'White'],
            ['name' => 'Pyrite', 'slug' => 'pyrite', 'price' => 980, 'cat' => $braceletCat->id, 'img' => 'images/products/prod-pyrite-abundance.jpg', 'color' => 'Yellow'],
            ['name' => 'Kunzite', 'slug' => 'kunzite', 'price' => 1400, 'cat' => $braceletCat->id, 'img' => 'images/products/prod-rose-quartz.jpg', 'color' => 'Pink'],
            ['name' => 'Moss Agate', 'slug' => 'moss-agate', 'price' => 900, 'cat' => $braceletCat->id, 'img' => 'images/products/prod-green-jade-guasha.jpg', 'color' => 'Green'],
            ['name' => '7 Mukhi Rudraksha', 'slug' => '7-mukhi', 'price' => 950, 'cat' => $rudrakshaCat->id, 'img' => 'images/products/prod-rudraksha-mala.jpg', 'color' => 'Brown'],
            ['name' => '5 Mukhi Rudraksha', 'slug' => '5-mukhi', 'price' => 850, 'cat' => $rudrakshaCat->id, 'img' => 'images/products/prod-rudraksha-mala.jpg', 'color' => 'Brown'],
            ['name' => '2 Mukhi Rudraksha', 'slug' => '2-mukhi', 'price' => 850, 'cat' => $rudrakshaCat->id, 'img' => 'images/products/prod-rudraksha-mala.jpg', 'color' => 'Brown'],
            ['name' => 'Clear Quartz', 'slug' => 'clear-quartz', 'price' => 950, 'cat' => $braceletCat->id, 'img' => 'images/products/prod-pyramid-tower-lamp.jpg', 'color' => 'Clear'],
            ['name' => 'Multi Fluorite', 'slug' => 'multi-fluorite', 'price' => 950, 'cat' => $braceletCat->id, 'img' => 'images/products/prod-green-jade-guasha.jpg', 'color' => 'Multicolor'],
            ['name' => 'Amazonite', 'slug' => 'amazonite', 'price' => 1020, 'cat' => $braceletCat->id, 'img' => 'images/products/prod-gemstone-jewellery.jpg', 'color' => 'Blue'],
        ];

        foreach ($priceList as $item) {
            $sku = 'DA-CATLG-' . strtoupper(str_replace('-', '', Str::limit($item['slug'], 12, '')));
            $productSlug = 'divine-aura-' . $item['slug'];

            $product = Product::updateOrCreate(
                ['sku' => $sku],
                [
                    'category_id' => $item['cat'],
                    'name' => $item['name'],
                    'slug' => $productSlug,
                    'short_description' => "Authentic {$item['name']} crafted & energized by Divine Aura for daily clarity and harmony.",
                    'description' => "Hand-selected natural {$item['name']} curated under Divine Aura's strict quality and authenticity standard.",
                    'color' => $item['color'],
                    'material' => "Natural {$item['name']}",
                    'price' => (float) $item['price'],
                    'compare_at_price' => (float) $item['price'] + 250,
                    'stock_quantity' => 25,
                    'low_stock_threshold' => 4,
                    'track_inventory' => true,
                    'has_variants' => false,
                    'is_active' => true,
                    'is_featured' => true,
                    'rating_average' => 4.90,
                    'reviews_count' => 8,
                ]
            );

            if ($product->images()->count() === 0) {
                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => $item['img'],
                    'alt_text' => $item['name'],
                    'is_primary' => true,
                    'sort_order' => 1,
                ]);
            }

            $crystal = Crystal::where('name', 'like', '%' . Str::before($item['name'], ' ') . '%')->first();
            if ($crystal) {
                $product->crystals()->syncWithoutDetaching([$crystal->id]);
            }
        }

        // 2. Weight-Based Natural Crystal Tumble Packs (50gm & 100gm)
        $tumblePacks = [
            ['name' => 'Rose Quartz Tumbles', 'slug' => 'rose-quartz-tumbles', 'p50' => 399, 'p100' => 749, 'img' => 'images/products/prod-rose-quartz.jpg', 'color' => 'Pink'],
            ['name' => 'Carnelian Tumbles', 'slug' => 'carnelian-tumbles', 'p50' => 349, 'p100' => 649, 'img' => 'images/products/prod-chakra-tumbles-selenite.jpg', 'color' => 'Orange'],
            ['name' => 'Green Aventurine Tumbles', 'slug' => 'green-aventurine-tumbles', 'p50' => 399, 'p100' => 749, 'img' => 'images/products/prod-green-jade-guasha.jpg', 'color' => 'Green'],
            ['name' => 'Pyrite Tumbles', 'slug' => 'pyrite-tumbles', 'p50' => 449, 'p100' => 849, 'img' => 'images/products/prod-pyrite-abundance.jpg', 'color' => 'Yellow'],
            ['name' => 'Clear Quartz Tumbles', 'slug' => 'clear-quartz-tumbles', 'p50' => 349, 'p100' => 649, 'img' => 'images/products/prod-pyramid-tower-lamp.jpg', 'color' => 'Clear'],
            ['name' => 'Selenite Tumbles', 'slug' => 'selenite-tumbles', 'p50' => 299, 'p100' => 549, 'img' => 'images/products/prod-chakra-tumbles-selenite.jpg', 'color' => 'White'],
            ['name' => 'Amethyst Tumbles', 'slug' => 'amethyst-tumbles', 'p50' => 399, 'p100' => 749, 'img' => 'images/products/prod-amethyst-cluster.jpg', 'color' => 'Purple'],
        ];

        foreach ($tumblePacks as $pack) {
            $skuBase = 'DA-TMB-' . strtoupper(str_replace('-', '', Str::limit($pack['slug'], 10, '')));

            $product = Product::updateOrCreate(
                ['sku' => $skuBase],
                [
                    'category_id' => $tumbleCat->id,
                    'name' => $pack['name'],
                    'slug' => 'divine-aura-' . $pack['slug'],
                    'short_description' => "Polished natural {$pack['name']} available in 50gm and 100gm energised packs.",
                    'description' => "Genuine tumbled {$pack['name']} carefully cleansed for pocket carry, crystal grids, and meditation altars.",
                    'color' => $pack['color'],
                    'material' => "Natural {$pack['name']}",
                    'price' => (float) $pack['p50'],
                    'compare_at_price' => (float) $pack['p50'] + 150,
                    'stock_quantity' => 40,
                    'low_stock_threshold' => 5,
                    'track_inventory' => true,
                    'has_variants' => true,
                    'is_active' => true,
                    'is_featured' => true,
                    'is_new_arrival' => true,
                    'rating_average' => 4.90,
                    'reviews_count' => 6,
                ]
            );

            if ($product->images()->count() === 0) {
                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => $pack['img'],
                    'alt_text' => $pack['name'],
                    'is_primary' => true,
                    'sort_order' => 1,
                ]);
            }

            foreach ([['50gm', $pack['p50']], ['100gm', $pack['p100']]] as [$wtLabel, $wtPrice]) {
                ProductVariant::updateOrCreate(
                    ['sku' => $skuBase . '-' . strtoupper($wtLabel)],
                    [
                        'product_id' => $product->id,
                        'name' => $wtLabel,
                        'attributes' => ['weight' => $wtLabel],
                        'price' => (float) $wtPrice,
                        'compare_at_price' => (float) $wtPrice + 150,
                        'stock_quantity' => 20,
                        'is_active' => true,
                    ]
                );
            }
        }

        // 3. Ensure Upcoming 7 Days of Default 50-Min ₹1,100 Consultation Slots Exist
        if (Schema::hasTable('consultation_slots')) {
            for ($d = 0; $d < 7; $d++) {
                $dateStr = now()->addDays($d)->format('Y-m-d');
                foreach (ConsultationSlotController::DEFAULT_TIMES as $time) {
                    ConsultationSlot::firstOrCreate(
                        ['slot_date' => $dateStr, 'start_time' => $time],
                        [
                            'duration_minutes' => 50,
                            'price' => 1100.00,
                            'is_booked' => false,
                            'is_active' => true,
                        ]
                    );
                }
            }
        }
    }
}
