<?php

namespace Database\Seeders;

use App\Http\Controllers\Admin\ConsultationSlotController;
use App\Models\Category;
use App\Models\ConsultationSlot;
use App\Models\Crystal;
use App\Models\GiftingCategory;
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
     * 1. Rebrands untouched site_name / bank settings to Crystal ऊर्जा.
     * 2. Hides By Color, Decor, and Jewellery header menu items cleanly.
     * 3. Seeds PDF Crystal Bracelet catalog (27 items) + Multi Fluorite
     *    and 7 Crystal Tumble products with 50gm & 100gm weight variants + images.
     * 4. Syncs Gifting categories strictly to Crystal Bracelets & Tumbles and ensures 40-min (₹1,100) slots exist.
     */
    public function run(): void
    {
        if (Schema::hasTable('settings')) {
            Setting::where('key', 'site_name')->whereIn('value', ['Divine Astrology', 'Divine Aura'])->update(['value' => 'Crystal ऊर्जा']);
            Setting::where('key', 'support_email')->update(['value' => 'support@crystalurja.in']);
            Setting::where('key', 'support_phone')->update(['value' => '+91 9315695557']);
            Setting::where('key', 'store_address')->update(['value' => 'Mohan Garden, Uttam Nagar, 110059, New Delhi']);
        }

        if (Schema::hasTable('pages')) {
            $this->call(PolicyPagesSeeder::class);
        }

        if (Schema::hasTable('navigation_items')) {
            NavigationItem::whereNull('parent_id')
                ->whereIn('group_key', ['color', 'decor', 'jewellery', 'gifting'])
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

        // 1. Official PDF Bracelet Catalog (27 marble-photo items) + Multi Fluorite
        $priceList = [
            ['name' => 'Green Aventurine Bracelet', 'slug' => 'green-aventurine', 'price' => 900, 'cat' => $braceletCat->id, 'img' => 'images/products/bracelets/green-aventurine.jpg', 'color' => 'Green', 'pdf' => true],
            ['name' => 'Tiger Eye Bracelet', 'slug' => 'tiger-eye', 'price' => 900, 'cat' => $braceletCat->id, 'img' => 'images/products/bracelets/tiger-eye.jpg', 'color' => 'Yellow', 'pdf' => true],
            ['name' => 'Amethyst Bracelet', 'slug' => 'amethyst', 'price' => 1060, 'cat' => $braceletCat->id, 'img' => 'images/products/bracelets/amethyst.jpg', 'color' => 'Purple', 'pdf' => true],
            ['name' => 'Rose Quartz Bracelet', 'slug' => 'rose-quartz', 'price' => 900, 'cat' => $braceletCat->id, 'img' => 'images/products/bracelets/rose-quartz.jpg', 'color' => 'Pink', 'pdf' => true],
            ['name' => 'Smoky Quartz Bracelet', 'slug' => 'smoky-quartz', 'price' => 1150, 'cat' => $braceletCat->id, 'img' => 'images/products/bracelets/smoky-quartz.jpg', 'color' => 'Grey', 'pdf' => true],
            ['name' => 'Black Tourmaline Bracelet', 'slug' => 'black-tourmaline', 'price' => 980, 'cat' => $braceletCat->id, 'img' => 'images/products/bracelets/black-tourmaline.jpg', 'color' => 'Black', 'pdf' => true],
            ['name' => 'Sulemani Hakik Bracelet', 'slug' => 'sulemani-hakik', 'price' => 1100, 'cat' => $braceletCat->id, 'img' => 'images/products/bracelets/sulemani-hakik.jpg', 'color' => 'Black', 'pdf' => true],
            ['name' => 'Citrine Bracelet', 'slug' => 'citrine', 'price' => 1080, 'cat' => $braceletCat->id, 'img' => 'images/products/bracelets/citrine.jpg', 'color' => 'Yellow', 'pdf' => true],
            ['name' => 'Carnelian Bracelet', 'slug' => 'carnelian', 'price' => 900, 'cat' => $braceletCat->id, 'img' => 'images/products/bracelets/carnelian.jpg', 'color' => 'Orange', 'pdf' => true],
            ['name' => 'Red Jasper Bracelet', 'slug' => 'red-jasper', 'price' => 950, 'cat' => $braceletCat->id, 'img' => 'images/products/bracelets/red-jasper.jpg', 'color' => 'Red', 'pdf' => true],
            ['name' => 'Unakite Bracelet', 'slug' => 'unakite', 'price' => 1000, 'cat' => $braceletCat->id, 'img' => 'images/products/bracelets/unakite.jpg', 'color' => 'Green', 'pdf' => true],
            ['name' => 'Labradorite Bracelet', 'slug' => 'labradorite', 'price' => 1100, 'cat' => $braceletCat->id, 'img' => 'images/products/bracelets/labradorite.jpg', 'color' => 'Grey', 'pdf' => true],
            ['name' => 'Firoza Bracelet', 'slug' => 'feroza', 'price' => 1150, 'cat' => $braceletCat->id, 'img' => 'images/products/bracelets/feroza.jpg', 'color' => 'Blue', 'pdf' => true],
            ['name' => 'Lapis Lazuli Bracelet', 'slug' => 'lapis-lazuli', 'price' => 1020, 'cat' => $braceletCat->id, 'img' => 'images/products/bracelets/lapis-lazuli.jpg', 'color' => 'Blue', 'pdf' => true],
            ['name' => 'Black Obsidian Bracelet', 'slug' => 'black-obsidian', 'price' => 930, 'cat' => $braceletCat->id, 'img' => 'images/products/bracelets/black-obsidian.jpg', 'color' => 'Black', 'pdf' => true],
            ['name' => 'Sodalite Bracelet', 'slug' => 'sodalite', 'price' => 900, 'cat' => $braceletCat->id, 'img' => 'images/products/bracelets/sodalite.jpg', 'color' => 'Blue', 'pdf' => true],
            ['name' => 'Moonstone Bracelet', 'slug' => 'moon-stone', 'price' => 1450, 'cat' => $braceletCat->id, 'img' => 'images/products/bracelets/moon-stone.jpg', 'color' => 'White', 'pdf' => true],
            ['name' => 'Bloodstone Bracelet', 'slug' => 'blood-stone', 'price' => 1000, 'cat' => $braceletCat->id, 'img' => 'images/products/bracelets/blood-stone.jpg', 'color' => 'Green', 'pdf' => true],
            ['name' => 'Howlite Bracelet', 'slug' => 'howlite', 'price' => 930, 'cat' => $braceletCat->id, 'img' => 'images/products/bracelets/howlite.jpg', 'color' => 'White', 'pdf' => true],
            ['name' => 'Pyrite Bracelet', 'slug' => 'pyrite', 'price' => 980, 'cat' => $braceletCat->id, 'img' => 'images/products/bracelets/pyrite.jpg', 'color' => 'Yellow', 'pdf' => true],
            ['name' => 'Kunzite Bracelet', 'slug' => 'kunzite', 'price' => 1400, 'cat' => $braceletCat->id, 'img' => 'images/products/bracelets/kunzite.jpg', 'color' => 'Pink', 'pdf' => true],
            ['name' => 'Moss Agate Bracelet', 'slug' => 'moss-agate', 'price' => 900, 'cat' => $braceletCat->id, 'img' => 'images/products/bracelets/moss-agate.jpg', 'color' => 'Green', 'pdf' => true],
            ['name' => 'Saat Mukhi Rudraksha Bracelet', 'slug' => '7-mukhi', 'price' => 950, 'cat' => $rudrakshaCat->id, 'img' => 'images/products/bracelets/7-mukhi.jpg', 'color' => 'Brown', 'pdf' => true],
            ['name' => 'Panch Mukhi Rudraksha Bracelet', 'slug' => '5-mukhi', 'price' => 850, 'cat' => $rudrakshaCat->id, 'img' => 'images/products/bracelets/5-mukhi.jpg', 'color' => 'Brown', 'pdf' => true],
            ['name' => 'Do Mukhi Rudraksha Bracelet', 'slug' => '2-mukhi', 'price' => 850, 'cat' => $rudrakshaCat->id, 'img' => 'images/products/bracelets/2-mukhi.jpg', 'color' => 'Brown', 'pdf' => true],
            ['name' => 'Clear Quartz Bracelet', 'slug' => 'clear-quartz', 'price' => 950, 'cat' => $braceletCat->id, 'img' => 'images/products/bracelets/clear-quartz.jpg', 'color' => 'Clear', 'pdf' => true],
            ['name' => 'Multi Fluorite', 'slug' => 'multi-fluorite', 'price' => 950, 'cat' => $braceletCat->id, 'img' => 'images/products/prod-green-jade-guasha.jpg', 'color' => 'Multicolor', 'pdf' => false],
            ['name' => 'Amazonite Bracelet', 'slug' => 'amazonite', 'price' => 1020, 'cat' => $braceletCat->id, 'img' => 'images/products/bracelets/amazonite.jpg', 'color' => 'Blue', 'pdf' => true],
        ];

        $giftProductIds = [];

        foreach ($priceList as $item) {
            $sku = 'DA-CATLG-' . strtoupper(str_replace('-', '', Str::limit($item['slug'], 12, '')));
            $productSlug = 'divine-aura-' . $item['slug'];

            $product = Product::updateOrCreate(
                ['sku' => $sku],
                [
                    'category_id' => $item['cat'],
                    'name' => $item['name'],
                    'slug' => $productSlug,
                    'short_description' => "Authentic {$item['name']} crafted & energized by Crystal ऊर्जा for daily clarity and harmony.",
                    'description' => "Hand-selected natural {$item['name']} curated under Crystal ऊर्जा's strict quality and authenticity standard.",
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

            ProductImage::updateOrCreate(
                ['product_id' => $product->id, 'is_primary' => true],
                [
                    'image_path' => $item['img'],
                    'alt_text' => $item['name'],
                    'sort_order' => 1,
                ]
            );

            $giftProductIds[] = $product->id;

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

            $giftProductIds[] = $product->id;

            ProductImage::updateOrCreate(
                ['product_id' => $product->id, 'is_primary' => true],
                [
                    'image_path' => $pack['img'],
                    'alt_text' => $pack['name'],
                    'sort_order' => 1,
                ]
            );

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

        // 2b. Sync Gifting Categories strictly to Crystal Bracelets & Tumbles
        if (Schema::hasTable('gifting_categories')) {
            $eligibleGiftIds = Product::active()
                ->where(function ($q) use ($giftProductIds, $braceletCat, $tumbleCat) {
                    $q->whereIn('id', $giftProductIds)
                        ->orWhereIn('category_id', [$braceletCat->id, $tumbleCat->id])
                        ->orWhere('name', 'like', '%Bracelet%')
                        ->orWhere('name', 'like', '%Tumbles%');
                })
                ->pluck('id')
                ->all();

            foreach (GiftingCategory::active()->get() as $giftingCategory) {
                $giftingCategory->products()->sync($eligibleGiftIds);
            }
        }

        // 3. Ensure Upcoming 7 Days of Default 40-Min ₹1,100 Consultation Slots Exist
        if (Schema::hasTable('consultation_slots')) {
            // Safely transition any existing unbooked legacy 50-min ₹1,100 slots to 40-min
            ConsultationSlot::where('duration_minutes', 50)
                ->where('price', 1100.00)
                ->where('is_booked', false)
                ->update(['duration_minutes' => 40]);

            for ($d = 0; $d < 7; $d++) {
                $dateStr = now()->addDays($d)->format('Y-m-d');
                foreach (ConsultationSlotController::DEFAULT_TIMES as $time) {
                    ConsultationSlot::firstOrCreate(
                        ['slot_date' => $dateStr, 'start_time' => $time],
                        [
                            'duration_minutes' => 40,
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
