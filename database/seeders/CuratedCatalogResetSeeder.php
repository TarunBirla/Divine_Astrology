<?php

namespace Database\Seeders;

use App\Http\Controllers\Admin\ConsultationSlotController;
use App\Models\Banner;
use App\Models\Category;
use App\Models\Certificate;
use App\Models\ChatbotProductIntention;
use App\Models\ChatbotProductMapping;
use App\Models\ConsultationSlot;
use App\Models\Crystal;
use App\Models\GiftingCategory;
use App\Models\Meaning;
use App\Models\NavigationItem;
use App\Models\Product;
use App\Models\ProductAttribute;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use App\Models\ShippingMethod;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class CuratedCatalogResetSeeder extends Seeder
{
    /**
     * Deletes ALL old catalog products, variants, categories, meanings, crystals,
     * and header mega-menu links, then seeds the exact curated catalog:
     * - 4 Product Types (Crystals Bracelets, Crystal Trees, Rudraksh / Rudraksh Bracelets, Crystal Stones)
     * - 6 Wellness Categories (Health & Wellness, Child, Career Growth, Financial Growth, Protection, Love & Harmony)
     * - All curated crystal bracelets, 4 crystal trees, 6 rudraksha items, and 7 weight-based crystal stones (50gm / 100gm)
     * - 4 theme-matched Home Hero Banners + Razorpay demo defaults
     */
    public function run(): void
    {
        DB::transaction(function () {
            $this->purgeOldCatalog();
            $this->seedAttributes();
            $categories = $this->seedCategories();
            $meanings = $this->seedMeanings();
            $crystals = $this->seedCrystals();
            $giftingCategories = $this->seedGiftingCategories();

            $seededProducts = $this->seedCuratedProducts($categories, $meanings, $crystals, $giftingCategories);
            $this->seedHeaderNavigation($categories, $meanings, $crystals, $giftingCategories);
            $this->seedThemeBanners();
            $this->syncShippingRates();
            $this->syncChatbotMappings($seededProducts);
            $this->ensureConsultationSlots();
            $this->ensureCertificates();
            $this->call(ProductTypeSeeder::class);
        });
    }

    private function purgeOldCatalog(): void
    {
        if (Schema::hasTable('product_type_product')) {
            DB::table('product_type_product')->delete();
        }
        if (Schema::hasTable('chatbot_product_mappings')) {
            ChatbotProductMapping::query()->delete();
        }
        if (Schema::hasTable('cart_items')) {
            DB::table('cart_items')->delete();
        }
        if (Schema::hasTable('wishlists')) {
            DB::table('wishlists')->delete();
        }
        if (Schema::hasTable('reviews')) {
            DB::table('reviews')->delete();
        }
        if (Schema::hasTable('product_meaning')) {
            DB::table('product_meaning')->delete();
        }
        if (Schema::hasTable('crystal_product')) {
            DB::table('crystal_product')->delete();
        }
        if (Schema::hasTable('gifting_category_product')) {
            DB::table('gifting_category_product')->delete();
        }
        if (Schema::hasTable('inventory_movements')) {
            DB::table('inventory_movements')->delete();
        }
        if (Schema::hasTable('product_variants')) {
            ProductVariant::query()->delete();
        }
        if (Schema::hasTable('product_images')) {
            ProductImage::query()->delete();
        }
        if (Schema::hasTable('products')) {
            Product::withTrashed()->forceDelete();
        }
        if (Schema::hasTable('categories')) {
            Category::withTrashed()->forceDelete();
        }
        if (Schema::hasTable('meanings')) {
            Meaning::withTrashed()->forceDelete();
        }
        if (Schema::hasTable('crystals')) {
            Crystal::withTrashed()->forceDelete();
        }
        if (Schema::hasTable('gifting_categories')) {
            GiftingCategory::withTrashed()->forceDelete();
        }
        if (Schema::hasTable('navigation_items')) {
            NavigationItem::query()->delete();
        }
    }

    private function seedAttributes(): void
    {
        foreach ([
            ['name' => 'Weight', 'slug' => 'weight'],
            ['name' => 'Bead Size', 'slug' => 'bead-size'],
            ['name' => 'Material', 'slug' => 'material'],
        ] as $attr) {
            ProductAttribute::updateOrCreate(['slug' => $attr['slug']], $attr);
        }
    }

    private function seedCategories(): array
    {
        $defs = [
            ['name' => 'Health and Wellness Crystals', 'slug' => 'health-and-wellness-crystals', 'description' => 'Natural crystals supporting vitality, emotional balance, and everyday wellbeing.', 'image' => 'images/products/bracelets/blood-stone.jpg', 'sort_order' => 1, 'is_featured' => true],
            ['name' => 'Child Crystals', 'slug' => 'child-crystals', 'description' => 'Gentle high-clarity stones for focus, joyful study, calm sleep, and tender protection.', 'image' => 'images/products/bracelets/multi-fluorite.jpg', 'sort_order' => 2, 'is_featured' => true],
            ['name' => 'Career Growth Crystals', 'slug' => 'career-growth-crystals', 'description' => 'Grounding & confidence stones aligned for leadership, momentum, and opportunity.', 'image' => 'images/products/bracelets/tiger-eye.jpg', 'sort_order' => 3, 'is_featured' => true],
            ['name' => 'Financial Growth Crystals', 'slug' => 'financial-growth-crystals', 'description' => 'Abundance crystals prized for wealth attraction, wise action, and prosperity.', 'image' => 'images/products/bracelets/pyrite.jpg', 'sort_order' => 4, 'is_featured' => true],
            ['name' => 'Protection Crystals', 'slug' => 'protection-crystals', 'description' => 'Shielding auric stones to ground negativity and guard your personal space.', 'image' => 'images/products/bracelets/black-tourmaline.jpg', 'sort_order' => 5, 'is_featured' => true],
            ['name' => 'Love and Harmony Crystals', 'slug' => 'love-and-harmony-crystals', 'description' => 'Heart-centered crystals inviting compassion, calm communication, and peaceful bonds.', 'image' => 'images/products/bracelets/rose-quartz.jpg', 'sort_order' => 6, 'is_featured' => true],
        ];

        $map = [];
        foreach ($defs as $row) {
            $map[$row['slug']] = Category::create($row + ['is_active' => true]);
        }

        return $map;
    }

    private function seedMeanings(): array
    {
        $defs = [
            ['name' => 'Health and Wellness', 'slug' => 'health-and-wellness-crystals', 'tagline' => 'Vitality, emotional balance & holistic well-being', 'icon' => 'heart', 'sort_order' => 1],
            ['name' => 'Child Crystals', 'slug' => 'child-crystals', 'tagline' => 'Gentle focus, joyful calm & nurturing energy', 'icon' => 'sparkles', 'sort_order' => 2],
            ['name' => 'Career Growth', 'slug' => 'career-growth-crystals', 'tagline' => 'Confidence, leadership & professional momentum', 'icon' => 'sun', 'sort_order' => 3],
            ['name' => 'Financial Growth', 'slug' => 'financial-growth-crystals', 'tagline' => 'Prosperity mindset & mindful abundance', 'icon' => 'sparkles', 'sort_order' => 4],
            ['name' => 'Protection', 'slug' => 'protection-crystals', 'tagline' => 'Auric shielding & energetic grounding', 'icon' => 'shield-check', 'sort_order' => 5],
            ['name' => 'Love and Harmony', 'slug' => 'love-and-harmony-crystals', 'tagline' => 'Compassion, warmth & peaceful relationships', 'icon' => 'heart', 'sort_order' => 6],
        ];

        $map = [];
        foreach ($defs as $row) {
            $map[$row['slug']] = Meaning::create($row + ['is_active' => true, 'is_featured' => true]);
        }

        return $map;
    }

    private function seedCrystals(): array
    {
        $defs = [
            ['Bloodstone', 'bloodstone', 'Deep Forest Green', 'Root & Heart', 'Earth', 'India'],
            ['Amazonite', 'amazonite', 'Aqua Teal', 'Heart & Throat', 'Water', 'Brazil'],
            ['Blue Apatite', 'blue-apatite', 'Ocean Blue', 'Throat & Third Eye', 'Air', 'Madagascar'],
            ['Petrified Wood', 'petrified-wood', 'Earthy Brown', 'Root', 'Earth', 'Indonesia'],
            ['Red Jasper', 'red-jasper', 'Terracotta Red', 'Root', 'Fire / Earth', 'India'],
            ['Multi Fluorite', 'multi-fluorite', 'Purple & Green', 'Heart & Third Eye', 'Air / Water', 'China'],
            ['Carnelian', 'carnelian', 'Sunset Orange', 'Sacral', 'Fire', 'India'],
            ['Sodalite', 'sodalite', 'Royal Blue', 'Throat & Third Eye', 'Air', 'Brazil'],
            ['Clear Quartz', 'clear-quartz', 'Crystal Clear', 'Crown', 'All Elements', 'Brazil'],
            ['Kunzite', 'kunzite', 'Lilac Pink', 'Heart', 'Water', 'Afghanistan'],
            ['Tree Agate', 'tree-agate', 'White & Moss Green', 'Heart', 'Earth', 'India'],
            ['Tiger Eye', 'tiger-eye', 'Golden Brown', 'Solar Plexus', 'Fire / Earth', 'South Africa'],
            ['Lepidolite', 'lepidolite', 'Dusty Violet', 'Crown & Heart', 'Water', 'Brazil'],
            ['Unakite', 'unakite', 'Moss & Peach', 'Heart', 'Earth', 'South Africa'],
            ['Vasonite', 'vasonite', 'Olive Sage', 'Root & Heart', 'Earth / Air', 'Pakistan'],
            ['Prehnite', 'prehnite', 'Apple Green', 'Heart & Solar Plexus', 'Earth', 'South Africa'],
            ['Pyrite', 'pyrite', 'Metallic Gold', 'Solar Plexus', 'Fire / Earth', 'Peru'],
            ['Amethyst', 'amethyst', 'Royal Violet', 'Crown & Third Eye', 'Air / Water', 'Brazil'],
            ['Green Aventurine', 'green-aventurine', 'Meadow Green', 'Heart', 'Earth', 'India'],
            ['Citrine', 'citrine', 'Golden Yellow', 'Solar Plexus', 'Fire', 'Brazil'],
            ['Black Tourmaline', 'black-tourmaline', 'Obsidian Black', 'Root', 'Earth', 'India & Brazil'],
            ['Labradorite', 'labradorite', 'Iridescent Grey', 'Third Eye', 'Water / Air', 'Madagascar'],
            ['Smoky Quartz', 'smoky-quartz', 'Smoky Brown', 'Root', 'Earth', 'Brazil'],
            ['Rainbow Moonstone', 'rainbow-moonstone', 'Pearlescent White', 'Crown & Sacral', 'Water', 'India'],
            ['Black Obsidian', 'black-obsidian', 'Glossy Black', 'Root', 'Earth / Fire', 'Mexico'],
            ['Rose Quartz', 'rose-quartz', 'Blush Pink', 'Heart', 'Water', 'Madagascar'],
            ['Lapis Lazuli', 'lapis-lazuli', 'Deep Ultramarine', 'Throat & Third Eye', 'Air / Water', 'Afghanistan'],
            ['Howlite', 'howlite', 'Porcelain White', 'Crown', 'Air', 'Canada'],
            ['Moss Agate', 'moss-agate', 'Botanical Green', 'Heart', 'Earth', 'India'],
            ['Selenite', 'selenite', 'Pearlescent White', 'Crown', 'Air / Ether', 'Morocco'],
            ['Feroza (Turquoise)', 'feroza', 'Sky Turquoise', 'Throat & Heart', 'Air / Water', 'Iran & Tibet'],
            ['Sulemani Hakik', 'sulemani-hakik', 'Banded Onyx', 'Root', 'Earth', 'India'],
            ['7 Chakra Blend', '7-chakra', 'Seven Chakra Colors', 'All 7 Chakras', 'All Elements', 'India & Brazil'],
        ];

        $map = [];
        foreach ($defs as $idx => [$name, $slug, $color, $chakra, $element, $origin]) {
            $map[$slug] = Crystal::create([
                'name' => $name,
                'slug' => $slug,
                'color' => $color,
                'chakra' => $chakra,
                'element' => $element,
                'origin' => $origin,
                'short_description' => "Authentic {$name} carefully handpicked and energized by Crystal ऊर्जा.",
                'traditional_associations' => "Traditionally revered in crystal healing for {$chakra} alignment and mindful clarity.",
                'properties' => "100% natural, untreated earth-mined {$name} crystal.",
                'sort_order' => $idx + 1,
                'is_featured' => $idx < 8,
                'is_active' => true,
            ]);
        }

        return $map;
    }

    private function seedGiftingCategories(): array
    {
        $defs = [
            ['name' => 'Corporate & Festive Hampers', 'slug' => 'corporate-gifts', 'occasion' => 'Corporate & Festive', 'description' => 'Handpicked crystal bracelet & stone gift hampers for milestones and celebrations.', 'sort_order' => 1],
            ['name' => 'Gifts for Her', 'slug' => 'gifts-for-her', 'occasion' => 'Personal', 'description' => 'Rose Quartz, Moonstone, Kunzite, and calming crystal gifts.', 'sort_order' => 2],
            ['name' => 'Gifts for Him', 'slug' => 'gifts-for-him', 'occasion' => 'Personal', 'description' => 'Pyrite, Tiger Eye, Black Tourmaline, and sacred Rudraksha bracelets.', 'sort_order' => 3],
            ['name' => 'Birthday & Anniversary', 'slug' => 'birthday-gift', 'occasion' => 'Celebration', 'description' => 'Meaningful intention crystals wrapped for cherished loved ones.', 'sort_order' => 4],
        ];

        $map = [];
        foreach ($defs as $row) {
            $map[$row['slug']] = GiftingCategory::updateOrCreate(
                ['slug' => $row['slug']],
                $row + ['is_active' => true, 'is_featured' => true]
            );
        }

        return $map;
    }

    private function seedCuratedProducts(array $categories, array $meanings, array $crystals, array $giftingCategories): array
    {
        $resolveCategoryId = function (array $meaningSlugs) use ($categories): int {
            $primary = $meaningSlugs[0] ?? 'health-and-wellness-crystals';

            return ($categories[$primary] ?? reset($categories))->id;
        };

        $allGiftingIds = collect($giftingCategories)->pluck('id')->all();
        $seeded = [];

        // 1. All Curated Crystal Bracelets mapped across the 6 "By Category" wellness collections
        $bracelets = [
            // Health and Wellness Crystals (7) + overlaps
            ['name' => 'Bloodstone Bracelet', 'slug' => 'bloodstone-bracelet', 'price' => 1000, 'img' => 'images/products/bracelets/blood-stone.jpg', 'crystal' => 'bloodstone', 'color' => 'Green', 'meanings' => ['health-and-wellness-crystals'], 'bestseller' => true],
            ['name' => 'Amazonite Bracelet', 'slug' => 'amazonite-bracelet', 'price' => 1020, 'img' => 'images/products/bracelets/amazonite.jpg', 'crystal' => 'amazonite', 'color' => 'Blue', 'meanings' => ['health-and-wellness-crystals']],
            ['name' => 'Blue Apatite Bracelet', 'slug' => 'blue-apatite-bracelet', 'price' => 1050, 'img' => 'images/products/bracelets/blue-apatite.jpg', 'crystal' => 'blue-apatite', 'color' => 'Blue', 'meanings' => ['health-and-wellness-crystals'], 'new' => true],
            ['name' => 'Petrified Wood Bracelet', 'slug' => 'petrified-wood-bracelet', 'price' => 980, 'img' => 'images/products/bracelets/petrified-wood.jpg', 'crystal' => 'petrified-wood', 'color' => 'Brown', 'meanings' => ['health-and-wellness-crystals'], 'new' => true],
            ['name' => 'Red Jasper Bracelet', 'slug' => 'red-jasper-bracelet', 'price' => 950, 'img' => 'images/products/bracelets/red-jasper.jpg', 'crystal' => 'red-jasper', 'color' => 'Red', 'meanings' => ['health-and-wellness-crystals', 'child-crystals']],
            ['name' => 'Multi Fluorite Bracelet', 'slug' => 'multi-fluorite-bracelet', 'price' => 950, 'img' => 'images/products/bracelets/multi-fluorite.jpg', 'crystal' => 'multi-fluorite', 'color' => 'Multicolor', 'meanings' => ['health-and-wellness-crystals', 'child-crystals'], 'trending' => true],
            ['name' => 'Carnelian Bracelet', 'slug' => 'carnelian-bracelet', 'price' => 900, 'img' => 'images/products/bracelets/carnelian.jpg', 'crystal' => 'carnelian', 'color' => 'Orange', 'meanings' => ['health-and-wellness-crystals', 'child-crystals', 'financial-growth-crystals'], 'bestseller' => true],
            // Child Crystals remaining (3)
            ['name' => 'Sodalite Bracelet', 'slug' => 'sodalite-bracelet', 'price' => 900, 'img' => 'images/products/bracelets/sodalite.jpg', 'crystal' => 'sodalite', 'color' => 'Blue', 'meanings' => ['child-crystals']],
            ['name' => 'Clear Quartz Bracelet', 'slug' => 'clear-quartz-bracelet', 'price' => 950, 'img' => 'images/products/bracelets/clear-quartz.jpg', 'crystal' => 'clear-quartz', 'color' => 'Clear', 'meanings' => ['child-crystals', 'love-and-harmony-crystals'], 'bestseller' => true],
            ['name' => 'Kunzite Bracelet', 'slug' => 'kunzite-bracelet', 'price' => 1400, 'img' => 'images/products/bracelets/kunzite.jpg', 'crystal' => 'kunzite', 'color' => 'Pink', 'meanings' => ['child-crystals']],
            // Career Growth Crystals (6)
            ['name' => 'Tree Agate Bracelet', 'slug' => 'tree-agate-bracelet', 'price' => 950, 'img' => 'images/products/bracelets/tree-agate.jpg', 'crystal' => 'tree-agate', 'color' => 'Green', 'meanings' => ['career-growth-crystals'], 'new' => true],
            ['name' => 'Tiger Eye Bracelet', 'slug' => 'tiger-eye-bracelet', 'price' => 900, 'img' => 'images/products/bracelets/tiger-eye.jpg', 'crystal' => 'tiger-eye', 'color' => 'Yellow', 'meanings' => ['career-growth-crystals'], 'bestseller' => true],
            ['name' => 'Lepidolite Bracelet', 'slug' => 'lepidolite-bracelet', 'price' => 1080, 'img' => 'images/products/bracelets/lepidolite.jpg', 'crystal' => 'lepidolite', 'color' => 'Purple', 'meanings' => ['career-growth-crystals'], 'new' => true],
            ['name' => 'Unakite Bracelet', 'slug' => 'unakite-bracelet', 'price' => 1000, 'img' => 'images/products/bracelets/unakite.jpg', 'crystal' => 'unakite', 'color' => 'Green', 'meanings' => ['career-growth-crystals']],
            ['name' => 'Vasonite Bracelet', 'slug' => 'vasonite-bracelet', 'price' => 1050, 'img' => 'images/products/bracelets/vasonite.jpg', 'crystal' => 'vasonite', 'color' => 'Green', 'meanings' => ['career-growth-crystals', 'love-and-harmony-crystals'], 'new' => true],
            ['name' => 'Prehnite Bracelet', 'slug' => 'prehnite-bracelet', 'price' => 1120, 'img' => 'images/products/bracelets/prehnite.jpg', 'crystal' => 'prehnite', 'color' => 'Green', 'meanings' => ['career-growth-crystals'], 'new' => true],
            // Financial Growth Crystals remaining (4)
            ['name' => 'Pyrite Bracelet', 'slug' => 'pyrite-bracelet', 'price' => 980, 'img' => 'images/products/bracelets/pyrite.jpg', 'crystal' => 'pyrite', 'color' => 'Yellow', 'meanings' => ['financial-growth-crystals'], 'bestseller' => true, 'trending' => true],
            ['name' => 'Amethyst Bracelet', 'slug' => 'amethyst-bracelet', 'price' => 1060, 'img' => 'images/products/bracelets/amethyst.jpg', 'crystal' => 'amethyst', 'color' => 'Purple', 'meanings' => ['financial-growth-crystals'], 'bestseller' => true],
            ['name' => 'Green Aventurine Bracelet', 'slug' => 'green-aventurine-bracelet', 'price' => 900, 'img' => 'images/products/bracelets/green-aventurine.jpg', 'crystal' => 'green-aventurine', 'color' => 'Green', 'meanings' => ['financial-growth-crystals'], 'bestseller' => true],
            ['name' => 'Citrine Bracelet', 'slug' => 'citrine-bracelet', 'price' => 1080, 'img' => 'images/products/bracelets/citrine.jpg', 'crystal' => 'citrine', 'color' => 'Yellow', 'meanings' => ['financial-growth-crystals'], 'trending' => true],
            // Protection Crystals (5)
            ['name' => 'Black Tourmaline Bracelet', 'slug' => 'black-tourmaline-bracelet', 'price' => 980, 'img' => 'images/products/bracelets/black-tourmaline.jpg', 'crystal' => 'black-tourmaline', 'color' => 'Black', 'meanings' => ['protection-crystals'], 'bestseller' => true],
            ['name' => 'Labradorite Bracelet', 'slug' => 'labradorite-bracelet', 'price' => 1100, 'img' => 'images/products/bracelets/labradorite.jpg', 'crystal' => 'labradorite', 'color' => 'Grey', 'meanings' => ['protection-crystals'], 'trending' => true],
            ['name' => 'Smoky Quartz Bracelet', 'slug' => 'smoky-quartz-bracelet', 'price' => 1150, 'img' => 'images/products/bracelets/smoky-quartz.jpg', 'crystal' => 'smoky-quartz', 'color' => 'Grey', 'meanings' => ['protection-crystals']],
            ['name' => 'Rainbow Moonstone Bracelet', 'slug' => 'rainbow-moonstone-bracelet', 'price' => 1450, 'img' => 'images/products/bracelets/moon-stone.jpg', 'crystal' => 'rainbow-moonstone', 'color' => 'White', 'meanings' => ['protection-crystals'], 'trending' => true],
            ['name' => 'Black Obsidian Bracelet', 'slug' => 'black-obsidian-bracelet', 'price' => 930, 'img' => 'images/products/bracelets/black-obsidian.jpg', 'crystal' => 'black-obsidian', 'color' => 'Black', 'meanings' => ['protection-crystals']],
            // Love and Harmony Crystals remaining (4)
            ['name' => 'Rose Quartz Bracelet', 'slug' => 'rose-quartz-bracelet', 'price' => 900, 'img' => 'images/products/bracelets/rose-quartz.jpg', 'crystal' => 'rose-quartz', 'color' => 'Pink', 'meanings' => ['love-and-harmony-crystals'], 'bestseller' => true, 'trending' => true],
            ['name' => 'Lapis Lazuli Bracelet', 'slug' => 'lapis-lazuli-bracelet', 'price' => 1020, 'img' => 'images/products/bracelets/lapis-lazuli.jpg', 'crystal' => 'lapis-lazuli', 'color' => 'Blue', 'meanings' => ['love-and-harmony-crystals']],
            ['name' => 'Howlite Bracelet', 'slug' => 'howlite-bracelet', 'price' => 930, 'img' => 'images/products/bracelets/howlite.jpg', 'crystal' => 'howlite', 'color' => 'White', 'meanings' => ['love-and-harmony-crystals']],
            ['name' => 'Moss Agate Bracelet', 'slug' => 'moss-agate-bracelet', 'price' => 900, 'img' => 'images/products/bracelets/moss-agate.jpg', 'crystal' => 'moss-agate', 'color' => 'Green', 'meanings' => ['love-and-harmony-crystals']],
        ];

        foreach ($bracelets as $idx => $item) {
            $sku = 'CU-BRC-' . strtoupper(str_replace('-', '', Str::limit($item['slug'], 10, ''))) . '-' . str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT);
            $product = Product::create([
                'category_id' => $resolveCategoryId($item['meanings']),
                'name' => $item['name'],
                'slug' => $item['slug'],
                'sku' => $sku,
                'short_description' => "Hand-selected 100% natural {$item['name']} energized by Crystal ऊर्जा.",
                'description' => "Crafted from genuine earth-mined beads, cleansed and blessed for everyday wear, energetic balance, and calm intention.",
                'color' => $item['color'],
                'material' => '100% Natural Crystal Beads (8mm)',
                'price' => (float) $item['price'],
                'compare_at_price' => (float) $item['price'] + 250,
                'stock_quantity' => 30,
                'low_stock_threshold' => 4,
                'track_inventory' => true,
                'has_variants' => false,
                'is_active' => true,
                'is_featured' => true,
                'is_bestseller' => ! empty($item['bestseller']),
                'is_new_arrival' => ! empty($item['new']),
                'is_trending' => ! empty($item['trending']),
                'rating_average' => 4.90,
                'reviews_count' => 10,
            ]);

            ProductImage::create([
                'product_id' => $product->id,
                'image_path' => $item['img'],
                'alt_text' => $item['name'],
                'is_primary' => true,
                'sort_order' => 1,
            ]);

            $product->meanings()->sync(collect($item['meanings'])->map(fn ($s) => $meanings[$s]->id)->all());
            if (isset($crystals[$item['crystal']])) {
                $product->crystals()->sync([$crystals[$item['crystal']]->id]);
            }
            $product->giftingCategories()->sync($allGiftingIds);
            $seeded[] = $product;
        }

        // 2. All 25 Handcrafted Crystal Trees (Uniform Rate: ₹1,399)
        $trees = [
            ['name' => '7 Chakra Crystal Tree', 'slug' => '7-chakra-crystal-tree', 'img' => 'images/products/trees/7-chakra-crystal-tree.jpg', 'color' => 'Multicolor', 'meanings' => ['health-and-wellness-crystals', 'love-and-harmony-crystals'], 'crystals' => ['7-chakra', 'amethyst', 'rose-quartz', 'citrine']],
            ['name' => 'Tiger Eye Crystal Tree', 'slug' => 'tiger-eye-crystal-tree', 'img' => 'images/products/trees/tiger-eye-crystal-tree.jpg', 'color' => 'Golden Brown', 'meanings' => ['career-growth-crystals'], 'crystals' => ['tiger-eye']],
            ['name' => 'Green Aventurine Crystal Tree', 'slug' => 'green-aventurine-crystal-tree', 'img' => 'images/products/trees/green-aventurine-crystal-tree.jpg', 'color' => 'Green', 'meanings' => ['financial-growth-crystals', 'health-and-wellness-crystals'], 'crystals' => ['green-aventurine']],
            ['name' => 'Rose Quartz Crystal Tree', 'slug' => 'rose-quartz-crystal-tree', 'img' => 'images/products/trees/rose-quartz-crystal-tree.jpg', 'color' => 'Pink', 'meanings' => ['love-and-harmony-crystals'], 'crystals' => ['rose-quartz']],
            ['name' => 'Amethyst Serenity Crystal Tree', 'slug' => 'amethyst-serenity-crystal-tree', 'img' => 'images/products/trees/amethyst-serenity-crystal-tree.jpg', 'color' => 'Purple', 'meanings' => ['financial-growth-crystals', 'health-and-wellness-crystals', 'protection-crystals'], 'crystals' => ['amethyst']],
            ['name' => 'Black Tourmaline Crystal Tree', 'slug' => 'black-tourmaline-crystal-tree', 'img' => 'images/products/trees/black-tourmaline-crystal-tree.jpg', 'color' => 'Black', 'meanings' => ['protection-crystals'], 'crystals' => ['black-tourmaline']],
            ['name' => 'Smoky Quartz Crystal Tree', 'slug' => 'smoky-quartz-crystal-tree', 'img' => 'images/products/trees/smoky-quartz-crystal-tree.jpg', 'color' => 'Grey', 'meanings' => ['protection-crystals'], 'crystals' => ['smoky-quartz']],
            ['name' => 'Citrine Crystal Tree', 'slug' => 'citrine-crystal-tree', 'img' => 'images/products/trees/citrine-crystal-tree.jpg', 'color' => 'Yellow', 'meanings' => ['financial-growth-crystals'], 'crystals' => ['citrine']],
            ['name' => 'Carnelian Crystal Tree', 'slug' => 'carnelian-crystal-tree', 'img' => 'images/products/trees/carnelian-crystal-tree.jpg', 'color' => 'Orange', 'meanings' => ['health-and-wellness-crystals', 'child-crystals', 'financial-growth-crystals'], 'crystals' => ['carnelian']],
            ['name' => 'Sulemani Hakik Crystal Tree', 'slug' => 'sulemani-hakik-crystal-tree', 'img' => 'images/products/trees/sulemani-hakik-crystal-tree.jpg', 'color' => 'Black & White', 'meanings' => ['protection-crystals'], 'crystals' => ['sulemani-hakik']],
            ['name' => 'Unakite Crystal Tree', 'slug' => 'unakite-crystal-tree', 'img' => 'images/products/trees/unakite-crystal-tree.jpg', 'color' => 'Green', 'meanings' => ['career-growth-crystals'], 'crystals' => ['unakite']],
            ['name' => 'Red Jasper Crystal Tree', 'slug' => 'red-jasper-crystal-tree', 'img' => 'images/products/trees/red-jasper-crystal-tree.jpg', 'color' => 'Red', 'meanings' => ['health-and-wellness-crystals', 'child-crystals'], 'crystals' => ['red-jasper']],
            ['name' => 'Feroza Crystal Tree', 'slug' => 'feroza-crystal-tree', 'img' => 'images/products/trees/feroza-crystal-tree.jpg', 'color' => 'Turquoise', 'meanings' => ['health-and-wellness-crystals', 'love-and-harmony-crystals'], 'crystals' => ['feroza']],
            ['name' => 'Labradorite Crystal Tree', 'slug' => 'labradorite-crystal-tree', 'img' => 'images/products/trees/labradorite-crystal-tree.jpg', 'color' => 'Grey', 'meanings' => ['protection-crystals'], 'crystals' => ['labradorite']],
            ['name' => 'Lapis Lazuli Crystal Tree', 'slug' => 'lapis-lazuli-crystal-tree', 'img' => 'images/products/trees/lapis-lazuli-crystal-tree.jpg', 'color' => 'Blue', 'meanings' => ['love-and-harmony-crystals'], 'crystals' => ['lapis-lazuli']],
            ['name' => 'Black Obsidian Crystal Tree', 'slug' => 'black-obsidian-crystal-tree', 'img' => 'images/products/trees/black-obsidian-crystal-tree.jpg', 'color' => 'Black', 'meanings' => ['protection-crystals'], 'crystals' => ['black-obsidian']],
            ['name' => 'Bloodstone Crystal Tree', 'slug' => 'bloodstone-crystal-tree', 'img' => 'images/products/trees/bloodstone-crystal-tree.jpg', 'color' => 'Green', 'meanings' => ['health-and-wellness-crystals'], 'crystals' => ['bloodstone']],
            ['name' => 'Sodalite Crystal Tree', 'slug' => 'sodalite-crystal-tree', 'img' => 'images/products/trees/sodalite-crystal-tree.jpg', 'color' => 'Blue', 'meanings' => ['child-crystals'], 'crystals' => ['sodalite']],
            ['name' => 'Rainbow Moonstone Crystal Tree', 'slug' => 'rainbow-moonstone-crystal-tree', 'img' => 'images/products/trees/rainbow-moonstone-crystal-tree.jpg', 'color' => 'White', 'meanings' => ['protection-crystals'], 'crystals' => ['rainbow-moonstone']],
            ['name' => 'Howlite Crystal Tree', 'slug' => 'howlite-crystal-tree', 'img' => 'images/products/trees/howlite-crystal-tree.jpg', 'color' => 'White', 'meanings' => ['love-and-harmony-crystals'], 'crystals' => ['howlite']],
            ['name' => 'Pyrite Crystal Tree', 'slug' => 'pyrite-crystal-tree', 'img' => 'images/products/trees/pyrite-crystal-tree.jpg', 'color' => 'Gold', 'meanings' => ['financial-growth-crystals'], 'crystals' => ['pyrite']],
            ['name' => 'Clear Quartz Crystal Tree', 'slug' => 'clear-quartz-crystal-tree', 'img' => 'images/products/trees/clear-quartz-crystal-tree.jpg', 'color' => 'Clear', 'meanings' => ['child-crystals', 'love-and-harmony-crystals'], 'crystals' => ['clear-quartz']],
            ['name' => 'Kunzite Crystal Tree', 'slug' => 'kunzite-crystal-tree', 'img' => 'images/products/trees/kunzite-crystal-tree.jpg', 'color' => 'Pink', 'meanings' => ['child-crystals'], 'crystals' => ['kunzite']],
            ['name' => 'Raw Pyrite Cluster Crystal Tree', 'slug' => 'raw-pyrite-cluster-crystal-tree', 'img' => 'images/products/trees/raw-pyrite-cluster-crystal-tree.jpg', 'color' => 'Metallic Gold', 'meanings' => ['financial-growth-crystals', 'career-growth-crystals'], 'crystals' => ['pyrite']],
            ['name' => 'Moss Agate Crystal Tree', 'slug' => 'moss-agate-crystal-tree', 'img' => 'images/products/trees/moss-agate-crystal-tree.jpg', 'color' => 'Green', 'meanings' => ['love-and-harmony-crystals'], 'crystals' => ['moss-agate']],
        ];

        foreach ($trees as $idx => $item) {
            $product = Product::create([
                'category_id' => $resolveCategoryId($item['meanings']),
                'name' => $item['name'],
                'slug' => $item['slug'],
                'sku' => 'CU-TRE-' . str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT),
                'short_description' => "Artisanal wire-wrapped {$item['name']} crafted with genuine crystal tumble leaves.",
                'description' => "Designed for meditation tables, office desks, and living spaces to radiate continuous harmony, clarity, and prosperity.",
                'color' => $item['color'],
                'material' => 'Natural Gemstone Tumbles & Craft Wire',
                'price' => 1399.00,
                'compare_at_price' => 1799.00,
                'stock_quantity' => 20,
                'low_stock_threshold' => 3,
                'track_inventory' => true,
                'has_variants' => false,
                'is_active' => true,
                'is_featured' => true,
                'is_new_arrival' => true,
                'is_trending' => true,
                'rating_average' => 4.95,
                'reviews_count' => 12,
            ]);

            ProductImage::create([
                'product_id' => $product->id,
                'image_path' => $item['img'],
                'alt_text' => $item['name'],
                'is_primary' => true,
                'sort_order' => 1,
            ]);

            $product->meanings()->sync(collect($item['meanings'])->map(fn ($s) => $meanings[$s]->id)->all());
            $product->crystals()->sync(collect($item['crystals'])->map(fn ($s) => $crystals[$s]->id)->all());
            $seeded[] = $product;
        }

        // 3. Rudraksh / Rudraksh Bracelets (6)
        $rudrakshaItems = [
            ['name' => 'Saat Mukhi Rudraksha Bracelet', 'slug' => 'saat-mukhi-rudraksha-bracelet', 'price' => 950, 'img' => 'images/products/bracelets/7-mukhi.jpg', 'meanings' => ['financial-growth-crystals', 'protection-crystals']],
            ['name' => 'Panch Mukhi Rudraksha Bracelet', 'slug' => 'panch-mukhi-rudraksha-bracelet', 'price' => 850, 'img' => 'images/products/bracelets/5-mukhi.jpg', 'meanings' => ['health-and-wellness-crystals', 'child-crystals']],
            ['name' => 'Do Mukhi Rudraksha Bracelet', 'slug' => 'do-mukhi-rudraksha-bracelet', 'price' => 850, 'img' => 'images/products/bracelets/2-mukhi.jpg', 'meanings' => ['love-and-harmony-crystals']],
            ['name' => 'Panch Mukhi Natural Rudraksha Bead', 'slug' => 'panch-mukhi-natural-rudraksha', 'price' => 550, 'img' => 'images/products/rudraksha/5-mukhi-bead.jpg', 'meanings' => ['health-and-wellness-crystals', 'protection-crystals']],
            ['name' => 'Saat Mukhi Natural Rudraksha Bead', 'slug' => 'saat-mukhi-natural-rudraksha', 'price' => 750, 'img' => 'images/products/rudraksha/7-mukhi-bead.jpg', 'meanings' => ['financial-growth-crystals', 'career-growth-crystals']],
            ['name' => 'Do Mukhi Natural Rudraksha Bead', 'slug' => 'do-mukhi-natural-rudraksha', 'price' => 650, 'img' => 'images/products/rudraksha/2-mukhi-bead.jpg', 'meanings' => ['love-and-harmony-crystals']],
        ];

        foreach ($rudrakshaItems as $idx => $item) {
            $product = Product::create([
                'category_id' => $resolveCategoryId($item['meanings']),
                'name' => $item['name'],
                'slug' => $item['slug'],
                'sku' => 'CU-RUD-0' . ($idx + 1),
                'short_description' => "Authentic sacred {$item['name']} verified for natural mukhi grooves.",
                'description' => "Genuine botanical Rudraksha seed/bracelet curated with traditional reverence for meditation, protection, and inner stillness.",
                'color' => 'Brown',
                'material' => 'Authentic Natural Rudraksha',
                'price' => (float) $item['price'],
                'compare_at_price' => (float) $item['price'] + 200,
                'stock_quantity' => 25,
                'low_stock_threshold' => 4,
                'track_inventory' => true,
                'has_variants' => false,
                'is_active' => true,
                'is_featured' => true,
                'is_bestseller' => $idx < 3,
                'rating_average' => 4.92,
                'reviews_count' => 9,
            ]);

            ProductImage::create([
                'product_id' => $product->id,
                'image_path' => $item['img'],
                'alt_text' => $item['name'],
                'is_primary' => true,
                'sort_order' => 1,
            ]);

            $product->meanings()->sync(collect($item['meanings'])->map(fn ($s) => $meanings[$s]->id)->all());
            if (str_contains($item['name'], 'Bracelet')) {
                $product->giftingCategories()->sync($allGiftingIds);
            }
            $seeded[] = $product;
        }

        // 4. Exact 7 Weight-Based Crystal Stones (50gm & 100gm variants)
        $stones = [
            ['name' => 'Rose Quartz Crystal Stone', 'slug' => 'rose-quartz-crystal-stone', 'p50' => 399, 'p100' => 699, 'img' => 'images/products/stones/rose-quartz.jpg', 'crystal' => 'rose-quartz', 'color' => 'Pink', 'meanings' => ['love-and-harmony-crystals']],
            ['name' => 'Carnelian Crystal Stone', 'slug' => 'carnelian-crystal-stone', 'p50' => 349, 'p100' => 649, 'img' => 'images/products/stones/carnelian.jpg', 'crystal' => 'carnelian', 'color' => 'Orange', 'meanings' => ['health-and-wellness-crystals', 'child-crystals', 'financial-growth-crystals']],
            ['name' => 'Green Aventurine Crystal Stone', 'slug' => 'green-aventurine-crystal-stone', 'p50' => 399, 'p100' => 699, 'img' => 'images/products/stones/green-aventurine.jpg', 'crystal' => 'green-aventurine', 'color' => 'Green', 'meanings' => ['financial-growth-crystals', 'health-and-wellness-crystals']],
            ['name' => 'Pyrite Crystal Stone', 'slug' => 'pyrite-crystal-stone', 'p50' => 449, 'p100' => 849, 'img' => 'images/products/stones/pyrite.jpg', 'crystal' => 'pyrite', 'color' => 'Yellow', 'meanings' => ['financial-growth-crystals', 'career-growth-crystals']],
            ['name' => 'Clear Quartz Crystal Stone', 'slug' => 'clear-quartz-crystal-stone', 'p50' => 349, 'p100' => 649, 'img' => 'images/products/stones/clear-quartz.jpg', 'crystal' => 'clear-quartz', 'color' => 'Clear', 'meanings' => ['child-crystals', 'love-and-harmony-crystals']],
            ['name' => 'Selenite Crystal Stone', 'slug' => 'selenite-crystal-stone', 'p50' => 299, 'p100' => 549, 'img' => 'images/products/stones/selenite.jpg', 'crystal' => 'selenite', 'color' => 'White', 'meanings' => ['protection-crystals', 'health-and-wellness-crystals']],
            ['name' => 'Amethyst Crystal Stone', 'slug' => 'amethyst-crystal-stone', 'p50' => 399, 'p100' => 699, 'img' => 'images/products/stones/amethyst.jpg', 'crystal' => 'amethyst', 'color' => 'Purple', 'meanings' => ['financial-growth-crystals', 'protection-crystals']],
        ];

        foreach ($stones as $idx => $pack) {
            $skuBase = 'CU-STN-0' . ($idx + 1);
            $product = Product::create([
                'category_id' => $resolveCategoryId($pack['meanings']),
                'name' => $pack['name'],
                'slug' => $pack['slug'],
                'sku' => $skuBase,
                'short_description' => "Polished natural {$pack['name']} available in 50gm and 100gm energised packs.",
                'description' => "100% genuine tumbled {$pack['name']} carefully cleansed for pocket carry, crystal grids, bedside calm, and gifting.",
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
                'rating_average' => 4.92,
                'reviews_count' => 8,
            ]);

            ProductImage::create([
                'product_id' => $product->id,
                'image_path' => $pack['img'],
                'alt_text' => $pack['name'],
                'is_primary' => true,
                'sort_order' => 1,
            ]);

            foreach ([['50gm', $pack['p50']], ['100gm', $pack['p100']]] as [$wtLabel, $wtPrice]) {
                ProductVariant::create([
                    'product_id' => $product->id,
                    'name' => $wtLabel,
                    'sku' => $skuBase . '-' . strtoupper($wtLabel),
                    'attributes' => ['weight' => $wtLabel],
                    'price' => (float) $wtPrice,
                    'compare_at_price' => (float) $wtPrice + 150,
                    'stock_quantity' => 25,
                    'is_active' => true,
                ]);
            }

            $product->meanings()->sync(collect($pack['meanings'])->map(fn ($s) => $meanings[$s]->id)->all());
            if (isset($crystals[$pack['crystal']])) {
                $product->crystals()->sync([$crystals[$pack['crystal']]->id]);
            }
            $product->giftingCategories()->sync($allGiftingIds);
            $seeded[] = $product;
        }

        return $seeded;
    }

    private function seedHeaderNavigation(array $categories, array $meanings, array $crystals, array $giftingCategories): void
    {
        $catRoot = NavigationItem::create([
            'title' => 'By Category',
            'slug' => 'by-category',
            'url' => '/shop-by-category',
            'group_key' => 'category',
            'columns' => 2,
            'sort_order' => 1,
            'is_active' => true,
        ]);

        foreach (array_values($categories) as $idx => $cat) {
            NavigationItem::create([
                'parent_id' => $catRoot->id,
                'title' => $cat->name,
                'slug' => $cat->slug,
                'url' => '/category/' . $cat->slug,
                'group_key' => 'category',
                'columns' => 1,
                'sort_order' => $idx + 1,
                'is_active' => true,
            ]);
        }

        $meaningRoot = NavigationItem::create([
            'title' => 'By Meaning',
            'slug' => 'by-meaning',
            'url' => '/shop-by-meaning',
            'group_key' => 'meaning',
            'columns' => 2,
            'sort_order' => 2,
            'is_active' => false,
        ]);

        foreach (array_values($meanings) as $idx => $meaning) {
            NavigationItem::create([
                'parent_id' => $meaningRoot->id,
                'title' => $meaning->name,
                'slug' => $meaning->slug,
                'url' => '/meaning/' . $meaning->slug,
                'group_key' => 'meaning',
                'columns' => 1,
                'sort_order' => $idx + 1,
                'is_active' => false,
            ]);
        }

        $crystalRoot = NavigationItem::create([
            'title' => 'By Crystals',
            'slug' => 'by-crystals',
            'url' => '/crystals',
            'group_key' => 'crystal',
            'columns' => 5,
            'sort_order' => 3,
            'is_active' => false,
        ]);

        foreach (array_values($crystals) as $idx => $crystal) {
            NavigationItem::create([
                'parent_id' => $crystalRoot->id,
                'title' => $crystal->name,
                'slug' => $crystal->slug,
                'url' => '/crystal/' . $crystal->slug,
                'group_key' => 'crystal',
                'columns' => 1,
                'sort_order' => $idx + 1,
                'is_active' => false,
            ]);
        }

        $giftingRoot = NavigationItem::create([
            'title' => 'Gifting',
            'slug' => 'gifting',
            'url' => '/gifting',
            'group_key' => 'gifting',
            'columns' => 4,
            'sort_order' => 4,
            'is_active' => true,
        ]);

        foreach (array_values($giftingCategories) as $idx => $gift) {
            NavigationItem::create([
                'parent_id' => $giftingRoot->id,
                'title' => $gift->name,
                'slug' => $gift->slug,
                'url' => '/gifting/' . $gift->slug,
                'group_key' => 'gifting',
                'columns' => 1,
                'sort_order' => $idx + 1,
                'is_active' => true,
            ]);
        }
    }

    private function seedThemeBanners(): void
    {
        if (! Schema::hasTable('banners')) {
            return;
        }

        Banner::query()->delete();

        $banners = [
            [
                'title' => 'Guidance Beyond the Ordinary',
                'subtitle' => 'Shop ethically sourced crystal bracelets, energized stones, and sacred Rudraksha curated for everyday calm and clarity.',
                'badge_text' => 'New Sacred Collection',
                'button_text' => 'Shop Bracelets',
                'button_url' => '/shop?q=Bracelet',
                'image_path' => 'images/banners/hero-1.jpg',
                'placement' => 'hero',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'title' => 'Sacred Crystals & Intentional Luxury',
                'subtitle' => 'Choose natural 50gm and 100gm crystal stones — Rose Quartz, Pyrite, Amethyst, Selenite & Carnelian for your personal space.',
                'badge_text' => 'Crystal Stones • 50gm & 100gm',
                'button_text' => 'Shop Crystal Stones',
                'button_url' => '/shop?q=Crystal+Stone',
                'image_path' => 'images/banners/hero-2.jpg',
                'placement' => 'hero',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'title' => 'Handcrafted Crystal Trees for Prosperity',
                'subtitle' => 'Invite abundance, peace, and balanced energy into your home and workspace with 7 Chakra, Citrine & Rose Quartz crystal trees.',
                'badge_text' => 'Crystal Trees • ₹1,399',
                'button_text' => 'Explore Crystal Trees',
                'button_url' => '/shop?q=Crystal+Tree',
                'image_path' => 'images/banners/hero-3.jpg',
                'placement' => 'hero',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'title' => 'Authentic Rudraksha & Spiritual Guidance',
                'subtitle' => 'Connect with certified Do, Panch, and Saat Mukhi Rudraksha beads or schedule a personal crystal consultation with Ankita Garg.',
                'badge_text' => 'Rudraksha & Consultations',
                'button_text' => 'Shop Rudraksha',
                'button_url' => '/shop?q=Rudraksha',
                'image_path' => 'images/banners/hero-4.jpg',
                'placement' => 'hero',
                'sort_order' => 4,
                'is_active' => true,
            ],
        ];

        foreach ($banners as $b) {
            Banner::create($b);
        }
    }

    private function syncShippingRates(): void
    {
        if (! Schema::hasTable('shipping_methods')) {
            return;
        }

        ShippingMethod::updateOrCreate(
            ['code' => 'standard'],
            [
                'name' => 'Standard Prepaid Shipping',
                'description' => 'Domestic prepaid shipping across India — FREE for orders ₹1,499 and above; flat ₹70 below ₹1,499.',
                'cost' => 70.00,
                'free_above_amount' => 1499.00,
                'estimated_days' => '4–7 business days',
                'is_active' => true,
                'sort_order' => 1,
            ]
        );

        ShippingMethod::where('code', 'express')->update(['is_active' => false]);
    }

    private function syncChatbotMappings(array $products): void
    {
        if (! Schema::hasTable('chatbot_product_intentions') || ! Schema::hasTable('chatbot_product_mappings')) {
            return;
        }

        $intentions = ChatbotProductIntention::all()->keyBy('slug');
        if ($intentions->isEmpty()) {
            return;
        }

        $mapRules = [
            'positive-energy' => ['7 Chakra', 'Clear Quartz', 'Selenite', 'Multi Fluorite'],
            'love-relationships' => ['Rose Quartz', 'Howlite', 'Moss Agate', 'Do Mukhi'],
            'peace-meditation' => ['Amethyst', 'Lepidolite', 'Howlite', 'Selenite', 'Sodalite'],
            'growth-abundance' => ['Pyrite', 'Citrine', 'Green Aventurine', 'Saat Mukhi', 'Tree Agate'],
            'protection' => ['Black Tourmaline', 'Black Obsidian', 'Labradorite', 'Smoky Quartz', 'Rainbow Moonstone'],
            'confidence' => ['Tiger Eye', 'Carnelian', 'Citrine', 'Red Jasper', 'Bloodstone'],
            'focus' => ['Multi Fluorite', 'Sodalite', 'Blue Apatite', 'Clear Quartz', 'Tiger Eye'],
            'gifting' => ['Bracelet', 'Crystal Stone', 'Crystal Tree'],
        ];

        foreach ($mapRules as $slug => $terms) {
            $intention = $intentions->get($slug);
            if (! $intention) {
                continue;
            }
            $order = 1;
            foreach ($products as $product) {
                foreach ($terms as $term) {
                    if (stripos($product->name, $term) !== false) {
                        ChatbotProductMapping::updateOrCreate(
                            ['intention_id' => $intention->id, 'product_id' => $product->id],
                            [
                                'priority_order' => $order++,
                                'recommendation_note' => 'Matched curated Crystal ऊर्जा collection.',
                                'is_active' => true,
                            ]
                        );
                        break;
                    }
                }
            }
        }
    }

    private function ensureConsultationSlots(): void
    {
        if (! Schema::hasTable('consultation_slots')) {
            return;
        }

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

    private function ensureCertificates(): void
    {
        if (! Schema::hasTable('certificates')) {
            return;
        }

        foreach (ShowcaseUpgradeSeeder::certificateDefinitions() as $cert) {
            Certificate::updateOrCreate(
                ['slug' => $cert['slug']],
                $cert
            );
        }
    }
}
