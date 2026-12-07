<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Category;
use App\Models\Crystal;
use App\Models\GiftingCategory;
use App\Models\Meaning;
use App\Models\Page;
use App\Models\Product;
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
            ['loc' => route('meanings.index'), 'priority' => '0.8'],
            ['loc' => route('crystals.index'), 'priority' => '0.8'],
            ['loc' => route('gifting.index'), 'priority' => '0.8'],
            ['loc' => route('certificates.index'), 'priority' => '0.7'],
            ['loc' => route('gallery.index'), 'priority' => '0.7'],
            ['loc' => route('blog.index'), 'priority' => '0.7'],
            ['loc' => route('contact'), 'priority' => '0.6'],
        ]);

        Category::active()->get(['slug', 'updated_at'])->each(function ($c) use ($urls) {
            $urls->push(['loc' => route('categories.show', $c->slug), 'lastmod' => $c->updated_at->toAtomString(), 'priority' => '0.7']);
        });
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
        $content = implode("\n", [
            'User-agent: *',
            'Disallow: /admin',
            'Disallow: /setup',
            'Disallow: /db-upgrade',
            'Disallow: /cart',
            'Disallow: /checkout',
            'Sitemap: ' . url('/sitemap.xml'),
        ]);

        return response($content, 200, ['Content-Type' => 'text/plain']);
    }
}
