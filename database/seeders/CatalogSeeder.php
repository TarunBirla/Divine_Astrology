<?php

namespace Database\Seeders;

use App\Models\Banner;
use App\Models\Blog;
use App\Models\Category;
use App\Models\Crystal;
use App\Models\GiftingCategory;
use App\Models\Meaning;
use App\Models\Product;
use App\Models\ProductAttribute;
use App\Models\ProductVariant;
use Illuminate\Database\Seeder;

class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        $attributes = [
            ['name' => 'Bead Size', 'slug' => 'bead-size'],
            ['name' => 'Size', 'slug' => 'size'],
            ['name' => 'Weight', 'slug' => 'weight'],
            ['name' => 'Material', 'slug' => 'material'],
        ];
        foreach ($attributes as $attr) {
            ProductAttribute::updateOrCreate(['slug' => $attr['slug']], $attr);
        }

        $categories = [
            ['name' => 'Crystal Bracelets', 'slug' => 'bracelets', 'description' => 'Hand-strung natural stone bracelets for daily wear.', 'sort_order' => 1, 'is_featured' => true],
            ['name' => 'Rudraksha', 'slug' => 'rudraksha', 'description' => 'Authentic Nepalese & Indonesian sacred Rudraksha beads.', 'sort_order' => 2, 'is_featured' => true],
            ['name' => 'Crystal Pendants', 'slug' => 'pendants', 'description' => 'Minimalist spiritual pendants set in sterling accents.', 'sort_order' => 3, 'is_featured' => true],
            ['name' => 'Raw & Tumble Stones', 'slug' => 'tumble-stones', 'description' => 'Pocket-sized polished tumbles and raw crystal specimens.', 'sort_order' => 4, 'is_featured' => true],
            ['name' => 'Clusters & Pyramids', 'slug' => 'clusters-pyramids', 'description' => 'Statement crystal clusters, geodes, and sacred pyramids.', 'sort_order' => 5, 'is_featured' => false],
            ['name' => 'Pooja Articles & Idols', 'slug' => 'pooja-articles', 'description' => 'Sacred altar accents, diyas, and energized yantras.', 'sort_order' => 6, 'is_featured' => false],
        ];

        $categoryMap = [];
        foreach ($categories as $cat) {
            $categoryMap[$cat['slug']] = Category::updateOrCreate(['slug' => $cat['slug']], $cat + ['is_active' => true]);
        }

        $meanings = [
            ['name' => 'Wealth & Abundance', 'slug' => 'wealth-abundance', 'tagline' => 'Prosperity & mindful growth', 'icon' => 'sparkles', 'sort_order' => 1, 'is_featured' => true],
            ['name' => 'Love & Harmony', 'slug' => 'love-harmony', 'tagline' => 'Compassion, warmth & relationships', 'icon' => 'heart', 'sort_order' => 2, 'is_featured' => true],
            ['name' => 'Calm & Peace', 'slug' => 'calm-peace', 'tagline' => 'Grounding stillness for busy minds', 'icon' => 'moon', 'sort_order' => 3, 'is_featured' => true],
            ['name' => 'Protection', 'slug' => 'protection', 'tagline' => 'Shielding aura & energetic boundaries', 'icon' => 'shield-check', 'sort_order' => 4, 'is_featured' => true],
            ['name' => 'Confidence & Focus', 'slug' => 'confidence-focus', 'tagline' => 'Clarity, leadership & determination', 'icon' => 'sun', 'sort_order' => 5, 'is_featured' => true],
            ['name' => 'Healing & Meditation', 'slug' => 'healing-meditation', 'tagline' => 'Inner alignment & spiritual reflection', 'icon' => 'lotus', 'sort_order' => 6, 'is_featured' => true],
        ];

        $meaningMap = [];
        foreach ($meanings as $m) {
            $meaningMap[$m['slug']] = Meaning::updateOrCreate(['slug' => $m['slug']], $m + ['is_active' => true]);
        }

        $crystals = [
            [
                'name' => 'Pyrite',
                'slug' => 'pyrite',
                'color' => 'Metallic Gold',
                'chakra' => 'Solar Plexus',
                'planet_association' => 'Sun & Mars',
                'origin' => 'Peru',
                'short_description' => 'Known traditionally as the Stone of Abundance and decisive action.',
                'traditional_associations' => 'Traditionally associated with prosperity intentions, focus, and confidence.',
                'properties' => 'Natural brass-yellow luster; popular for workspaces and wealth bracelets.',
                'sort_order' => 1,
                'is_featured' => true,
            ],
            [
                'name' => 'Amethyst',
                'slug' => 'amethyst',
                'color' => 'Violet',
                'chakra' => 'Crown & Third Eye',
                'planet_association' => 'Saturn',
                'origin' => 'Brazil',
                'short_description' => 'Cherished for serene meditation spaces and restful evening rituals.',
                'traditional_associations' => 'Traditionally linked with calm clarity, mindfulness, and peaceful rest.',
                'properties' => 'Translucent purple quartz available as clusters, bracelets, and tumbles.',
                'sort_order' => 2,
                'is_featured' => true,
            ],
            [
                'name' => 'Rose Quartz',
                'slug' => 'rose-quartz',
                'color' => 'Soft Blush Pink',
                'chakra' => 'Heart',
                'planet_association' => 'Venus',
                'origin' => 'Madagascar',
                'short_description' => 'A gentle pink crystal traditionally celebrated for love and kindness.',
                'traditional_associations' => 'Traditionally symbolizes heart-centered harmony, self-care, and warmth.',
                'properties' => 'Silky rose crystal crafted into hearts, pendants, and bracelets.',
                'sort_order' => 3,
                'is_featured' => true,
            ],
            [
                'name' => 'Black Tourmaline',
                'slug' => 'black-tourmaline',
                'color' => 'Deep Obsidian Black',
                'chakra' => 'Root',
                'planet_association' => 'Rahu / Saturn',
                'origin' => 'India & Brazil',
                'short_description' => 'A grounding stone traditionally placed near entryways and desks.',
                'traditional_associations' => 'Traditionally valued for grounding routines and protective intentions.',
                'properties' => 'Striated matte black mineral offered in raw chunks, pyramids, and bracelets.',
                'sort_order' => 4,
                'is_featured' => true,
            ],
        ];

        $crystalMap = [];
        foreach ($crystals as $c) {
            $crystalMap[$c['slug']] = Crystal::updateOrCreate(['slug' => $c['slug']], $c + ['is_active' => true]);
        }

        $gifting = [
            ['name' => 'Gifts for Her', 'slug' => 'gifts-for-her', 'occasion' => 'Personal', 'description' => 'Rose quartz jewelry and serene keepsakes.', 'sort_order' => 1, 'is_featured' => true],
            ['name' => 'Gifts for Him', 'slug' => 'gifts-for-him', 'occasion' => 'Personal', 'description' => 'Pyrite, Tiger Eye, and Rudraksha bracelets.', 'sort_order' => 2, 'is_featured' => true],
            ['name' => 'Birthday & Anniversary', 'slug' => 'birthday-anniversary', 'occasion' => 'Celebration', 'description' => 'Meaningful intention boxes for milestones.', 'sort_order' => 3, 'is_featured' => true],
            ['name' => 'Corporate & Festive Hampers', 'slug' => 'corporate-gifts', 'occasion' => 'Corporate', 'description' => 'Bulk crystal desk sets & luxury gift hampers.', 'sort_order' => 4, 'is_featured' => true],
        ];

        $giftingMap = [];
        foreach ($gifting as $g) {
            $giftingMap[$g['slug']] = GiftingCategory::updateOrCreate(['slug' => $g['slug']], $g + ['is_active' => true]);
        }

        $products = [
            [
                'sku' => 'DA-BRC-PYR-001',
                'slug' => 'natural-pyrite-abundance-bracelet',
                'name' => 'Natural Pyrite Abundance Bracelet',
                'category_id' => $categoryMap['bracelets']->id,
                'short_description' => 'Handcrafted golden pyrite beads strapping prosperity & confident focus onto your wrist.',
                'description' => 'Crafted with natural Peruvian pyrite beads, this bracelet is cleansed prior to dispatch. Presented as a traditional symbol of focus and abundance.',
                'color' => 'Gold',
                'material' => 'Natural Pyrite Stone',
                'price' => 1299.00,
                'compare_at_price' => 1699.00,
                'stock_quantity' => 35,
                'has_variants' => true,
                'is_active' => true,
                'is_featured' => true,
                'is_bestseller' => true,
                'is_trending' => true,
                'rating_average' => 4.90,
                'reviews_count' => 24,
                'meanings' => ['wealth-abundance', 'confidence-focus'],
                'crystals' => ['pyrite'],
                'gifting' => ['gifts-for-him', 'corporate-gifts'],
                'variants' => [
                    ['name' => '6mm Bead (Subtle)', 'sku' => 'DA-BRC-PYR-001-6MM', 'attributes' => ['bead_size' => '6mm'], 'price' => 1099.00, 'compare_at_price' => 1499.00, 'stock_quantity' => 15],
                    ['name' => '8mm Bead (Classic)', 'sku' => 'DA-BRC-PYR-001-8MM', 'attributes' => ['bead_size' => '8mm'], 'price' => 1299.00, 'compare_at_price' => 1699.00, 'stock_quantity' => 20],
                ],
            ],
            [
                'sku' => 'DA-PND-RSQ-002',
                'slug' => 'rose-quartz-heart-harmony-pendant',
                'name' => 'Rose Quartz Heart Harmony Pendant',
                'category_id' => $categoryMap['pendants']->id,
                'short_description' => 'Polished Madagascar rose quartz heart suspended on a delicate gold-toned chain.',
                'description' => 'A luminous blush-pink rose quartz pendant traditionally worn close to the heart chakra for gentle warmth and emotional balance.',
                'color' => 'Pink',
                'material' => 'Rose Quartz & Brass Gold Vermeil',
                'price' => 1499.00,
                'compare_at_price' => 1999.00,
                'stock_quantity' => 22,
                'has_variants' => false,
                'is_active' => true,
                'is_featured' => true,
                'is_new_arrival' => true,
                'rating_average' => 4.80,
                'reviews_count' => 18,
                'meanings' => ['love-harmony', 'calm-peace'],
                'crystals' => ['rose-quartz'],
                'gifting' => ['gifts-for-her', 'birthday-anniversary'],
                'variants' => [],
            ],
            [
                'sku' => 'DA-CLU-AME-003',
                'slug' => 'amethyst-serenity-geode-cluster',
                'name' => 'Amethyst Serenity Geode Cluster',
                'category_id' => $categoryMap['clusters-pyramids']->id,
                'short_description' => 'Natural Brazilian violet amethyst cluster for meditation altars and serene interiors.',
                'description' => 'Each natural amethyst cluster features glistening violet terminations that bring quiet luxury to bedside tables and meditation corners.',
                'color' => 'Violet',
                'material' => 'Natural Amethyst Crystal',
                'price' => 2499.00,
                'compare_at_price' => 2999.00,
                'stock_quantity' => 12,
                'has_variants' => false,
                'is_active' => true,
                'is_featured' => true,
                'is_bestseller' => true,
                'rating_average' => 4.95,
                'reviews_count' => 14,
                'meanings' => ['calm-peace', 'healing-meditation'],
                'crystals' => ['amethyst'],
                'gifting' => ['birthday-anniversary', 'corporate-gifts'],
                'variants' => [],
            ],
            [
                'sku' => 'DA-RUD-5MK-004',
                'slug' => 'authentic-5-mukhi-nepalese-rudraksha-mala',
                'name' => 'Authentic 5 Mukhi Nepalese Rudraksha Mala',
                'category_id' => $categoryMap['rudraksha']->id,
                'short_description' => '108+1 hand-knotted sacred 5 Mukhi Rudraksha beads for japa and peaceful grounding.',
                'description' => 'Sourced responsibly and traditionally knotted with cotton thread, ideal for daily meditation, chanting, and mindful routines.',
                'color' => 'Natural Brown',
                'material' => '5 Mukhi Rudraksha',
                'price' => 1799.00,
                'compare_at_price' => 2299.00,
                'stock_quantity' => 18,
                'has_variants' => false,
                'is_active' => true,
                'is_featured' => true,
                'is_trending' => true,
                'rating_average' => 4.85,
                'reviews_count' => 31,
                'meanings' => ['protection', 'healing-meditation', 'calm-peace'],
                'crystals' => ['black-tourmaline'],
                'gifting' => ['gifts-for-him', 'gifts-for-her'],
                'variants' => [],
            ],
        ];

        foreach ($products as $pData) {
            $meaningsList = $pData['meanings'];
            $crystalsList = $pData['crystals'];
            $giftingList = $pData['gifting'];
            $variantsList = $pData['variants'];
            unset($pData['meanings'], $pData['crystals'], $pData['gifting'], $pData['variants']);

            $product = Product::updateOrCreate(['sku' => $pData['sku']], $pData);

            $product->meanings()->sync(collect($meaningsList)->map(fn ($s) => $meaningMap[$s]->id));
            $product->crystals()->sync(collect($crystalsList)->map(fn ($s) => $crystalMap[$s]->id));
            $product->giftingCategories()->sync(collect($giftingList)->map(fn ($s) => $giftingMap[$s]->id));

            foreach ($variantsList as $vData) {
                ProductVariant::updateOrCreate(
                    ['sku' => $vData['sku']],
                    $vData + ['product_id' => $product->id, 'is_active' => true]
                );
            }
        }

        Banner::updateOrCreate(
            ['title' => 'Sacred Crystals & Intentional Luxury'],
            [
                'subtitle' => 'Ethically sourced crystal bracelets, authentic Rudraksha, and meaningful gift hampers crafted for everyday serenity.',
                'badge_text' => 'New Spiritual Collection',
                'button_text' => 'Shop Collection',
                'button_url' => '/shop',
                'placement' => 'hero',
                'sort_order' => 1,
                'is_active' => true,
            ]
        );

        $blogs = [
            [
                'slug' => 'how-to-choose-crystal-by-your-daily-intention',
                'title' => 'How to Choose a Crystal by Your Daily Intention',
                'category' => 'Crystal Guides',
                'excerpt' => 'A calm beginner-friendly guide to pairing Pyrite, Amethyst, Rose Quartz, and Black Tourmaline with your space.',
                'content' => '<p>Choosing a crystal begins with clarity of intention—whether you seek a calmer bedside corner with Amethyst or a grounded workspace with Pyrite and Black Tourmaline.</p>',
                'read_time_minutes' => 4,
            ],
            [
                'slug' => 'creating-a-quiet-evening-sanctuary-with-amethyst',
                'title' => 'Creating a Quiet Evening Sanctuary With Amethyst',
                'category' => 'Mindful Rituals',
                'excerpt' => 'Simple ways to pair violet amethyst clusters and gentle candlelight for restful evening reflection.',
                'content' => '<p>Setting aside ten quiet minutes each evening beside a natural amethyst cluster helps transition from busy work hours into calm presence.</p>',
                'read_time_minutes' => 3,
            ],
            [
                'slug' => 'understanding-authentic-5-mukhi-rudraksha',
                'title' => 'Understanding Authentic 5 Mukhi Rudraksha',
                'category' => 'Sacred Traditions',
                'excerpt' => 'How traditional Nepalese Rudraksha beads are knotted, cleansed, and worn during daily meditation.',
                'content' => '<p>Traditionally revered across Vedic culture, the 5 Mukhi Rudraksha is worn for steady focus, prayer, and mindful everyday grounding.</p>',
                'read_time_minutes' => 5,
            ],
        ];

        foreach ($blogs as $blogItem) {
            Blog::updateOrCreate(
                ['slug' => $blogItem['slug']],
                $blogItem + ['is_published' => true, 'published_at' => now()]
            );
        }
    }
}
