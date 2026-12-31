<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Crystal;
use App\Models\GiftingCategory;
use App\Models\Meaning;
use App\Models\Product;
use App\Models\ProductType;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class ShopController extends Controller
{
    public function index(Request $request): View
    {
        $query = Product::with(['primaryImage', 'category', 'variants'])->active();

        if ($search = trim((string) $request->input('q'))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('short_description', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%")
                    ->orWhere('material', 'like', "%{$search}%");
            });
        }

        if ($categorySlug = $request->input('category')) {
            $category = Category::where('slug', $categorySlug)->first();
            if ($category) {
                $childIds = $category->children()->pluck('id')->all();
                $allIds = array_merge([$category->id], $childIds);
                $query->where(function ($q) use ($allIds) {
                    $q->whereIn('category_id', $allIds);
                    if (Schema::hasTable('category_product')) {
                        $q->orWhereHas('categories', fn ($cq) => $cq->whereIn('categories.id', $allIds));
                    }
                });
            }
        }

        if ($meaningSlug = $request->input('meaning')) {
            $query->whereHas('meanings', fn ($q) => $q->where('slug', $meaningSlug));
        }

        if ($typeSlug = $request->input('product_type')) {
            $query->whereHas('productTypes', fn ($q) => $q->where('slug', $typeSlug));
        }

        if ($crystalSlug = $request->input('crystal')) {
            $query->whereHas('crystals', fn ($q) => $q->where('slug', $crystalSlug));
        }

        if ($giftingSlug = $request->input('gifting')) {
            $query->whereHas('giftingCategories', fn ($q) => $q->where('slug', $giftingSlug));
        }

        if ($color = trim((string) $request->input('color'))) {
            $normalizedColor = str_replace('-', ' ', strtolower($color));
            $colorAliases = match ($normalizedColor) {
                'purple' => ['purple', 'violet', 'amethyst', 'lavender'],
                'off white' => ['off white', 'white', 'ivory', 'cream'],
                'pink' => ['pink', 'rose', 'blush'],
                'yellow' => ['yellow', 'gold', 'golden', 'citrine'],
                'brown' => ['brown', 'umber', 'wood', 'natural brown'],
                default => [$normalizedColor],
            };

            $query->where(function ($q) use ($colorAliases) {
                foreach ($colorAliases as $term) {
                    $q->orWhere('color', 'like', "%{$term}%")
                        ->orWhere('name', 'like', "%{$term}%");
                }
            });
        }

        if ($request->filled('min_price')) {
            $query->where('price', '>=', (float) $request->input('min_price'));
        }

        if ($request->filled('max_price')) {
            $query->where('price', '<=', (float) $request->input('max_price'));
        }

        if ($request->boolean('in_stock')) {
            $query->where('stock_quantity', '>', 0);
        }

        $sort = $request->input('sort', 'latest');
        match ($sort) {
            'popular' => $query->orderByDesc('sales_count')->orderByDesc('rating_average'),
            'price_asc' => $query->orderBy('price'),
            'price_desc' => $query->orderByDesc('price'),
            'name_asc' => $query->orderBy('name'),
            default => $query->latest(),
        };

        $products = $query->paginate(12)->withQueryString();

        $categories = Category::active()->whereNull('parent_id')->orderBy('sort_order')->get();
        $productTypes = ProductType::active()->orderBy('sort_order')->orderBy('id')->get();
        $meanings = Meaning::active()->orderBy('sort_order')->get();
        $crystals = Crystal::active()->orderBy('sort_order')->get();
        $giftingCategories = GiftingCategory::active()->orderBy('sort_order')->get();
        $colors = Product::active()->whereNotNull('color')->distinct()->pluck('color');

        return view('pages.shop', compact(
            'products',
            'categories',
            'productTypes',
            'meanings',
            'crystals',
            'giftingCategories',
            'colors',
            'sort'
        ));
    }

    public function suggestions(Request $request): JsonResponse
    {
        $term = trim((string) $request->input('q'));

        if (mb_strlen($term) < 2) {
            return response()->json(['items' => []]);
        }

        $items = Product::with('primaryImage')
            ->active()
            ->where(function ($q) use ($term) {
                $q->where('name', 'like', "%{$term}%")
                    ->orWhere('short_description', 'like', "%{$term}%");
            })
            ->take(6)
            ->get()
            ->map(fn (Product $p) => [
                'name' => $p->name,
                'price' => number_format((float) $p->price, 0),
                'url' => route('product.show', $p->slug),
                'image' => $p->primaryImage?->url,
            ]);

        return response()->json(['items' => $items]);
    }
}
