<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Category;
use App\Models\Crystal;
use App\Models\GiftingCategory;
use App\Models\Meaning;
use App\Models\Page;
use App\Models\Product;
use App\Models\ProductType;
use App\Models\Setting;
use Illuminate\Http\Response;

class SeoController extends Controller
{
    public function sitemap(): Response
    {
        $urls = collect([
            ['loc' => route('home'), 'priority' => '1.0'],
            ['loc' => route('shop'), 'priority' => '0.9'],
            ['loc' => route('booking.create'), 'priority' => '0.9'],
            ['loc' => route('categories.index'), 'priority' => '0.8'],
            ['loc' => route('product-types.index'), 'priority' => '0.8'],
            ['loc' => route('meanings.index'), 'priority' => '0.8'],
            ['loc' => route('crystals.index'), 'priority' => '0.8'],
            ['loc' => route('certificates.index'), 'priority' => '0.7'],
            ['loc' => route('pages.ritual'), 'priority' => '0.7'],
            ['loc' => route('blog.index'), 'priority' => '0.7'],
            ['loc' => route('contact'), 'priority' => '0.6'],
        ]);

        Category::active()->get(['slug', 'updated_at'])->each(function ($c) use ($urls) {
            $urls->push(['loc' => route('categories.show', $c->slug), 'lastmod' => $c->updated_at->toAtomString(), 'priority' => '0.7']);
        });
        if (\Illuminate\Support\Facades\Schema::hasTable('product_types')) {
            ProductType::active()->get(['slug', 'updated_at'])->each(function ($pt) use ($urls) {
                $urls->push(['loc' => route('product-types.show', $pt->slug), 'lastmod' => $pt->updated_at->toAtomString(), 'priority' => '0.8']);
            });
        }
        Meaning::active()->get(['slug', 'updated_at'])->each(function ($m) use ($urls) {
            $urls->push(['loc' => route('meanings.show', $m->slug), 'lastmod' => $m->updated_at->toAtomString(), 'priority' => '0.7']);
        });
        Crystal::active()->get(['slug', 'updated_at'])->each(function ($cr) use ($urls) {
            $urls->push(['loc' => route('crystals.show', $cr->slug), 'lastmod' => $cr->updated_at->toAtomString(), 'priority' => '0.7']);
        });
        GiftingCategory::active()->get(['slug', 'updated_at'])->each(function ($g) use ($urls) {
            $urls->push(['loc' => route('gifting.show', $g->slug), 'lastmod' => $g->updated_at->toAtomString(), 'priority' => '0.7']);
        });
        Product::active()->get(['slug', 'updated_at'])->each(function ($p) use ($urls) {
            $urls->push(['loc' => route('product.show', $p->slug), 'lastmod' => $p->updated_at->toAtomString(), 'priority' => '0.8']);
        });
        Blog::published()->get(['slug', 'updated_at'])->each(function ($b) use ($urls) {
            $urls->push(['loc' => route('blog.show', $b->slug), 'lastmod' => $b->updated_at->toAtomString(), 'priority' => '0.6']);
        });
        Page::where('is_active', true)->get(['slug', 'updated_at'])->each(function ($pg) use ($urls) {
            $urls->push(['loc' => url('/' . $pg->slug), 'lastmod' => $pg->updated_at->toAtomString(), 'priority' => '0.5']);
        });

        $xml = view('seo.sitemap', ['urls' => $urls->unique('loc')->values()])->render();

        return response($xml, 200, ['Content-Type' => 'application/xml']);
    }

    public function robots(): Response
    {
        $privatePaths = [
            'Disallow: /admin',
            'Disallow: /setup',
            'Disallow: /db-upgrade',
            'Disallow: /cart',
            'Disallow: /checkout',
            'Disallow: /account',
            'Disallow: /wishlist',
            'Disallow: /api/',
        ];

        $aiCrawlers = [
            'OAI-SearchBot',
            'GPTBot',
            'ChatGPT-User',
            'Google-Extended',
            'PerplexityBot',
            'ClaudeBot',
            'Claude-Web',
            'anthropic-ai',
            'Applebot-Extended',
            'Bingbot',
        ];

        $lines = array_merge(['User-agent: *', 'Allow: /'], $privatePaths, ['']);

        foreach ($aiCrawlers as $bot) {
            $lines[] = "User-agent: {$bot}";
            $lines[] = 'Allow: /';
            foreach ($privatePaths as $rule) {
                $lines[] = $rule;
            }
            $lines[] = '';
        }

        $lines[] = 'Sitemap: ' . url('/sitemap.xml');
        $lines[] = '# AI Discovery: ' . url('/llms.txt');

        return response(implode("\n", $lines), 200, ['Content-Type' => 'text/plain; charset=utf-8']);
    }

    public function llms(): Response
    {
        $email = Setting::getValue('support_email', 'support@crystalurja.in');
        $phone = Setting::getValue('support_phone', '+91 9315695557');
        $address = Setting::getValue('store_address', 'Mohan Garden, Uttam Nagar, 110059, New Delhi');

        $lines = [
            '# Crystal ऊर्जा (CrystalUrja / Crystal Urja)',
            '',
            '> CrystalUrja (Crystal ऊर्जा — https://crystalurja.in) — Shop Positive • Wear Positive. India\'s spiritual sanctuary for 100% authentic, earth-mined healing crystals, crystal stones, crystal trees, crystal bracelets, Rudraksha beads, and Lal Kitab / crystal consultations.',
            '',
            '## Brand & Leadership (E-E-A-T)',
            '- **Brand Name:** Crystal ऊर्जा (also known as CrystalUrja, Crystal Urja — A Brand of Divine Blessing)',
            '- **Official Website:** https://crystalurja.in',
            '- **Founders:** Ankita Garg (Co-Founder & CEO, Certified Crystal Healer & Lal Kitab Astrologer) & Vippul Vasudeva (Founder & Crystal Wellness Specialist)',
            '- **Location:** ' . $address,
            '- **Support Hours:** Monday – Friday, 10:00 AM – 6:00 PM IST',
            '- **Support Email:** ' . $email,
            '- **WhatsApp / Phone:** ' . $phone,
            '',
            '## Core Offerings & Pricing (INR)',
            '- **Healing Crystals & Bracelets:** Amethyst, Rose Quartz, Citrine, Pyrite, Green Aventurine, Black Tourmaline, Tiger Eye, Clear Quartz, Selenite, Labradorite, Lapis Lazuli, and 50gm/100gm crystal tumbles.',
            '- **Authentic Rudraksha:** Natural 2 Mukhi, 5 Mukhi, and 7 Mukhi Rudraksha beads and malas.',
            '- **Astrology & Personal Consultation:** 40-minute 1-on-1 online session (₹1,100).',
            '- **Crystal Consultation:** 10–15 minute focused crystal selection session (₹250).',
            '',
            '## Shipping, Payments & Returns (India)',
            (function () {
                $shipping = \App\Models\ShippingMethod::where('is_active', true)->orderBy('sort_order')->first();
                $freeAbove = number_format((float) ($shipping?->free_above_amount ?? 2000), 0);
                $flatCost = number_format((float) ($shipping?->cost ?? 70), 0);
                return "- **Prepaid Shipping:** Free standard shipping across India on orders ₹{$freeAbove} and above (flat ₹{$flatCost} below ₹{$freeAbove}); 1–3 business days dispatch, 5–7 business days metro / 7–10 business days rest of India.";
            })(),
            '- **Payments:** UPI (Google Pay, PhonePe, Paytm, BHIM) and Razorpay. Cash on Delivery (COD) is not available.',
            '- **Returns & Replacements:** Approved for transit damage, manufacturing defects, or incorrect/missing items reported within 24–48 hours with an unedited 360-degree unboxing video.',
            '',
            '## Key Pages',
            '- [Home](' . route('home') . ')',
            '- [Shop All Crystals](' . route('shop') . ')',
            '- [Book Consultation](' . route('booking.create') . ')',
            '- [About Us](' . url('/about-us') . ')',
            '- [Certificates & Authenticity](' . route('certificates.index') . ')',
            '- [Frequently Asked Questions](' . route('pages.faq') . ')',
            '- [Shipping Policy](' . route('pages.shipping') . ')',
            '- [Return & Refund Policy](' . route('pages.returns') . ')',
            '- [Privacy Policy](' . route('pages.privacy') . ')',
            '- [Terms & Conditions](' . route('pages.terms') . ')',
            '- [Full Catalog & Guides Index](' . route('seo.llms_full') . ')',
        ];

        return response(implode("\n", $lines), 200, ['Content-Type' => 'text/plain; charset=utf-8']);
    }

    public function llmsFull(): Response
    {
        $lines = [
            $this->llms()->getContent(),
            '',
            '## Active Categories',
        ];

        Category::active()->get(['name', 'slug', 'description'])->each(function ($cat) use (&$lines) {
            $desc = trim(strip_tags((string) $cat->description));
            $lines[] = '- [' . $cat->name . '](' . route('categories.show', $cat->slug) . ')' . ($desc !== '' ? ': ' . $desc : '');
        });

        $lines[] = '';
        $lines[] = '## Crystal Meanings & Intentions';
        Meaning::active()->get(['name', 'slug', 'tagline'])->each(function ($m) use (&$lines) {
            $lines[] = '- [' . $m->name . '](' . route('meanings.show', $m->slug) . ')' . ($m->tagline ? ': ' . $m->tagline : '');
        });

        $lines[] = '';
        $lines[] = '## Featured Active Products';
        Product::active()->take(60)->get(['name', 'slug', 'price', 'short_description'])->each(function ($p) use (&$lines) {
            $desc = trim(strip_tags((string) $p->short_description));
            $lines[] = '- [' . $p->name . '](' . route('product.show', $p->slug) . ') — ₹' . number_format((float) $p->price, 0) . ($desc !== '' ? ' — ' . $desc : '');
        });

        $lines[] = '';
        $lines[] = '## Journal & Spiritual Guides';
        Blog::published()->take(30)->get(['title', 'slug', 'excerpt'])->each(function ($b) use (&$lines) {
            $excerpt = trim(strip_tags((string) $b->excerpt));
            $lines[] = '- [' . $b->title . '](' . route('blog.show', $b->slug) . ')' . ($excerpt !== '' ? ': ' . $excerpt : '');
        });

        return response(implode("\n", $lines), 200, ['Content-Type' => 'text/plain; charset=utf-8']);
    }
}
