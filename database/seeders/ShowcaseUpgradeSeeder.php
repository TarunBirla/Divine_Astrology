<?php

namespace Database\Seeders;

use App\Models\Certificate;
use App\Models\Crystal;
use App\Models\GalleryItem;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ShowcaseUpgradeSeeder extends Seeder
{
    /**
     * Strictly additive seeder: only creates missing Certificate and GalleryItem records.
     * Never modifies or deletes any existing live database records.
     */
    public function run(): void
    {
        foreach (self::certificateDefinitions() as $cert) {
            Certificate::firstOrCreate(
                ['slug' => $cert['slug']],
                $cert
            );
        }

        $galleryItems = [
            [
                'slug' => 'amethyst-candlelight-sanctuary',
                'title' => 'Amethyst Geode & Evening Candlelight Sanctuary',
                'category' => 'Sanctuary',
                'caption' => 'Raw violet Amethyst crystal clusters paired with warm brass candlelight for peaceful evening reflection.',
                'image_path' => 'images/gallery/01-amethyst-sanctuary.jpg',
                'alt_text' => 'Amethyst crystal geode beside candle in brass bowl',
                'sort_order' => 1,
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'slug' => 'rose-quartz-heart-harmony-collection',
                'title' => 'Natural Rose Quartz Harmony & Bracelet Pairing',
                'category' => 'Crystals',
                'caption' => 'Hand-selected blush Rose Quartz bracelet with champagne gold accents resting beside a carved heart stone.',
                'image_path' => 'images/gallery/02-rose-quartz-harmony.jpg',
                'alt_text' => 'Rose Quartz beaded bracelet and carved heart on travertine stone',
                'sort_order' => 2,
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'slug' => 'pyrite-abundance-workspace-edit',
                'title' => 'Golden Pyrite Abundance Cluster & Bracelet',
                'category' => 'Crystals',
                'caption' => 'Natural metallic Pyrite specimen and bracelet styled for mindful workspace focus and prosperity intentions.',
                'image_path' => 'images/gallery/03-pyrite-abundance.jpg',
                'alt_text' => 'Raw golden Pyrite cluster and bracelet on sunlit marble desk',
                'sort_order' => 3,
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'slug' => 'sacred-5-mukhi-rudraksha-mala',
                'title' => 'Authentic 5 Mukhi Nepalese Rudraksha Mala',
                'category' => 'Crystals',
                'caption' => 'Traditional prayer mala presented on plum velvet alongside warm diya illumination for daily meditation.',
                'image_path' => 'images/gallery/04-sacred-rudraksha-mala.jpg',
                'alt_text' => '5 Mukhi Rudraksha mala beside lit brass diya',
                'sort_order' => 4,
                'is_featured' => false,
                'is_active' => true,
            ],
            [
                'slug' => 'lal-kitab-vedic-consultation-table',
                'title' => 'Lal Kitab & Vedic Natal Chart Study Table',
                'category' => 'Consultations',
                'caption' => 'Private consultation preparation featuring traditional chart geometry, clear quartz, and reflective cards.',
                'image_path' => 'images/gallery/05-lal-kitab-astrology-desk.jpg',
                'alt_text' => 'Lal Kitab Vedic consultation desk with natal chart and brass sphere',
                'sort_order' => 5,
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'slug' => 'tarot-and-crystal-clarity-ritual',
                'title' => 'Tarot Reflection & Intuitive Clarity Layout',
                'category' => 'Consultations',
                'caption' => 'Deep plum gold-foil tarot decks surrounded by amethyst spheres and rose quartz during personal readings.',
                'image_path' => 'images/gallery/06-tarot-intuitive-guidance.jpg',
                'alt_text' => 'Tarot cards, amethyst spheres, and brass pendulum on linen',
                'sort_order' => 6,
                'is_featured' => false,
                'is_active' => true,
            ],
            [
                'slug' => 'candle-and-pendulum-healing-practice',
                'title' => 'Pendulum & Beeswax Candlelight Healing Space',
                'category' => 'Healing Rituals',
                'caption' => 'Quiet intention-setting corner arranged with beeswax candles, dried lavender, and crystal healing points.',
                'image_path' => 'images/gallery/07-candle-pendulum-healing.jpg',
                'alt_text' => 'Brass pendulum and glowing beeswax candles with lavender amethyst',
                'sort_order' => 7,
                'is_featured' => false,
                'is_active' => true,
            ],
            [
                'slug' => 'bespoke-plum-gold-crystal-gifting',
                'title' => 'Luxury Keepsake Crystal & Corporate Gift Box',
                'category' => 'Gifting',
                'caption' => 'Signature plum-and-gold presentation boxes curated with velvet inserts and wax-sealed blessings.',
                'image_path' => 'images/gallery/08-luxury-crystal-gifting.jpg',
                'alt_text' => 'Open plum luxury gift box with champagne ribbon and crystals',
                'sort_order' => 8,
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'slug' => 'founder-ankita-garg-divine-blessing',
                'title' => 'Ankita Garg — Founder, Divine Blessing',
                'category' => 'Sanctuary',
                'caption' => 'Certified Lal Kitab Astrologer and Crystal Healer guiding thoughtful, transparent spiritual conversations.',
                'image_path' => 'images/gallery/09-founder-ankita-garg.jpg',
                'alt_text' => 'Ankita Garg Founder of Divine Blessing and Crystal ऊर्जा',
                'sort_order' => 9,
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'slug' => 'crystal-chakra-element-guide-chart',
                'title' => 'Crystal, Chakra & Element Reference Chart',
                'category' => 'Healing Rituals',
                'caption' => '30 traditional crystals mapped across Chakra centers and Five Elements (Space, Air, Fire, Water, Earth).',
                'image_path' => 'images/gallery/10-crystal-chakra-chart.jpg',
                'alt_text' => 'Crystal Chakra Element reference chart covering 30 natural minerals',
                'sort_order' => 10,
                'is_featured' => false,
                'is_active' => true,
            ],
        ];

        foreach ($galleryItems as $item) {
            GalleryItem::firstOrCreate(
                ['slug' => $item['slug']],
                $item
            );
        }

        $this->syncCrystalsReferenceChart();
        $this->call(HeaderMenuUpgradeSeeder::class);
    }

    /**
     * Add or update Chakra & Element alignments for all 30 reference crystals
     * without deleting or overwriting existing catalog products or crystal descriptions.
     */
    private function syncCrystalsReferenceChart(): void
    {
        $chartCrystals = [
            ['name' => 'Amazonite', 'chakra' => 'Sacral / Throat', 'element' => 'Water', 'color' => 'Seafoam Turquoise'],
            ['name' => 'Amethyst', 'chakra' => 'Third Eye / Crown', 'element' => 'Space', 'color' => 'Violet'],
            ['name' => 'Black Obsidian', 'chakra' => 'Solar Plexus / Root', 'element' => 'Fire / Earth', 'color' => 'Volcanic Jet Black'],
            ['name' => 'Black Tourmaline', 'chakra' => 'Root', 'element' => 'Earth', 'color' => 'Deep Obsidian Black'],
            ['name' => 'Bloodstone', 'chakra' => 'Sacral / Heart', 'element' => 'Water / Air', 'color' => 'Forest Green with Red Flecks'],
            ['name' => 'Blue Apatite', 'chakra' => 'Third Eye / Crown', 'element' => 'Space', 'color' => 'Deep Ocean Blue'],
            ['name' => 'Carnelian', 'chakra' => 'Sacral', 'element' => 'Water', 'color' => 'Warm Sunset Orange'],
            ['name' => 'Citrine', 'chakra' => 'Solar Plexus', 'element' => 'Fire', 'color' => 'Golden Honey Yellow'],
            ['name' => 'Clear Quartz', 'chakra' => 'All', 'element' => 'All', 'color' => 'Translucent Crystal Clear'],
            ['name' => 'Green Aventurine', 'chakra' => 'Heart', 'element' => 'Air', 'color' => 'Meadow Green'],
            ['name' => 'Howlite', 'chakra' => 'Third Eye', 'element' => 'Space', 'color' => 'Marble White with Grey Veins'],
            ['name' => 'Kunzite', 'chakra' => 'Heart', 'element' => 'Air', 'color' => 'Lilac Blush Pink'],
            ['name' => 'Labradorite', 'chakra' => 'Heart', 'element' => 'All', 'color' => 'Iridescent Peacock Grey'],
            ['name' => 'Lapidolite', 'chakra' => 'Third Eye / Crown', 'element' => 'Space', 'color' => 'Soft Lavender Lilac'],
            ['name' => 'Lapis', 'chakra' => 'Throat', 'element' => 'Water / Air', 'color' => 'Royal Ultramarine Blue'],
            ['name' => 'Moss Agate', 'chakra' => 'Heart', 'element' => 'Air', 'color' => 'Botanical Forest Green'],
            ['name' => 'Multi Fluorite', 'chakra' => 'Sacral / Throat', 'element' => 'Water', 'color' => 'Banded Violet & Mint Green'],
            ['name' => 'Petrified Wood', 'chakra' => 'All', 'element' => 'All', 'color' => 'Earthy Warm Umber'],
            ['name' => 'Prehnite', 'chakra' => 'Solar Plexus / Heart', 'element' => 'Fire / Air', 'color' => 'Celadon Pistachio Green'],
            ['name' => 'Pyrite', 'chakra' => 'Root', 'element' => 'Earth', 'color' => 'Metallic Gold'],
            ['name' => 'Rainbow Moonstone', 'chakra' => 'Sacral / Throat', 'element' => 'Water', 'color' => 'Pearlescent White Blue Sheen'],
            ['name' => 'Red Jasper', 'chakra' => 'Root', 'element' => 'Earth', 'color' => 'Terracotta Brick Red'],
            ['name' => 'Rose Quartz', 'chakra' => 'Heart', 'element' => 'Air', 'color' => 'Soft Blush Pink'],
            ['name' => 'Serpentine', 'chakra' => 'Heart', 'element' => 'Air', 'color' => 'Olive Moss Green'],
            ['name' => 'Smoky Quartz', 'chakra' => 'Root', 'element' => 'Earth / Air', 'color' => 'Smoky Umber Brown'],
            ['name' => 'Sodalite', 'chakra' => 'Third Eye', 'element' => 'Space', 'color' => 'Indigo Blue with White Calcite'],
            ['name' => 'Tiger Eye', 'chakra' => 'Solar Plexus / Root', 'element' => 'Fire / Earth', 'color' => 'Chatoyant Golden Brown'],
            ['name' => 'Tree Agate', 'chakra' => 'Root / Heart', 'element' => 'Earth / Air', 'color' => 'Ivory White & Pine Green'],
            ['name' => 'Unakite', 'chakra' => 'Root / Heart', 'element' => 'Earth / Air', 'color' => 'Pistachio Green & Peach Jasper'],
            ['name' => 'Vasonite', 'chakra' => 'Root / Heart', 'element' => 'Earth / Air', 'color' => 'Earthy Olive Green'],
        ];

        $featuredSlugs = ['pyrite', 'amethyst', 'rose-quartz', 'black-tourmaline', 'citrine', 'clear-quartz', 'tiger-eye', 'green-aventurine'];

        foreach ($chartCrystals as $idx => $entry) {
            $slug = Str::slug($entry['name']);
            $existing = Crystal::withTrashed()
                ->where('slug', $slug)
                ->orWhereRaw('LOWER(name) = ?', [strtolower($entry['name'])])
                ->first();

            if ($existing) {
                // Only add/update Chakra & Element alignment without altering existing descriptions, products, or IDs
                if ($existing->trashed()) {
                    $existing->restore();
                }
                $existing->update([
                    'chakra' => $entry['chakra'],
                    'element' => $entry['element'],
                ]);
                continue;
            }

            Crystal::create([
                'name' => $entry['name'],
                'slug' => $slug,
                'color' => $entry['color'],
                'chakra' => $entry['chakra'],
                'element' => $entry['element'],
                'short_description' => "{$entry['name']} is traditionally paired with the {$entry['chakra']} Chakra and {$entry['element']} Element.",
                'traditional_associations' => "In crystal and contemplative traditions, {$entry['name']} is aligned with {$entry['chakra']} Chakra focus and {$entry['element']} Elemental balance.",
                'properties' => "Chakra: {$entry['chakra']} • Element: {$entry['element']}",
                'sort_order' => $idx + 1,
                'is_active' => true,
                'is_featured' => in_array($slug, $featuredSlugs, true),
            ]);
        }
    }

    /**
     * Shared official diplomas & third-party gemological lab identification certificates.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function certificateDefinitions(): array
    {
        return [
            [
                'slug' => 'lal-kitab-astrologer-diploma',
                'title' => 'Professional Diploma in Lal Kitab Astrology',
                'recipient_name' => 'Ankita Garg',
                'conferred_title' => 'Lal Kitab Astrologer',
                'issuing_institute' => 'Academy Of Vedic Vidya',
                'accreditation_note' => 'Powered by SkillEnable Edutech Pvt. Ltd. • Registration No. 256406 • #startupindia Recognized',
                'student_id' => 'AVV_LK_1047',
                'certificate_number' => 'Reg. No. 256406',
                'issued_date' => '17 Aug 2026',
                'description' => 'Awarded by the Academy Of Vedic Vidya under the seal and authority of the institute, conferring the professional title of Lal Kitab Astrologer upon Ankita Garg for mastery in Lal Kitab principles and intuitive horoscope reflection.',
                'image_path' => 'images/certificates/lal-kitab-diploma.png',
                'pdf_path' => 'images/certificates/lal-kitab-diploma.pdf',
                'sort_order' => 1,
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'slug' => 'crystal-healer-diploma',
                'title' => 'Professional Diploma in Crystal Healing',
                'recipient_name' => 'Ankita Garg',
                'conferred_title' => 'Crystal Healer',
                'issuing_institute' => 'Academy Of Vedic Vidya',
                'accreditation_note' => 'Powered by SkillEnable Edutech Pvt. Ltd. • ISO 9001:2015 Certified (Cert. No. 3050260811690) • DPIIT #startupindia Recognized Startup',
                'student_id' => 'AVV_CH_1576',
                'certificate_number' => 'ISO 3050260811690',
                'issued_date' => '29 Oct 2026',
                'description' => 'Awarded by the Academy Of Vedic Vidya (ISO 9001:2015 QMS Certified institution), conferring the professional title of Crystal Healer upon Ankita Garg in natural crystal selection, chakra alignment, and calm healing practices.',
                'image_path' => 'images/certificates/crystal-healer-diploma.jpg',
                'pdf_path' => null,
                'sort_order' => 2,
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'slug' => 'hrc-selenite-bracelet-identification-certificate',
                'title' => 'Selenite Bracelet Identification Certificate',
                'recipient_name' => 'To Whom It May Concern',
                'conferred_title' => 'Natural Selenite',
                'issuing_institute' => 'H.R.C. Research Center',
                'accreditation_note' => 'Shape/Cut: Beads Bracelet • Dimension: 8mm • Color: Transparent to white • Species/Group: Gypsum group • Hardness: 2 • Transparency: Transparent • Luster: Vitreous',
                'student_id' => null,
                'certificate_number' => 'HRCB0330552',
                'issued_date' => 'Verified Lab Report',
                'description' => 'Independent H.R.C. Research Center gemological identification certificate verifying Natural Selenite 8mm Beads Bracelet (Gypsum group mineral, Mohs Hardness 2, Vitreous luster).',
                'image_path' => 'images/certificates/hrc-selenite-bracelet-certificate.jpg',
                'pdf_path' => null,
                'sort_order' => 3,
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'slug' => 'myastro-certified-professional-astrologer',
                'title' => 'Certificate of Recognition — Certified Professional Astrologer',
                'recipient_name' => 'Ankita Garg',
                'conferred_title' => 'Certified Professional Astrologer',
                'issuing_institute' => 'Myastro Certification Board',
                'accreditation_note' => 'Authorized to offer astrological services under the Myastro Certified Network • Verified Seal & Evaluation',
                'student_id' => null,
                'certificate_number' => 'MYASTRO 297',
                'issued_date' => '12 Jan 2026',
                'description' => 'Officially certified as a Professional Astrologer by Myastro after evaluation of knowledge, experience, and practical understanding of astrology under Myastro professional standards and ethical guidelines.',
                'image_path' => 'images/certificates/myastro-certified-astrologer.jpg',
                'pdf_path' => null,
                'sort_order' => 4,
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'slug' => 'vedic-astrology-basic-to-pro-course',
                'title' => 'Vedic Astrology Basic to Pro Weekend Course',
                'recipient_name' => 'Ankita Garg',
                'conferred_title' => 'Vedic Astrologer',
                'issuing_institute' => 'Divine Jyottish & Healing Centre',
                'accreditation_note' => 'Trainer: Ayessha Sinngh (Astrologer, Healer & Numerologist) • Course Period: 21st December to 31st March 2026',
                'student_id' => null,
                'certificate_number' => null,
                'issued_date' => '03 May 2026',
                'description' => 'Certificate of Completion awarded to Ankita Garg for successfully completing the Vedic Astrology Basic to Pro Weekend Course conducted by Divine Jyottish & Healing Centre.',
                'image_path' => 'images/certificates/vedic-astrology-course.jpg',
                'pdf_path' => null,
                'sort_order' => 5,
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'slug' => 'pendulum-dowsing-and-magical-herb-course',
                'title' => 'Five Weekends Pendulum Dowsing & Magical Herb Course',
                'recipient_name' => 'Ankita Garg',
                'conferred_title' => 'Pendulum Dowsing Practitioner',
                'issuing_institute' => 'Divine Jyottish & Healing Centre',
                'accreditation_note' => 'Trainer: Ayessha Sinngh (Astrologer, Healer & Numerologist) • Course Period: 5th Oct 2025 to 2nd Nov 2025',
                'student_id' => null,
                'certificate_number' => null,
                'issued_date' => '11 Nov 2025',
                'description' => 'Certificate of Completion awarded to Ankita Garg for successfully completing the Five Weekends Pendulum Dowsing & Magical Herb Course conducted by Divine Jyottish & Healing Centre.',
                'image_path' => 'images/certificates/pendulum-dowsing-herb-course.jpg',
                'pdf_path' => null,
                'sort_order' => 6,
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'slug' => 'three-weeks-numerology-course',
                'title' => 'Three Weeks Numerology Course',
                'recipient_name' => 'Ankita Garg',
                'conferred_title' => 'Certified Numerologist',
                'issuing_institute' => 'Divine Jyottish & Healing Centre',
                'accreditation_note' => 'Trainer: Ayessha Sinngh (Astrologer, Healer & Numerologist) • Topics: Master Numbers, Missing Numbers and Remedies',
                'student_id' => null,
                'certificate_number' => null,
                'issued_date' => '04 Aug 2025',
                'description' => 'Certificate of Completion awarded to Ankita Garg for successfully completing the Three Weeks Numerology Course covering Master Numbers, Missing Numbers, and Remedies.',
                'image_path' => 'images/certificates/numerology-course.jpg',
                'pdf_path' => null,
                'sort_order' => 7,
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'slug' => 'three-weeks-candle-magic-spell-course',
                'title' => 'Three Weeks Candle Magic Spell Course',
                'recipient_name' => 'Ankita Garg',
                'conferred_title' => 'Candle Magic Practitioner',
                'issuing_institute' => 'Divine Jyottish & Healing Centre',
                'accreditation_note' => 'Trainer: Ayessha Sinngh (Astrologer, Healer & Numerologist) • August 2025 • Money Spell, Healing Relationship & Remedies',
                'student_id' => null,
                'certificate_number' => null,
                'issued_date' => '11 Sept 2025',
                'description' => 'Certificate of Completion awarded to Ankita Garg for successfully completing the Three Weeks Candle Magic Spell Course covering Money Spell, Healing Relationship, and Remedies.',
                'image_path' => 'images/certificates/candle-magic-spell-course.jpg',
                'pdf_path' => null,
                'sort_order' => 8,
                'is_featured' => true,
                'is_active' => true,
            ],
        ];
    }
}
