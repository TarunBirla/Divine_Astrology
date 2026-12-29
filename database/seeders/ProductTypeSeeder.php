<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Crystal;
use App\Models\Meaning;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class ProductTypeSeeder extends Seeder
{
    /**
     * Seeds the 4 Product Types (WITHOUT adding or modifying Categories) and ensures
     * every PDF catalogue item (Bracelets, Trees, Rudraksha, Tumbled Stones, Raw Crystals,
     * Healing Wands & Selenite) exists with its real physical photo and is attached to
     * the right Product Type.
     */
    public function run(): void
    {
        if (! Schema::hasTable('product_types') || ! Schema::hasTable('product_type_product')) {
            return;
        }

        $types = $this->seedProductTypes();
        $this->seedAdditionalPdfProducts($types);
        $this->attachExistingProducts($types);
        $this->reconcileSixCuratedCategories();
    }

    public function seedTypesAndAttachExisting(): void
    {
        if (! Schema::hasTable('product_types') || ! Schema::hasTable('product_type_product')) {
            return;
        }

        $types = $this->seedProductTypes();
        $this->attachExistingProducts($types);
    }

    private function seedAdditionalPdfProducts(array $types): void
    {

        $existingCats = Category::pluck('id', 'slug')->all();
        $fallbackCatId = $existingCats['health-and-wellness-crystals']
            ?? Category::value('id');
        $existingMeanings = Schema::hasTable('meanings') ? Meaning::pluck('id', 'slug')->all() : [];
        $existingCrystals = Schema::hasTable('crystals') ? Crystal::pluck('id', 'slug')->all() : [];

        // 1. Additional PDF Bracelets (Sulemani Hakik & Feroza) if missing — strictly under Product Types, not the 6 categories
        $extraBracelets = [
            ['Sulemani Hakik Bracelet', 'sulemani-hakik-bracelet', 950, 'images/products/bracelets/sulemani-hakik.jpg', 'sulemani-hakik', 'Black & White', []],
            ['Feroza Bracelet', 'feroza-bracelet', 950, 'images/products/bracelets/feroza.jpg', 'feroza', 'Turquoise', []],
        ];

        foreach ($extraBracelets as $idx => [$name, $slug, $price, $img, $crystalSlug, $color, $mSlugs]) {
            $product = $this->ensureProductWithImage(
                $slug,
                [
                    'category_id' => $this->resolveExistingCategoryId($mSlugs, $existingCats, $fallbackCatId),
                    'name' => $name,
                    'sku' => 'PDF-BRC-' . str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT),
                    'short_description' => "Hand-selected 100% natural {$name} from our crystal bracelet catalogue.",
                    'description' => "Genuine earth-mined {$name}, energized and crafted for comfortable daily wear and spiritual alignment.",
                    'color' => $color,
                    'material' => '100% Natural Crystal Beads (8mm)',
                    'price' => (float) $price,
                    'compare_at_price' => (float) $price + 250,
                    'stock_quantity' => 30,
                    'low_stock_threshold' => 4,
                    'track_inventory' => true,
                    'has_variants' => false,
                    'is_active' => true,
                    'is_featured' => true,
                    'rating_average' => 4.90,
                    'reviews_count' => 8,
                ],
                $img,
                $mSlugs,
                $crystalSlug,
                $existingMeanings,
                $existingCrystals
            );

            $types['crystals-bracelets']->products()->syncWithoutDetaching([$product->id]);
        }

        // 2. 29 Tumbled Stones from PDF Catalogue -> Crystal Stones
        $tumbles = [
            ['Green Aventurine Tumble', 'green-aventurine-tumble', 'images/products/tumbles/green-aventurine-tumble.jpg', 'green-aventurine', 'Green', ['financial-growth-crystals']],
            ['Tiger Eye Tumble', 'tiger-eye-tumble', 'images/products/tumbles/tiger-eye-tumble.jpg', 'tiger-eye', 'Golden Brown', ['career-growth-crystals']],
            ['Amethyst Tumble', 'amethyst-tumble', 'images/products/tumbles/amethyst-tumble.jpg', 'amethyst', 'Purple', ['financial-growth-crystals']],
            ['Rose Quartz Tumble', 'rose-quartz-tumble', 'images/products/tumbles/rose-quartz-tumble.jpg', 'rose-quartz', 'Pink', ['love-and-harmony-crystals']],
            ['Citrine Tumble', 'citrine-tumble', 'images/products/tumbles/citrine-tumble.jpg', 'citrine', 'Yellow', ['financial-growth-crystals']],
            ['Clear Quartz Tumble', 'clear-quartz-tumble', 'images/products/tumbles/clear-quartz-tumble.jpg', 'clear-quartz', 'Clear', ['child-crystals', 'love-and-harmony-crystals']],
            ['Multi Fluorite Tumble', 'multi-fluorite-tumble', 'images/products/tumbles/multi-fluorite-tumble.jpg', 'multi-fluorite', 'Multicolor', ['health-and-wellness-crystals', 'child-crystals']],
            ['Sulemani Hakik Tumble', 'sulemani-hakik-tumble', 'images/products/tumbles/sulemani-hakik-tumble.jpg', 'sulemani-hakik', 'Black & White', []],
            ['Carnelian Tumble', 'carnelian-tumble', 'images/products/tumbles/carnelian-tumble.jpg', 'carnelian', 'Orange', ['health-and-wellness-crystals', 'child-crystals', 'financial-growth-crystals']],
            ['Red Jasper Tumble', 'red-jasper-tumble', 'images/products/tumbles/red-jasper-tumble.jpg', 'red-jasper', 'Red', ['health-and-wellness-crystals', 'child-crystals']],
            ['Unakite Tumble', 'unakite-tumble', 'images/products/tumbles/unakite-tumble.jpg', 'unakite', 'Green', ['career-growth-crystals']],
            ['Labradorite Tumble', 'labradorite-tumble', 'images/products/tumbles/labradorite-tumble.jpg', 'labradorite', 'Grey', ['protection-crystals']],
            ['Feroza Tumble', 'feroza-tumble', 'images/products/tumbles/feroza-tumble.jpg', 'feroza', 'Turquoise', []],
            ['Lapis Lazuli Tumble', 'lapis-lazuli-tumble', 'images/products/tumbles/lapis-lazuli-tumble.jpg', 'lapis-lazuli', 'Blue', ['love-and-harmony-crystals']],
            ['Black Obsidian Tumble', 'black-obsidian-tumble', 'images/products/tumbles/black-obsidian-tumble.jpg', 'black-obsidian', 'Black', ['protection-crystals']],
            ['Sodalite Tumble', 'sodalite-tumble', 'images/products/tumbles/sodalite-tumble.jpg', 'sodalite', 'Blue', ['child-crystals']],
            ['Moonstone Tumble', 'moonstone-tumble', 'images/products/tumbles/moonstone-tumble.jpg', 'rainbow-moonstone', 'White', ['protection-crystals']],
            ['Bloodstone Tumble', 'bloodstone-tumble', 'images/products/tumbles/bloodstone-tumble.jpg', 'bloodstone', 'Green', ['health-and-wellness-crystals']],
            ['Howlite Tumble', 'howlite-tumble', 'images/products/tumbles/howlite-tumble.jpg', 'howlite', 'White', ['love-and-harmony-crystals']],
            ['Moss Agate Tumble', 'moss-agate-tumble', 'images/products/tumbles/moss-agate-tumble.jpg', 'moss-agate', 'Green', ['love-and-harmony-crystals']],
            ['Amazonite Tumble', 'amazonite-tumble', 'images/products/tumbles/amazonite-tumble.jpg', 'amazonite', 'Aqua Teal', ['health-and-wellness-crystals']],
            ['Pink Kunzite Tumble', 'pink-kunzite-tumble', 'images/products/tumbles/pink-kunzite-tumble.jpg', 'kunzite', 'Pink', []],
            ['Blue Apatite Tumble', 'blue-apatite-tumble', 'images/products/tumbles/blue-apatite-tumble.jpg', 'blue-apatite', 'Blue', []],
            ['Petrified Wood Tumble', 'petrified-wood-tumble', 'images/products/tumbles/petrified-wood-tumble.jpg', 'petrified-wood', 'Brown', []],
            ['Lepidolite Tumble', 'lepidolite-tumble', 'images/products/tumbles/lepidolite-tumble.jpg', 'lepidolite', 'Purple', []],
            ['Vasonite Tumble', 'vasonite-tumble', 'images/products/tumbles/vasonite-tumble.jpg', 'vasonite', 'Green', []],
            ['Prehnite Tumble', 'prehnite-tumble', 'images/products/tumbles/prehnite-tumble.jpg', 'prehnite', 'Green', []],
            ['Black Tourmaline Tumble', 'black-tourmaline-tumble', 'images/products/tumbles/black-tourmaline-tumble.jpg', 'black-tourmaline', 'Black', []],
            ['Smoky Quartz Tumble', 'smoky-quartz-tumble', 'images/products/tumbles/smoky-quartz-tumble.jpg', 'smoky-quartz', 'Brown', []],
        ];

        foreach ($tumbles as $idx => [$name, $slug, $img, $crystalSlug, $color, $mSlugs]) {
            $product = $this->ensureProductWithImage(
                $slug,
                [
                    'category_id' => $this->resolveExistingCategoryId($mSlugs, $existingCats, $fallbackCatId),
                    'name' => $name,
                    'sku' => 'PDF-TMB-' . str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT),
                    'short_description' => "Polished natural {$name} for pocket carry, crystal grids, and bedside calm.",
                    'description' => "Genuine tumbled {$name} carefully cleansed and finished for daily mindfulness, meditation, and sacred gifting.",
                    'color' => $color,
                    'material' => '100% Natural Tumbled Crystal Stone',
                    'price' => 399.00,
                    'compare_at_price' => 549.00,
                    'stock_quantity' => 35,
                    'low_stock_threshold' => 5,
                    'track_inventory' => true,
                    'has_variants' => false,
                    'is_active' => true,
                    'is_featured' => $idx < 6,
                    'rating_average' => 4.90,
                    'reviews_count' => 7,
                ],
                $img,
                $mSlugs,
                $crystalSlug,
                $existingMeanings,
                $existingCrystals
            );

            $types['crystal-stones']->products()->syncWithoutDetaching([$product->id]);
        }

        // 3. 11 Raw Natural Crystals & Clusters + 4 Healing Wands & Selenite -> Crystal Stones
        $rawAndWands = [
            ['Amethyst Cluster', 'amethyst-cluster', 1199, 'images/products/raw/amethyst-cluster.jpg', 'amethyst', 'Purple', ['financial-growth-crystals']],
            ['Rose Quartz Raw', 'rose-quartz-raw', 599, 'images/products/raw/rose-quartz-raw.jpg', 'rose-quartz', 'Pink', ['love-and-harmony-crystals']],
            ['Clear Quartz Point', 'clear-quartz-point', 699, 'images/products/raw/clear-quartz-point.jpg', 'clear-quartz', 'Clear', ['child-crystals', 'love-and-harmony-crystals']],
            ['Black Tourmaline Raw', 'black-tourmaline-raw', 649, 'images/products/raw/black-tourmaline-raw.jpg', 'black-tourmaline', 'Black', ['protection-crystals']],
            ['Smoky Quartz Point', 'smoky-quartz-point', 699, 'images/products/raw/smoky-quartz-point.jpg', 'smoky-quartz', 'Grey', ['protection-crystals']],
            ['Citrine Point', 'citrine-point', 799, 'images/products/raw/citrine-point.jpg', 'citrine', 'Yellow', ['financial-growth-crystals']],
            ['Pyrite Cubic Cluster', 'pyrite-cubic-cluster', 899, 'images/products/raw/pyrite-cubic-cluster.jpg', 'pyrite', 'Gold', ['financial-growth-crystals']],
            ['Kunzite Raw', 'kunzite-raw', 849, 'images/products/raw/kunzite-raw.jpg', 'kunzite', 'Pink', ['child-crystals']],
            ['Green Aventurine Raw', 'green-aventurine-raw', 549, 'images/products/raw/green-aventurine-raw.jpg', 'green-aventurine', 'Green', ['financial-growth-crystals']],
            ['Tiger Eye Raw', 'tiger-eye-raw', 599, 'images/products/raw/tiger-eye-raw.jpg', 'tiger-eye', 'Golden Brown', ['career-growth-crystals']],
            ['Lapis Lazuli Raw', 'lapis-lazuli-raw', 649, 'images/products/raw/lapis-lazuli-raw.jpg', 'lapis-lazuli', 'Blue', ['love-and-harmony-crystals']],
            ['Selenite Charging Plate', 'selenite-charging-plate', 799, 'images/products/wands/selenite-charging-plate.jpg', 'selenite', 'White', []],
            ['Selenite Tower Wand', 'selenite-tower-wand', 899, 'images/products/wands/selenite-tower-wand.jpg', 'selenite', 'White', []],
            ['Amethyst Healing Wand', 'amethyst-healing-wand', 999, 'images/products/wands/amethyst-healing-wand.jpg', 'amethyst', 'Purple', ['financial-growth-crystals']],
            ['Rose Quartz Healing Wand', 'rose-quartz-healing-wand', 999, 'images/products/wands/rose-quartz-healing-wand.jpg', 'rose-quartz', 'Pink', ['love-and-harmony-crystals']],
        ];

        foreach ($rawAndWands as $idx => [$name, $slug, $price, $img, $crystalSlug, $color, $mSlugs]) {
            $product = $this->ensureProductWithImage(
                $slug,
                [
                    'category_id' => $this->resolveExistingCategoryId($mSlugs, $existingCats, $fallbackCatId),
                    'name' => $name,
                    'sku' => 'PDF-STN-' . str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT),
                    'short_description' => "Authentic earth-mined {$name} curated for altar placement, space cleansing, and meditation.",
                    'description' => "Natural unpolished/sculpted {$name} hand-selected for high clarity and harmonious energy placement in homes and offices.",
                    'color' => $color,
                    'material' => '100% Natural Crystal Specimen',
                    'price' => (float) $price,
                    'compare_at_price' => (float) $price + 250,
                    'stock_quantity' => 25,
                    'low_stock_threshold' => 4,
                    'track_inventory' => true,
                    'has_variants' => false,
                    'is_active' => true,
                    'is_featured' => true,
                    'is_new_arrival' => true,
                    'rating_average' => 4.92,
                    'reviews_count' => 9,
                ],
                $img,
                $mSlugs,
                $crystalSlug,
                $existingMeanings,
                $existingCrystals
            );

            $types['crystal-stones']->products()->syncWithoutDetaching([$product->id]);
        }

        // 4. Link ALL existing catalog products cleanly into the 4 Product Types
    }

    private function attachExistingProducts(array $types): void
    {
        Product::query()->chunkById(100, function ($products) use ($types) {
            foreach ($products as $product) {
                $name = Str::lower($product->name);
                $slug = Str::lower($product->slug);

                if (str_contains($name, 'rudraksh')) {
                    $types['rudraksh-bracelets']->products()->syncWithoutDetaching([$product->id]);
                } elseif (str_contains($name, 'bracelet') || str_contains($slug, 'bracelet')) {
                    $types['crystals-bracelets']->products()->syncWithoutDetaching([$product->id]);
                } elseif (str_contains($name, 'tree') || str_contains($slug, 'tree')) {
                    $types['crystal-trees']->products()->syncWithoutDetaching([$product->id]);
                } elseif (
                    str_contains($name, 'stone')
                    || str_contains($name, 'tumble')
                    || str_contains($name, 'raw')
                    || str_contains($name, 'cluster')
                    || str_contains($name, 'point')
                    || str_contains($name, 'wand')
                    || str_contains($name, 'plate')
                    || str_contains($name, 'selenite')
                ) {
                    $types['crystal-stones']->products()->syncWithoutDetaching([$product->id]);
                }
            }
        });
    }

    /**
     * Reconcile every product strictly against the 6 curated By Category crystal lists
     * so products from other crystals (7 Chakra, Selenite, Rudraksha, Feroza, Sulemani Hakik)
     * or mismatched categories stay cleanly separated under Product Types only.
     */
    private function reconcileSixCuratedCategories(): void
    {
        if (! Schema::hasTable('categories') || ! Schema::hasTable('meanings')) {
            return;
        }

        $categories = Category::pluck('id', 'slug')->all();
        $meanings = Meaning::pluck('id', 'slug')->all();

        if (! isset($categories['health-and-wellness-crystals']) || ! isset($meanings['health-and-wellness-crystals'])) {
            return;
        }

        $crystalToMeanings = [
            'bloodstone' => ['health-and-wellness-crystals'],
            'amazonite' => ['health-and-wellness-crystals'],
            'blue-apatite' => ['health-and-wellness-crystals'],
            'petrified-wood' => ['health-and-wellness-crystals'],
            'red-jasper' => ['health-and-wellness-crystals', 'child-crystals'],
            'multi-fluorite' => ['health-and-wellness-crystals', 'child-crystals'],
            'carnelian' => ['health-and-wellness-crystals', 'child-crystals', 'financial-growth-crystals'],
            'sodalite' => ['child-crystals'],
            'clear-quartz' => ['child-crystals', 'love-and-harmony-crystals'],
            'kunzite' => ['child-crystals'],
            'tree-agate' => ['career-growth-crystals'],
            'tiger-eye' => ['career-growth-crystals'],
            'lepidolite' => ['career-growth-crystals'],
            'unakite' => ['career-growth-crystals'],
            'vasonite' => ['career-growth-crystals', 'love-and-harmony-crystals'],
            'prehnite' => ['career-growth-crystals'],
            'pyrite' => ['financial-growth-crystals'],
            'amethyst' => ['financial-growth-crystals'],
            'green-aventurine' => ['financial-growth-crystals'],
            'citrine' => ['financial-growth-crystals'],
            'black-tourmaline' => ['protection-crystals'],
            'labradorite' => ['protection-crystals'],
            'smoky-quartz' => ['protection-crystals'],
            'rainbow-moonstone' => ['protection-crystals'],
            'black-obsidian' => ['protection-crystals'],
            'rose-quartz' => ['love-and-harmony-crystals'],
            'lapis-lazuli' => ['love-and-harmony-crystals'],
            'howlite' => ['love-and-harmony-crystals'],
            'moss-agate' => ['love-and-harmony-crystals'],
        ];

        $nameAliases = [
            'bloodstone' => ['bloodstone', 'blood stone'],
            'amazonite' => ['amazonite'],
            'blue-apatite' => ['blue apatite'],
            'petrified-wood' => ['petrified wood'],
            'red-jasper' => ['red jasper'],
            'multi-fluorite' => ['multi fluorite', 'multifluorite', 'multi-fluorite'],
            'carnelian' => ['carnelian'],
            'sodalite' => ['sodalite'],
            'clear-quartz' => ['clear quartz'],
            'kunzite' => ['kunzite'],
            'tree-agate' => ['tree agate'],
            'tiger-eye' => ['tiger eye'],
            'lepidolite' => ['lepidolite', 'lapidolite'],
            'unakite' => ['unakite'],
            'vasonite' => ['vasonite'],
            'prehnite' => ['prehnite'],
            'pyrite' => ['pyrite'],
            'amethyst' => ['amethyst', 'amathest'],
            'green-aventurine' => ['green aventurine', 'green avent'],
            'citrine' => ['citrine'],
            'black-tourmaline' => ['black tourmaline'],
            'labradorite' => ['labradorite'],
            'smoky-quartz' => ['smoky quartz'],
            'rainbow-moonstone' => ['rainbow moonstone', 'moonstone'],
            'black-obsidian' => ['black obsidian'],
            'rose-quartz' => ['rose quartz'],
            'lapis-lazuli' => ['lapis lazuli'],
            'howlite' => ['howlite'],
            'moss-agate' => ['moss agate'],
        ];

        Product::withTrashed()->with('crystals')->chunkById(100, function ($products) use ($crystalToMeanings, $nameAliases, $categories, $meanings) {
            foreach ($products as $product) {
                $allowedMeaningSlugs = [];

                foreach ($product->crystals as $crystal) {
                    if (isset($crystalToMeanings[$crystal->slug])) {
                        $allowedMeaningSlugs = array_merge($allowedMeaningSlugs, $crystalToMeanings[$crystal->slug]);
                    }
                }

                if ($allowedMeaningSlugs === []) {
                    $haystack = Str::lower($product->name . ' ' . str_replace('-', ' ', $product->slug));
                    foreach ($nameAliases as $crystalSlug => $needles) {
                        foreach ($needles as $needle) {
                            if (str_contains($haystack, $needle)) {
                                $allowedMeaningSlugs = array_merge($allowedMeaningSlugs, $crystalToMeanings[$crystalSlug]);
                                break;
                            }
                        }
                    }
                }

                $allowedMeaningSlugs = array_values(array_unique($allowedMeaningSlugs));

                $primaryCategoryId = null;
                foreach ($allowedMeaningSlugs as $slug) {
                    if (isset($categories[$slug])) {
                        $primaryCategoryId = (int) $categories[$slug];
                        break;
                    }
                }

                if ($product->category_id !== $primaryCategoryId) {
                    $product->forceFill(['category_id' => $primaryCategoryId])->save();
                }

                $meaningIds = collect($allowedMeaningSlugs)
                    ->map(fn ($s) => $meanings[$s] ?? null)
                    ->filter()
                    ->values()
                    ->all();

                $product->meanings()->sync($meaningIds);
            }
        });
    }

    private function seedProductTypes(): array
    {
        $defs = [
            [
                'name' => 'Crystals Bracelets',
                'slug' => 'crystals-bracelets',
                'description' => 'Handcrafted natural crystal stretch bracelets for everyday healing and energy alignment.',
                'image' => 'images/products/bracelets/amethyst.jpg',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Crystal Trees',
                'slug' => 'crystal-trees',
                'description' => 'Hand-wired gemstone crystal trees (₹1,399) for prosperity, focus, and peaceful spaces.',
                'image' => 'images/products/trees/7-chakra-crystal-tree.jpg',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Rudraksh / Rudraksh Bracelets',
                'slug' => 'rudraksh-bracelets',
                'description' => 'Authentic natural Nepalese Rudraksha beads and sacred Rudraksha bracelets.',
                'image' => 'images/products/bracelets/7-mukhi.jpg',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'Crystal Stones',
                'slug' => 'crystal-stones',
                'description' => 'Polished tumbles, weight-based crystal stones, raw crystals, clusters, Selenite, and healing wands.',
                'image' => 'images/products/tumbles/green-aventurine-tumble.jpg',
                'sort_order' => 4,
                'is_active' => true,
            ],
        ];

        $map = [];
        foreach ($defs as $row) {
            $map[$row['slug']] = ProductType::withTrashed()->updateOrCreate(
                ['slug' => $row['slug']],
                $row + ['deleted_at' => null]
            );
        }

        return $map;
    }

    private function resolveExistingCategoryId(array $meaningSlugs, array $existingCats, ?int $fallbackCatId): ?int
    {
        if ($meaningSlugs === []) {
            return null;
        }

        foreach ($meaningSlugs as $slug) {
            if (isset($existingCats[$slug])) {
                return (int) $existingCats[$slug];
            }
        }

        return $fallbackCatId ? (int) $fallbackCatId : null;
    }

    private function ensureProductWithImage(
        string $slug,
        array $attributes,
        string $imagePath,
        array $meaningSlugs,
        ?string $crystalSlug,
        array $existingMeanings,
        array $existingCrystals
    ): Product {
        $product = Product::withTrashed()->where('slug', $slug)->first();

        if (! $product) {
            $product = Product::create(['slug' => $slug] + $attributes);
        } elseif ($product->trashed()) {
            $product->restore();
        }

        if (! $product->images()->exists()) {
            ProductImage::create([
                'product_id' => $product->id,
                'image_path' => $imagePath,
                'alt_text' => $product->name,
                'is_primary' => true,
                'sort_order' => 1,
            ]);
        }

        $meaningIds = collect($meaningSlugs)
            ->map(fn ($s) => $existingMeanings[$s] ?? null)
            ->filter()
            ->values()
            ->all();
        if ($meaningIds !== []) {
            $product->meanings()->syncWithoutDetaching($meaningIds);
        }

        if ($crystalSlug && isset($existingCrystals[$crystalSlug])) {
            $product->crystals()->syncWithoutDetaching([$existingCrystals[$crystalSlug]]);
        }

        return $product;
    }
}
