<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Crystal;
use App\Models\GiftingCategory;
use App\Models\Meaning;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class FullCatalogProductsSeeder extends Seeder
{
    /**
     * Strictly additive seeder: guarantees every active Category, Meaning, Crystal,
     * Color, Decor, Jewellery, and Gifting collection has real products & project images
     * without deleting or overwriting any existing product, price, order, or user data.
     */
    public function run(): void
    {
        $this->attachImagesToStarterProducts();
        $this->seedMissingCategoryProducts();
        $this->seedMissingColorProducts();
        $this->seedMissingCrystalProducts();
        $this->linkMissingMeaningProducts();
        $this->seedMissingGiftingProducts();
    }

    private function attachImagesToStarterProducts(): void
    {
        $starterImages = [
            'DA-BRC-PYR-001' => 'images/products/prod-pyrite-abundance.jpg',
            'DA-PND-RSQ-002' => 'images/products/prod-rose-quartz.jpg',
            'DA-CLU-AME-003' => 'images/products/prod-amethyst-cluster.jpg',
            'DA-RUD-5MK-004' => 'images/products/prod-rudraksha-mala.jpg',
        ];

        foreach ($starterImages as $sku => $imgPath) {
            $product = Product::where('sku', $sku)->first();
            if ($product && $product->images()->count() === 0) {
                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => $imgPath,
                    'alt_text' => $product->name,
                    'is_primary' => true,
                    'sort_order' => 1,
                ]);
            }
        }
    }

    private function seedMissingCategoryProducts(): void
    {
        $categories = Category::whereNull('deleted_at')->get();

        foreach ($categories as $category) {
            $img = $this->resolveImageForSlug($category->slug . ' ' . $category->name);

            if (empty($category->image)) {
                $category->update(['image' => $img]);
            }

            if ($category->products()->active()->exists()) {
                continue;
            }

            $sku = 'DA-CAT-' . strtoupper(Str::limit(preg_replace('/[^A-Za-z0-9]/', '', $category->slug), 10, '')) . '-' . $category->id;
            $baseSlug = Str::slug('sacred-' . $category->slug . '-edition');
            $slug = $this->uniqueProductSlug($baseSlug);

            $color = $this->guessColorForText($category->slug . ' ' . $category->name);
            $price = 799 + (($category->id * 150) % 1800);

            $product = Product::firstOrCreate(
                ['sku' => $sku],
                [
                    'category_id' => $category->id,
                    'name' => $this->friendlyCategoryProductName($category->name),
                    'slug' => $slug,
                    'short_description' => "Ethically sourced and carefully cleansed {$category->name} curated for daily calm and mindful space.",
                    'description' => "Hand-selected {$category->name} crafted with natural minerals and traditional reverence. Presented in protective keepsake packaging by Divine Astrology.",
                    'color' => $color,
                    'material' => 'Natural Crystal & Artisanal Finish',
                    'price' => $price,
                    'compare_at_price' => $price + 400,
                    'stock_quantity' => 25,
                    'low_stock_threshold' => 4,
                    'track_inventory' => true,
                    'has_variants' => false,
                    'is_active' => true,
                    'is_featured' => $category->id <= 16,
                    'is_new_arrival' => ($category->id % 3 === 0),
                    'rating_average' => 4.80,
                    'reviews_count' => 6,
                ]
            );

            if ($product->images()->count() === 0) {
                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => $img,
                    'alt_text' => $product->name,
                    'is_primary' => true,
                    'sort_order' => 1,
                ]);
            }
        }
    }

    private function seedMissingColorProducts(): void
    {
        $colorCatalog = [
            ['color' => 'Black', 'name' => 'Obsidian & Black Tourmaline Grounding Bracelet', 'crystal' => 'black-tourmaline', 'cat' => 'bracelets', 'price' => 1199, 'img' => 'images/products/prod-black-tourmaline.jpg'],
            ['color' => 'Blue', 'name' => 'Royal Lapis Lazuli Intuition Bracelet', 'crystal' => 'lapis-lazuli', 'cat' => 'bracelets', 'price' => 1399, 'img' => 'images/products/prod-gemstone-jewellery.jpg'],
            ['color' => 'Brown', 'name' => '5 Mukhi Rudraksha & Bronzite Prayer Bracelet', 'crystal' => 'rudraksha', 'cat' => 'rudraksha', 'price' => 1099, 'img' => 'images/products/prod-rudraksha-mala.jpg'],
            ['color' => 'Clear', 'name' => 'Pure Clear Quartz Clarity Tower Point', 'crystal' => 'clear-quartz', 'cat' => 'tower', 'price' => 1499, 'img' => 'images/products/prod-pyramid-tower-lamp.jpg'],
            ['color' => 'Green', 'name' => 'Green Aventurine & Jade Harmony Bracelet', 'crystal' => 'green-aventurine', 'cat' => 'bracelets', 'price' => 1199, 'img' => 'images/products/prod-green-jade-guasha.jpg'],
            ['color' => 'Grey', 'name' => 'Labradorite & Smokey Grey Protection Palm Stone', 'crystal' => 'labradorite', 'cat' => 'palm-stone', 'price' => 999, 'img' => 'images/products/prod-black-tourmaline.jpg'],
            ['color' => 'Multicolor', 'name' => '7 Chakra Balanced Tumble Stone & Bracelet Set', 'crystal' => 'seven-chakra', 'cat' => 'tumble-stones', 'price' => 1299, 'img' => 'images/products/prod-chakra-tumbles-selenite.jpg'],
            ['color' => 'Off White', 'name' => 'Natural Howlite Calm Meditation Stone', 'crystal' => 'howlite', 'cat' => 'tumble-stones', 'price' => 899, 'img' => 'images/products/prod-buddha-decor.jpg'],
            ['color' => 'Orange', 'name' => 'Warm Carnelian Creativity & Confidence Tumble Set', 'crystal' => 'carnelian', 'cat' => 'tumble-stones', 'price' => 949, 'img' => 'images/products/prod-chakra-tumbles-selenite.jpg'],
            ['color' => 'Pink', 'name' => 'Blush Rose Quartz Heart & Beaded Bracelet', 'crystal' => 'rose-quartz', 'cat' => 'bracelets', 'price' => 1249, 'img' => 'images/products/prod-rose-quartz.jpg'],
            ['color' => 'Purple', 'name' => 'Natural Purple Amethyst Serenity Cluster', 'crystal' => 'amethyst', 'cat' => 'clusters-pyramids', 'price' => 2199, 'img' => 'images/products/prod-amethyst-cluster.jpg'],
            ['color' => 'Red', 'name' => 'Natural Red Jasper Root Grounding Bracelet', 'crystal' => 'red-jasper', 'cat' => 'bracelets', 'price' => 1049, 'img' => 'images/products/prod-chakra-tumbles-selenite.jpg'],
            ['color' => 'White', 'name' => 'Pure White Selenite Cleansing Charging Plate', 'crystal' => 'selenite', 'cat' => 'pooja-articles', 'price' => 1299, 'img' => 'images/products/prod-chakra-tumbles-selenite.jpg'],
            ['color' => 'Yellow', 'name' => 'Golden Citrine Sunlit Abundance Tumble Set', 'crystal' => 'citrine', 'cat' => 'finance-stone', 'price' => 1599, 'img' => 'images/products/prod-pyrite-abundance.jpg'],
        ];

        foreach ($colorCatalog as $entry) {
            if (Product::active()->where('color', 'like', '%' . $entry['color'] . '%')->exists()) {
                continue;
            }

            $category = Category::where('slug', $entry['cat'])->first() ?? Category::first();
            if (! $category) {
                continue;
            }

            $sku = 'DA-CLR-' . strtoupper(Str::slug($entry['color']));
            $product = Product::firstOrCreate(
                ['sku' => $sku],
                [
                    'category_id' => $category->id,
                    'name' => $entry['name'],
                    'slug' => $this->uniqueProductSlug(Str::slug($entry['name'])),
                    'short_description' => "Authentic {$entry['color']}-toned crystal creation thoughtfully selected for daily balance.",
                    'description' => "Each {$entry['name']} is quality checked and gently cleansed before dispatch.",
                    'color' => $entry['color'],
                    'material' => 'Natural Mineral Stone',
                    'price' => $entry['price'],
                    'compare_at_price' => $entry['price'] + 350,
                    'stock_quantity' => 22,
                    'is_active' => true,
                    'is_featured' => true,
                    'rating_average' => 4.85,
                    'reviews_count' => 4,
                ]
            );

            if ($product->images()->count() === 0) {
                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => $entry['img'],
                    'alt_text' => $product->name,
                    'is_primary' => true,
                    'sort_order' => 1,
                ]);
            }

            if ($crystal = Crystal::where('slug', $entry['crystal'])->first()) {
                $product->crystals()->syncWithoutDetaching([$crystal->id]);
            }
        }
    }

    private function seedMissingCrystalProducts(): void
    {
        $fallbackCategory = Category::where('slug', 'tumble-stones')->first() ?? Category::first();
        if (! $fallbackCategory) {
            return;
        }

        $crystals = Crystal::whereNull('deleted_at')->get();

        foreach ($crystals as $crystal) {
            if ($crystal->products()->active()->exists()) {
                continue;
            }

            $matched = Product::active()->where('name', 'like', '%' . $crystal->name . '%')->first();
            if ($matched) {
                $crystal->products()->syncWithoutDetaching([$matched->id]);
                continue;
            }

            $img = $this->resolveImageForSlug($crystal->slug . ' ' . $crystal->name . ' ' . ($crystal->color ?? ''));
            $sku = 'DA-CRY-' . strtoupper(Str::limit(preg_replace('/[^A-Za-z0-9]/', '', $crystal->slug), 10, '')) . '-' . $crystal->id;
            $price = 899 + (($crystal->id * 120) % 1500);

            $product = Product::firstOrCreate(
                ['sku' => $sku],
                [
                    'category_id' => $fallbackCategory->id,
                    'name' => "Natural {$crystal->name} Healing Stone Piece",
                    'slug' => $this->uniqueProductSlug(Str::slug("natural-{$crystal->slug}-healing-piece")),
                    'short_description' => $crystal->short_description ?: "Genuine {$crystal->name} specimen cleansed for daily mindfulness.",
                    'description' => $crystal->traditional_associations ?: "Authentic {$crystal->name} presented in soft keepsake pouch.",
                    'color' => $crystal->color ?: $this->guessColorForText($crystal->slug),
                    'material' => "Natural {$crystal->name}",
                    'price' => $price,
                    'compare_at_price' => $price + 300,
                    'stock_quantity' => 20,
                    'is_active' => true,
                    'rating_average' => 4.80,
                    'reviews_count' => 3,
                ]
            );

            if ($product->images()->count() === 0) {
                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => $img,
                    'alt_text' => $product->name,
                    'is_primary' => true,
                    'sort_order' => 1,
                ]);
            }

            $crystal->products()->syncWithoutDetaching([$product->id]);
        }
    }

    private function linkMissingMeaningProducts(): void
    {
        $pool = Product::active()->orderBy('id')->take(25)->get();
        if ($pool->isEmpty()) {
            return;
        }

        $keywordMap = [
            'abundance|wealth|money|fortune|prosperity|growth|success|opportunity' => ['Pyrite', 'Citrine', 'Aventurine'],
            'love|joy|happiness|pregnancy' => ['Rose Quartz', 'Heart', 'Moonstone'],
            'calm|peace|anxiety|anger|depression|meditation|healing|health' => ['Amethyst', 'Howlite', 'Buddha', 'Selenite'],
            'protection|negativity|stability|strength|power|courage' => ['Black Tourmaline', 'Obsidian', 'Rudraksha', 'Hematite'],
            'focus|concentration|education|wisdom|communication|creativity|confidence|motivation|will|progress|luck' => ['Lapis', 'Tiger', 'Clear Quartz', 'Fluorite'],
        ];

        $meanings = Meaning::whereNull('deleted_at')->get();

        foreach ($meanings as $idx => $meaning) {
            if ($meaning->products()->active()->count() >= 2) {
                continue;
            }

            $attachedIds = [];
            $lowerSlug = strtolower($meaning->slug . ' ' . $meaning->name);

            foreach ($keywordMap as $pattern => $terms) {
                if (preg_match('/' . $pattern . '/i', $lowerSlug)) {
                    $matches = Product::active()
                        ->where(function ($q) use ($terms) {
                            foreach ($terms as $t) {
                                $q->orWhere('name', 'like', "%{$t}%");
                            }
                        })
                        ->take(4)
                        ->pluck('id')
                        ->all();
                    $attachedIds = array_merge($attachedIds, $matches);
                }
            }

            if (count($attachedIds) < 2) {
                $slice = $pool->slice(($idx * 2) % max(1, $pool->count()), 3)->pluck('id')->all();
                $attachedIds = array_merge($attachedIds, $slice);
            }

            $meaning->products()->syncWithoutDetaching(array_unique(array_slice($attachedIds, 0, 4)));
        }
    }

    private function seedMissingGiftingProducts(): void
    {
        $giftCategory = Category::where('slug', 'clusters-pyramids')->first() ?? Category::first();
        if (! $giftCategory) {
            return;
        }

        $featuredIds = Product::active()->orderBy('id')->take(4)->pluck('id')->all();
        $gifts = GiftingCategory::whereNull('deleted_at')->get();

        foreach ($gifts as $gift) {
            if ($gift->products()->active()->exists()) {
                continue;
            }

            $sku = 'DA-GFT-' . strtoupper(Str::limit(preg_replace('/[^A-Za-z0-9]/', '', $gift->slug), 10, '')) . '-' . $gift->id;
            $product = Product::firstOrCreate(
                ['sku' => $sku],
                [
                    'category_id' => $giftCategory->id,
                    'name' => "Signature {$gift->name} Crystal Keepsake Hamper",
                    'slug' => $this->uniqueProductSlug(Str::slug("signature-{$gift->slug}-keepsake-hamper")),
                    'short_description' => $gift->description ?: "Luxury plum-and-gold crystal gift box curated for {$gift->name}.",
                    'description' => "Presented inside our signature rigid keepsake gift box with satin ribbon and crystal care guide.",
                    'color' => 'Purple',
                    'material' => 'Curated Crystals & Velvet Gift Box',
                    'price' => 2499,
                    'compare_at_price' => 2999,
                    'stock_quantity' => 20,
                    'is_active' => true,
                    'is_featured' => true,
                    'rating_average' => 4.95,
                    'reviews_count' => 8,
                ]
            );

            if ($product->images()->count() === 0) {
                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => 'images/products/prod-gift-box.jpg',
                    'alt_text' => $product->name,
                    'is_primary' => true,
                    'sort_order' => 1,
                ]);
            }

            $gift->products()->syncWithoutDetaching(array_unique(array_merge([$product->id], $featuredIds)));
        }
    }

    private function resolveImageForSlug(string $text): string
    {
        $s = strtolower($text);

        return match (true) {
            str_contains($s, 'pyrite') || str_contains($s, 'citrine') || str_contains($s, 'finance') || str_contains($s, 'yellow') => 'images/products/prod-pyrite-abundance.jpg',
            str_contains($s, 'rose') || str_contains($s, 'pink') || str_contains($s, 'heart') || str_contains($s, 'rhod') || str_contains($s, 'kunzite') || str_contains($s, 'strawberry') => 'images/products/prod-rose-quartz.jpg',
            str_contains($s, 'amethyst') || str_contains($s, 'cluster') || str_contains($s, 'geode') || str_contains($s, 'purple') || str_contains($s, 'lapid') => 'images/products/prod-amethyst-cluster.jpg',
            str_contains($s, 'tourmaline') || str_contains($s, 'obsidian') || str_contains($s, 'hematite') || str_contains($s, 'evil-eye') || str_contains($s, 'evil eye') || str_contains($s, 'black') || str_contains($s, 'onyx') || str_contains($s, 'shungite') || str_contains($s, 'sulemani') || str_contains($s, 'chip') => 'images/products/prod-black-tourmaline.jpg',
            str_contains($s, 'buddha') || str_contains($s, 'ganesh') || str_contains($s, 'idol') || str_contains($s, 'angel') || str_contains($s, 'animal') || str_contains($s, 'bird') || str_contains($s, 'tortoise') || str_contains($s, 'tree') || str_contains($s, 'showpiece') || str_contains($s, 'shivling') || str_contains($s, 'mushroom') || str_contains($s, 'decor') => 'images/products/prod-buddha-decor.jpg',
            str_contains($s, 'pyramid') || str_contains($s, 'tower') || str_contains($s, 'salt') || str_contains($s, 'wand') || str_contains($s, 'clear') || str_contains($s, 'selenite') || str_contains($s, 'opalite') || str_contains($s, 'sun') => 'images/products/prod-pyramid-tower-lamp.jpg',
            str_contains($s, 'green') || str_contains($s, 'aventurine') || str_contains($s, 'jade') || str_contains($s, 'fluorite') || str_contains($s, 'gua') || str_contains($s, 'face') || str_contains($s, 'massage') || str_contains($s, 'prehnite') || str_contains($s, 'peridot') || str_contains($s, 'serpentine') || str_contains($s, 'chrysocolla') || str_contains($s, 'agate') || str_contains($s, 'unakite') || str_contains($s, 'vasonite') => 'images/products/prod-green-jade-guasha.jpg',
            str_contains($s, 'jewel') || str_contains($s, 'anklet') || str_contains($s, 'earring') || str_contains($s, 'ring') || str_contains($s, 'kada') || str_contains($s, 'silver') || str_contains($s, 'necklace') || str_contains($s, 'bracelet') || str_contains($s, 'pendant') || str_contains($s, 'tiger') || str_contains($s, 'lapis') || str_contains($s, 'firoza') || str_contains($s, 'amazonite') || str_contains($s, 'sodalite') || str_contains($s, 'blue') => 'images/products/prod-gemstone-jewellery.jpg',
            str_contains($s, 'rudraksh') || str_contains($s, 'mala') || str_contains($s, 'pooja') || str_contains($s, 'diya') || str_contains($s, 'kapoor') || str_contains($s, 'camphor') || str_contains($s, 'gomti') || str_contains($s, 'gomati') || str_contains($s, 'brown') => 'images/products/prod-rudraksha-mala.jpg',
            str_contains($s, 'candle') || str_contains($s, 'pendulum') || str_contains($s, 'holder') || str_contains($s, 'bottle') || str_contains($s, 'keychain') || str_contains($s, 'knife') || str_contains($s, 'flower') => 'images/products/prod-candle-pendulum.jpg',
            str_contains($s, 'sphere') || str_contains($s, 'dream') || str_contains($s, 'toran') || str_contains($s, 'windchime') => 'images/products/prod-sphere-tarot.jpg',
            str_contains($s, 'yantra') || str_contains($s, 'switch') || str_contains($s, 'hair') => 'images/products/prod-yantra-study.jpg',
            str_contains($s, 'gift') || str_contains($s, 'corporate') || str_contains($s, 'birthday') || str_contains($s, 'anniversary') => 'images/products/prod-gift-box.jpg',
            default => 'images/products/prod-chakra-tumbles-selenite.jpg',
        };
    }

    private function guessColorForText(string $text): string
    {
        $s = strtolower($text);

        return match (true) {
            str_contains($s, 'black') || str_contains($s, 'obsidian') || str_contains($s, 'shungite') || str_contains($s, 'onyx') => 'Black',
            str_contains($s, 'rose') || str_contains($s, 'pink') || str_contains($s, 'rhod') || str_contains($s, 'kunzite') => 'Pink',
            str_contains($s, 'amethyst') || str_contains($s, 'purple') || str_contains($s, 'lapid') => 'Purple',
            str_contains($s, 'green') || str_contains($s, 'jade') || str_contains($s, 'aventurine') || str_contains($s, 'moss') || str_contains($s, 'prehnite') || str_contains($s, 'peridot') => 'Green',
            str_contains($s, 'blue') || str_contains($s, 'lapis') || str_contains($s, 'sodalite') || str_contains($s, 'firoza') || str_contains($s, 'amazonite') || str_contains($s, 'apatite') => 'Blue',
            str_contains($s, 'citrine') || str_contains($s, 'yellow') || str_contains($s, 'pyrite') || str_contains($s, 'tiger') => 'Yellow',
            str_contains($s, 'red') => 'Red',
            str_contains($s, 'carnelian') || str_contains($s, 'orange') || str_contains($s, 'sunstone') => 'Orange',
            str_contains($s, 'selenite') || str_contains($s, 'howlite') || str_contains($s, 'moonstone') || str_contains($s, 'white') => 'White',
            str_contains($s, 'clear') || str_contains($s, 'opalite') => 'Clear',
            str_contains($s, 'rudraksh') || str_contains($s, 'wood') || str_contains($s, 'bronzite') => 'Brown',
            default => 'Multicolor',
        };
    }

    private function friendlyCategoryProductName(string $categoryName): string
    {
        if (str_contains(strtolower($categoryName), 'stone')
            || str_contains(strtolower($categoryName), 'bracelet')
            || str_contains(strtolower($categoryName), 'mala')
            || str_contains(strtolower($categoryName), 'lamp')
            || str_contains(strtolower($categoryName), 'chip')) {
            return "Natural {$categoryName}";
        }

        return "Handcrafted {$categoryName} Edition";
    }

    private function uniqueProductSlug(string $base): string
    {
        $slug = $base ?: 'sacred-product';
        $original = $slug;
        $i = 1;

        while (Product::withTrashed()->where('slug', $slug)->exists()) {
            $slug = $original . '-' . $i++;
        }

        return $slug;
    }
}
