<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Crystal;
use App\Models\Enquiry;
use App\Models\GiftingCategory;
use App\Models\Meaning;
use App\Models\ProductType;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class CatalogDiscoveryController extends Controller
{
    public function categories(): View
    {
        $categories = Category::with(['children' => fn ($q) => $q->active()])
            ->active()
            ->whereNull('parent_id')
            ->orderBy('sort_order')
            ->get()
            ->map(function (Category $cat) {
                $cat->products_count = \App\Models\Product::active()
                    ->where(function ($q) use ($cat) {
                        $q->where('category_id', $cat->id);
                        if (Schema::hasTable('category_product')) {
                            $q->orWhereHas('categories', fn ($cq) => $cq->where('categories.id', $cat->id));
                        }
                    })
                    ->count();

                return $cat;
            });

        return view('pages.categories.index', compact('categories'));
    }

    public function showCategory(string $slug): View
    {
        $category = Category::with(['children' => fn ($q) => $q->active()])
            ->active()
            ->where('slug', $slug)
            ->firstOrFail();

        $categoryIds = array_merge([$category->id], $category->children->pluck('id')->all());

        $products = \App\Models\Product::with(['primaryImage', 'category', 'variants'])
            ->active()
            ->where(function ($q) use ($categoryIds) {
                $q->whereIn('category_id', $categoryIds);
                if (Schema::hasTable('category_product')) {
                    $q->orWhereHas('categories', fn ($cq) => $cq->whereIn('categories.id', $categoryIds));
                }
            })
            ->orderBy('id')
            ->paginate(24);

        return view('pages.categories.show', compact('category', 'products'));
    }

    public function productTypes(): View
    {
        $productTypes = ProductType::withCount(['products' => fn ($q) => $q->active()])
            ->active()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('pages.product-types.index', compact('productTypes'));
    }

    public function showProductType(string $slug): View
    {
        $productType = ProductType::active()->where('slug', $slug)->firstOrFail();

        $products = $productType->products()
            ->with(['primaryImage', 'category', 'variants'])
            ->active()
            ->orderBy('products.id')
            ->paginate(24);

        return view('pages.product-types.show', compact('productType', 'products'));
    }

    public function meanings(): View
    {
        $meanings = Meaning::withCount(['products' => fn ($q) => $q->active()])
            ->active()
            ->orderBy('sort_order')
            ->get();

        return view('pages.meanings.index', compact('meanings'));
    }

    public function showMeaning(string $slug): View
    {
        $meaning = Meaning::active()->where('slug', $slug)->firstOrFail();

        $products = $meaning->products()
            ->with(['primaryImage', 'category', 'variants'])
            ->active()
            ->latest()
            ->paginate(12);

        $otherMeanings = Meaning::active()->where('id', '!=', $meaning->id)->orderBy('sort_order')->take(6)->get();

        return view('pages.meanings.show', compact('meaning', 'products', 'otherMeanings'));
    }

    public function crystals(Request $request): View
    {
        $query = Crystal::withCount(['products' => fn ($q) => $q->active()])
            ->active()
            ->orderBy('sort_order')
            ->orderBy('name');

        if ($element = trim((string) $request->query('element', ''))) {
            $query->where('element', 'like', "%{$element}%");
        }

        if ($search = trim((string) $request->query('q', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('chakra', 'like', "%{$search}%")
                    ->orWhere('element', 'like', "%{$search}%");
            });
        }

        $crystals = $query->get();

        return view('pages.crystals.index', [
            'crystals' => $crystals,
            'activeElement' => trim((string) $request->query('element', '')),
            'searchQuery' => trim((string) $request->query('q', '')),
        ]);
    }

    public function showCrystal(string $slug): View
    {
        $crystal = Crystal::active()->where('slug', $slug)->firstOrFail();

        $products = $crystal->products()
            ->with(['primaryImage', 'category', 'variants'])
            ->active()
            ->latest()
            ->paginate(12);

        $relatedCrystals = Crystal::active()->where('id', '!=', $crystal->id)->orderBy('sort_order')->take(3)->get();

        return view('pages.crystals.show', compact('crystal', 'products', 'relatedCrystals'));
    }

    public function gifting(Request $request): View
    {
        $giftType = in_array($request->query('type'), ['bracelets', 'tumbles'], true)
            ? (string) $request->query('type')
            : 'all';

        $giftingCategories = GiftingCategory::withCount([
            'products' => fn ($q) => $this->applyCrystalGiftingFilter($q->active()),
        ])
            ->active()
            ->orderBy('sort_order')
            ->get();

        $featuredGiftsQuery = \App\Models\Product::with(['primaryImage', 'category', 'variants'])
            ->active()
            ->where(function ($q) use ($giftType) {
                $this->applyCrystalGiftingFilter($q, $giftType);
            });

        $featuredGifts = $featuredGiftsQuery
            ->orderByRaw("CASE WHEN sku LIKE 'DA-CATLG-%' THEN 0 WHEN sku LIKE 'DA-TMB-%' THEN 1 ELSE 2 END")
            ->orderBy('id')
            ->take(40)
            ->get();

        return view('pages.gifting.index', compact('giftingCategories', 'featuredGifts', 'giftType'));
    }

    public function showGifting(string $slug): View
    {
        $giftingCategory = GiftingCategory::active()->where('slug', $slug)->firstOrFail();

        $products = $giftingCategory->products()
            ->with(['primaryImage', 'category', 'variants'])
            ->active()
            ->where(fn ($q) => $this->applyCrystalGiftingFilter($q))
            ->orderByRaw("CASE WHEN products.sku LIKE 'DA-CATLG-%' THEN 0 WHEN products.sku LIKE 'DA-TMB-%' THEN 1 ELSE 2 END")
            ->orderBy('products.id')
            ->paginate(48);

        $allCollections = GiftingCategory::active()->orderBy('sort_order')->get();

        return view('pages.gifting.show', compact('giftingCategory', 'products', 'allCollections'));
    }

    private function applyCrystalGiftingFilter($query, string $type = 'all')
    {
        if ($type === 'bracelets') {
            return $query->where(function ($q) {
                $q->whereHas('category', fn ($c) => $c->whereIn('slug', ['bracelets', 'crystals-bracelets']))
                    ->orWhere('name', 'like', '%Bracelet%');
            });
        }

        if ($type === 'tumbles') {
            return $query->where(function ($q) {
                $q->whereHas('category', fn ($c) => $c->whereIn('slug', ['tumble-stones', 'crystal-stones']))
                    ->orWhere('name', 'like', '%Tumbles%')
                    ->orWhere('name', 'like', '%Crystal Stone%');
            });
        }

        return $query->where(function ($q) {
            $q->whereHas('category', fn ($c) => $c->whereIn('slug', ['bracelets', 'tumble-stones', 'crystals-bracelets', 'crystal-stones']))
                ->orWhere('name', 'like', '%Bracelet%')
                ->orWhere('name', 'like', '%Tumbles%')
                ->orWhere('name', 'like', '%Crystal Stone%');
        });
    }

    public function submitBulkGiftingEnquiry(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'company_name' => ['nullable', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['required', 'string', 'max:25'],
            'quantity' => ['required', 'integer', 'min:5', 'max:50000'],
            'budget' => ['nullable', 'string', 'max:100'],
            'message' => ['required', 'string', 'max:2000'],
        ]);

        Enquiry::create([
            'type' => 'bulk_gifting',
            'name' => $validated['name'],
            'company_name' => $validated['company_name'] ?? null,
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'quantity' => $validated['quantity'],
            'budget' => $validated['budget'] ?? null,
            'subject' => 'Bulk / Corporate Gifting Enquiry',
            'message' => $validated['message'],
            'status' => 'new',
        ]);

        return back()->with('success', 'Thank you! Your bulk gifting enquiry has been received. Our concierge team will reach out shortly.');
    }
}
