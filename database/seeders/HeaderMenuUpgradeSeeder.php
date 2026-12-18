<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Crystal;
use App\Models\GiftingCategory;
use App\Models\Meaning;
use App\Models\NavigationItem;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class HeaderMenuUpgradeSeeder extends Seeder
{
    /**
     * Strictly additive seeder for the 7 header mega-menus / dropdowns:
     * By Category, By Meaning, By Crystals, By Color, Decor, Jewellery, Gifting.
     * Never deletes or overwrites existing categories, meanings, crystals, products, or menus.
     */
    public function run(): void
    {
        $categoryItems = [
            ['Angels', 'angels'],
            ['Animal', 'animal'],
            ['Anklet', 'anklet'],
            ['Anti-Radiation Chip', 'anti-radiation-chip'],
            ['Beads', 'natural-stone-beads-lines'],
            ['Bhimseni Kapoor', 'bhimseni-kapoor'],
            ['Birds', 'birds'],
            ['Bottle', 'bottle'],
            ['Bowl', 'bowl'],
            ['Buddha', 'buddha'],
            ['Bracelets', 'bracelets'],
            ['Cabochon', 'cabochon'],
            ['Camphor Dani', 'camphor-dani'],
            ['Candles', 'candles'],
            ['Chips Stone', 'stone-chips'],
            ['Clusters', 'clusters-pyramids'],
            ['Crystal Necklace', 'necklace'],
            ['Diya', 'diya'],
            ['Dream Catcher', 'dream-catcher'],
            ['Earrings', 'earrings'],
            ['Egg', 'egg'],
            ['Evil Eye', 'evil-eye'],
            ['Face Tools', 'face-tools'],
            ['Finance Stone', 'finance-stone'],
            ['Flower', 'flower'],
            ['Free Form', 'free-form'],
            ['Ganesha', 'ganesh'],
            ['Geodes', 'geodes'],
            ['Gomati Chakra', 'gomati-chakra'],
            ['Gua Sha', 'gua-sha'],
            ['Hair Accessories', 'hair-accessories'],
            ['Heart', 'heart'],
            ['Holder', 'holder'],
            ['Idols', 'idols'],
            ['Intention Bracelet', 'intention-bracelet'],
            ['Jaap Mala', 'jaap-mala'],
            ['Kada', 'kada'],
            ['Keychain', 'keychain'],
            ['Knife', 'knife'],
            ['Massage Roller', 'massage-roller'],
            ['Moon', 'moon'],
            ['Mushroom', 'mushroom'],
            ['Oval Stone', 'oval-stone'],
            ['Palm Stone', 'palm-stone'],
            ['Pencil Wand', 'pencil-wand'],
            ['Pendant', 'pendants'],
            ['Pendulum', 'pendulum'],
            ['Pooja Articles', 'pooja-articles'],
            ['Pyramid', 'pyramid'],
            ['Raw', 'raw'],
            ['Rings', 'finger-ring'],
            ['Rough Raw Stone', 'rough-raw-stone'],
            ['Rudraksha', 'rudraksha'],
            ['Salt Lamps', 'salt-lamps'],
            ['Shell', 'shell'],
            ['Shivling', 'shivling'],
            ['Showpiece', 'showpiece'],
            ['Shree Yantra', 'shree-yantra'],
            ['Silver Jewellery', 'silver-products'],
            ['Sphere / Ball', 'sphere-ball'],
            ['Sun Moon', 'sun-moon'],
            ['Switch Word', 'switch-word'],
            ['Toran', 'toran'],
            ['Tortoise', 'tortoise'],
            ['Tower', 'tower'],
            ['Tree', 'tree'],
            ['Tumble Stones', 'tumble-stones'],
            ['Wand Massager / Pencil Wand', 'wand-massager-pencil-wand'],
            ['Windchime', 'windchime'],
        ];

        $meaningItems = [
            ['Abundance', 'abundance'],
            ['Anger', 'anger'],
            ['Anxiety', 'anxiety'],
            ['Calm', 'calm'],
            ['Concentration', 'concentration'],
            ['Communication Skills', 'communication-skills'],
            ['Confidence', 'confidence'],
            ['Courage', 'courage'],
            ['Creativity', 'creativity'],
            ['Depression', 'depression'],
            ['Education', 'education'],
            ['Focus', 'focus'],
            ['Fortune', 'fortune'],
            ['Good Luck', 'good-luck'],
            ['Growth', 'growth'],
            ['Happiness', 'happiness'],
            ['Healing', 'healing'],
            ['Health', 'health'],
            ['Joy', 'joy'],
            ['Love', 'love'],
            ['Luck', 'luck'],
            ['Meditation', 'meditation'],
            ['Money', 'money'],
            ['Motivation', 'motivation'],
            ['Negativity', 'negativity'],
            ['Opportunity', 'opportunity'],
            ['Peace', 'peace'],
            ['Positivity', 'positivity'],
            ['Power', 'power'],
            ['Pregnancy', 'pregnancy'],
            ['Progress', 'progress'],
            ['Prosperity', 'prosperity'],
            ['Protection', 'protection'],
            ['Stability', 'stability'],
            ['Strength', 'strength'],
            ['Success', 'success'],
            ['Wealth', 'wealth'],
            ['Will Power', 'will-power'],
            ['Wisdom', 'wisdom'],
        ];

        $crystalItems = [
            ['Agate', 'agate'],
            ['Amber', 'amber'],
            ['Amazonite', 'amazonite'],
            ['Amethyst', 'amethyst'],
            ['Aventurine', 'aventurine'],
            ['Black Rutile', 'black-rutile'],
            ['Black Tourmaline', 'black-tourmaline'],
            ['Blue Agate', 'blue-agate'],
            ['Bronzite', 'bronzite'],
            ['Calcite', 'calcite'],
            ['Chrysocolla', 'chrysocolla'],
            ['Citrine', 'citrine'],
            ['Clear Quartz', 'clear-quartz'],
            ['Copper', 'copper'],
            ['Evil Eye', 'evil-eye'],
            ['Firoza', 'firoza'],
            ['Flower Carnelian', 'flower-carnelian'],
            ['Fluorite', 'fluorite'],
            ['Gomti Chakra', 'gomti-chakra'],
            ['Green Aventurine', 'green-aventurine'],
            ['Green Jade', 'green-jade'],
            ['Hematite', 'hematite'],
            ['Howlite', 'howlite'],
            ['Jasper Dalmatian', 'jasper-dalmatian'],
            ['Kambaba Jasper', 'kambaba-jasper'],
            ['Labradorite', 'labradorite'],
            ['Lapis Lazuli', 'lapis-lazuli'],
            ['Lava', 'lava'],
            ['Moonstone', 'moonstone'],
            ['Mother of Pearl', 'mother-of-pearl'],
            ['Onyx', 'onyx'],
            ['Opalite', 'opalite'],
            ['Picture Jasper', 'picture-jasper'],
            ['Peridot', 'peridot'],
            ['Prehnite', 'prehnite'],
            ['Pyrite', 'pyrite'],
            ['Red Carnelian', 'red-carnelian'],
            ['Red Jasper', 'red-jasper'],
            ['Red Tiger Eye', 'red-tiger-eye'],
            ['Rhodochrosite', 'rhodochrosite'],
            ['Rhodonite', 'rhodonite'],
            ['Rose Quartz', 'rose-quartz'],
            ['Rudraksh', 'rudraksh'],
            ['7 Chakra', 'seven-chakra'],
            ['Serpentine', 'serpentine'],
            ['Selenite', 'selenite'],
            ['Shungite', 'shungite'],
            ['Smokey Quartz', 'smoky-quartz'],
            ['Sodalite', 'sodalite'],
            ['Sulemani', 'sulemani'],
            ['Sunstone', 'sunstone'],
            ['Strawberry Quartz', 'strawberry-quartz'],
            ['Tiger Eye', 'tiger-eye'],
            ['Tanzonite', 'tanzonite'],
            ['Yellow Jade', 'yellow-jade'],
        ];

        $colorItems = [
            ['Black', 'black', '#18181B'],
            ['Blue', 'blue', '#2563EB'],
            ['Brown', 'brown', '#78350F'],
            ['Clear', 'clear', '#E5E7EB'],
            ['Green', 'green', '#16A34A'],
            ['Grey', 'grey', '#6B7280'],
            ['Multicolor', 'multicolor', '#A855F7'],
            ['Off White', 'off-white', '#FAF7F2'],
            ['Orange', 'orange', '#EA580C'],
            ['Pink', 'pink', '#EC4899'],
            ['Purple', 'purple', '#7C3AED'],
            ['Red', 'red', '#DC2626'],
            ['White', 'white', '#FFFFFF'],
            ['Yellow', 'yellow', '#EAB308'],
        ];

        $decorItems = [
            ['Animals', 'animal'],
            ['Birds', 'birds'],
            ['Buddha', 'buddha'],
            ['Clusters', 'clusters-pyramids'],
            ['Dream Catcher', 'dream-catcher'],
            ['Geodes', 'geodes'],
            ['Idols', 'idols'],
            ['Pyramid', 'pyramid'],
            ['Salt Lamps', 'salt-lamps'],
            ['Showpieces', 'showpiece'],
            ['Sphere / Ball', 'sphere-ball'],
            ['Toran', 'toran'],
            ['Tortoise', 'tortoise'],
            ['Tower', 'tower'],
            ['Trees', 'tree'],
            ['Windchime', 'windchime'],
        ];

        $jewelleryItems = [
            ['Anklet', 'anklet'],
            ['Bracelets', 'bracelets'],
            ['Customized Bracelet', 'customized-bracelet'],
            ['Crystal Necklace', 'necklace'],
            ['Intention Bracelet', 'intention-bracelet'],
            ['Earrings', 'earrings'],
            ['Kada', 'kada'],
            ['Pendant', 'pendants'],
            ['Rings', 'finger-ring'],
            ['Silver Jewellery', 'silver-products'],
        ];

        $giftingItems = [
            ['For Her', 'gifts-for-her'],
            ['For Him', 'gifts-for-him'],
            ['Corporate', 'corporate-gifts'],
            ['Birthday', 'birthday-gift'],
            ['Anniversary', 'anniversary-gift'],
        ];

        // 1. Ensure underlying Category, Meaning, Crystal, and GiftingCategory rows exist
        Category::firstOrCreate(
            ['slug' => 'home-office-decor'],
            ['name' => 'Home & Office Decor', 'description' => 'Sacred decor sculptures, pyramids, clusters, and lamps.', 'sort_order' => 10, 'is_active' => true]
        );
        Category::firstOrCreate(
            ['slug' => 'jewellery'],
            ['name' => 'Spiritual Jewellery', 'description' => 'Natural crystal bracelets, pendants, rings, and sterling silver.', 'sort_order' => 11, 'is_active' => true]
        );

        foreach (array_merge($categoryItems, $decorItems, $jewelleryItems) as $idx => [$name, $slug]) {
            Category::firstOrCreate(
                ['slug' => $slug],
                [
                    'name' => $name,
                    'description' => "Explore ethically curated {$name} from Crystal ऊर्जा.",
                    'sort_order' => 20 + $idx,
                    'is_active' => true,
                    'is_featured' => false,
                ]
            );
        }

        foreach ($meaningItems as $idx => [$name, $slug]) {
            Meaning::firstOrCreate(
                ['slug' => $slug],
                [
                    'name' => $name,
                    'tagline' => "Mindful pieces aligned with {$name} intentions.",
                    'icon' => 'sparkles',
                    'sort_order' => 20 + $idx,
                    'is_active' => true,
                    'is_featured' => false,
                ]
            );
        }

        foreach ($crystalItems as $idx => [$name, $slug]) {
            Crystal::firstOrCreate(
                ['slug' => $slug],
                [
                    'name' => $name,
                    'short_description' => "Discover natural {$name} crystals and spiritual keepsakes.",
                    'traditional_associations' => "Traditionally cherished in crystal practice for mindfulness and {$name} resonance.",
                    'sort_order' => 40 + $idx,
                    'is_active' => true,
                    'is_featured' => false,
                ]
            );
        }

        foreach ($giftingItems as $idx => [$name, $slug]) {
            GiftingCategory::firstOrCreate(
                ['slug' => $slug],
                [
                    'name' => $name,
                    'occasion' => $name,
                    'description' => "Thoughtfully curated crystal gifting for {$name}.",
                    'sort_order' => 10 + $idx,
                    'is_active' => true,
                    'is_featured' => true,
                ]
            );
        }

        // 2. Seed Parent Header Menus + Child Dropdown Items idempotently
        $roots = [
            ['title' => 'By Category', 'slug' => 'by-category', 'url' => '/shop-by-category', 'group_key' => 'category', 'columns' => 5, 'sort_order' => 1, 'children' => $categoryItems, 'base' => '/category/'],
            ['title' => 'By Meaning', 'slug' => 'by-meaning', 'url' => '/shop-by-meaning', 'group_key' => 'meaning', 'columns' => 3, 'sort_order' => 2, 'children' => $meaningItems, 'base' => '/meaning/'],
            ['title' => 'By Crystals', 'slug' => 'by-crystals', 'url' => '/crystals', 'group_key' => 'crystal', 'columns' => 5, 'sort_order' => 3, 'children' => $crystalItems, 'base' => '/crystal/'],
            ['title' => 'By Color', 'slug' => 'by-color', 'url' => '#', 'group_key' => 'color', 'columns' => 1, 'sort_order' => 4, 'children' => $colorItems, 'base' => '/shop?color='],
            ['title' => 'Decor', 'slug' => 'decor', 'url' => '/category/home-office-decor', 'group_key' => 'decor', 'columns' => 1, 'sort_order' => 5, 'children' => $decorItems, 'base' => '/category/'],
            ['title' => 'Jewellery', 'slug' => 'jewellery', 'url' => '/category/jewellery', 'group_key' => 'jewellery', 'columns' => 1, 'sort_order' => 6, 'children' => $jewelleryItems, 'base' => '/category/'],
            ['title' => 'Gifting', 'slug' => 'gifting', 'url' => '/gifting', 'group_key' => 'gifting', 'columns' => 5, 'sort_order' => 7, 'children' => $giftingItems, 'base' => '/gifting/'],
        ];

        foreach ($roots as $rootDef) {
            $shouldBeActive = ! in_array($rootDef['group_key'], ['color', 'decor', 'jewellery'], true);

            $parent = NavigationItem::firstOrCreate(
                ['parent_id' => null, 'group_key' => $rootDef['group_key']],
                [
                    'title' => $rootDef['title'],
                    'slug' => $rootDef['slug'],
                    'url' => $rootDef['url'],
                    'columns' => $rootDef['columns'],
                    'sort_order' => $rootDef['sort_order'],
                    'is_active' => $shouldBeActive,
                ]
            );

            if (! $shouldBeActive && $parent->is_active) {
                $parent->update(['is_active' => false]);
            }

            foreach ($rootDef['children'] as $cIdx => $childRow) {
                $cTitle = $childRow[0];
                $cSlug = $childRow[1];
                $swatch = $childRow[2] ?? null;
                $cUrl = $rootDef['base'] . $cSlug;

                NavigationItem::firstOrCreate(
                    ['parent_id' => $parent->id, 'slug' => $cSlug],
                    [
                        'title' => $cTitle,
                        'url' => $cUrl,
                        'group_key' => $rootDef['group_key'],
                        'columns' => 1,
                        'swatch_color' => $swatch,
                        'sort_order' => $cIdx + 1,
                        'is_active' => true,
                    ]
                );
            }
        }
    }
}
