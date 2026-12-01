<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function show(Request $request, string $slug): View
    {
        $product = Product::with([
            'category',
            'images',
            'variants' => fn ($q) => $q->where('is_active', true),
            'meanings' => fn ($q) => $q->active(),
            'crystals' => fn ($q) => $q->active(),
            'approvedReviews',
        ])
            ->active()
            ->where('slug', $slug)
            ->firstOrFail();

        // Track recently viewed product IDs in session
        $recentIds = collect($request->session()->get('recently_viewed_ids', []))
            ->reject(fn ($id) => (int) $id === $product->id)
            ->prepend($product->id)
            ->take(8)
            ->values()
            ->all();

        $request->session()->put('recently_viewed_ids', $recentIds);

        $relatedProducts = Product::with(['primaryImage', 'category', 'variants'])
            ->active()
            ->where('id', '!=', $product->id)
            ->when($product->category_id, fn ($q) => $q->where('category_id', $product->category_id))
            ->take(4)
            ->get();

        if ($relatedProducts->isEmpty()) {
            $relatedProducts = Product::with(['primaryImage', 'category', 'variants'])
                ->active()
                ->where('id', '!=', $product->id)
                ->take(4)
                ->get();
        }

        $otherRecentIds = array_values(array_diff($recentIds, [$product->id]));
        $recentlyViewed = empty($otherRecentIds)
            ? collect()
            : Product::with(['primaryImage', 'category', 'variants'])
                ->active()
                ->whereIn('id', $otherRecentIds)
                ->take(4)
                ->get();

        return view('pages.product.show', compact('product', 'relatedProducts', 'recentlyViewed'));
    }

    public function quickView(string $slug): JsonResponse
    {
        $product = Product::with([
            'primaryImage',
            'category',
            'variants' => fn ($q) => $q->where('is_active', true),
            'meanings',
        ])
            ->active()
            ->where('slug', $slug)
            ->firstOrFail();

        return response()->json([
            'id' => $product->id,
            'name' => $product->name,
            'slug' => $product->slug,
            'sku' => $product->sku,
            'category' => $product->category?->name,
            'short_description' => $product->short_description,
            'price' => (float) $product->price,
            'compare_at_price' => $product->compare_at_price ? (float) $product->compare_at_price : null,
            'stock_quantity' => $product->stock_quantity,
            'image' => $product->primaryImage?->image_path ? asset('storage/' . $product->primaryImage->image_path) : null,
            'url' => route('product.show', $product->slug),
            'meanings' => $product->meanings->pluck('name')->values(),
            'variants' => $product->variants->map(fn ($v) => [
                'id' => $v->id,
                'name' => $v->name,
                'sku' => $v->sku,
                'price' => (float) $v->price,
                'compare_at_price' => $v->compare_at_price ? (float) $v->compare_at_price : null,
                'stock_quantity' => $v->stock_quantity,
            ])->values(),
        ]);
    }
}
