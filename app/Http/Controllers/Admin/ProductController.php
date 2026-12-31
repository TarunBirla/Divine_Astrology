<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\GiftingCategory;
use App\Models\InventoryTransaction;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductType;
use App\Models\ProductVariant;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): JsonResponse|View
    {
        $query = Product::with(['category', 'categories', 'primaryImage', 'productTypes'])->withCount('variants');

        if ($search = trim((string) $request->input('q'))) {
            $query->where(fn ($q) => $q->where('name', 'like', "%{$search}%")->orWhere('sku', 'like', "%{$search}%"));
        }

        if ($categoryId = $request->input('category_id')) {
            $query->where(function ($q) use ($categoryId) {
                $q->where('category_id', $categoryId);
                if (Schema::hasTable('category_product')) {
                    $q->orWhereHas('categories', fn ($cq) => $cq->where('categories.id', $categoryId));
                }
            });
        }

        if ($productTypeId = $request->input('product_type_id')) {
            $query->whereHas('productTypes', fn ($q) => $q->where('product_types.id', $productTypeId));
        }

        $products = $query->latest()->paginate(15)->withQueryString();

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'ok' => true,
                'tbody_html' => view('admin.products._rows', compact('products'))->render(),
                'pagination_html' => view('components.pagination', ['paginator' => $products])->render(),
                'ids' => $products->pluck('id')->values()->all(),
                'total' => $products->total(),
                'first_item' => $products->firstItem() ?? 0,
                'last_item' => $products->lastItem() ?? 0,
            ]);
        }

        $categories = Category::orderBy('name')->get();
        $productTypes = ProductType::orderBy('sort_order')->orderBy('name')->get();

        return view('admin.products.index', compact('products', 'categories', 'productTypes'));
    }

    public function create(): View
    {
        return view('admin.products.form', [
            'product' => new Product(),
            'categories' => Category::orderBy('name')->get(),
            'productTypes' => ProductType::orderBy('sort_order')->orderBy('name')->get(),
            'giftingCategories' => GiftingCategory::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateProduct($request);
        $validated['slug'] = $this->uniqueSlug(($validated['slug'] ?? null) ?: $validated['name']);
        $validated['has_variants'] = $request->boolean('has_variants');
        $validated['track_inventory'] = $request->boolean('track_inventory', true);
        $validated['is_active'] = $request->boolean('is_active', true);
        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['is_bestseller'] = $request->boolean('is_bestseller');
        $validated['is_new_arrival'] = $request->boolean('is_new_arrival');
        $validated['is_trending'] = $request->boolean('is_trending');

        $categoryIds = $this->resolveCategoryIds($request, $validated['category_id'] ?? null);
        $validated['category_id'] = $categoryIds[0] ?? null;

        $product = Product::create($validated);

        if (Schema::hasTable('category_product')) {
            $product->categories()->sync($categoryIds);
        }
        $product->productTypes()->sync($request->input('product_types', []));
        $product->giftingCategories()->sync($request->input('gifting_categories', []));

        $this->handleImageUploads($request, $product);

        $this->recordInventoryTransaction([
            'product_id' => $product->id,
            'quantity_change' => (int) $product->stock_quantity,
            'stock_after' => (int) $product->stock_quantity,
            'reason' => 'initial',
            'note' => 'Initial stock on product creation',
            'acted_by' => Auth::id(),
        ]);

        return redirect()->route('admin.products.edit', $product)->with('success', 'Product created successfully. You can now add variants or more images.');
    }

    public function edit(Product $product): View
    {
        $product->load(['images', 'variants', 'categories', 'productTypes', 'giftingCategories']);

        return view('admin.products.form', [
            'product' => $product,
            'categories' => Category::orderBy('name')->get(),
            'productTypes' => ProductType::orderBy('sort_order')->orderBy('name')->get(),
            'giftingCategories' => GiftingCategory::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $this->validateProduct($request, $product->id);
        $validated['slug'] = $this->uniqueSlug(($validated['slug'] ?? null) ?: $validated['name'], $product->id);
        $validated['has_variants'] = $request->boolean('has_variants');
        $validated['track_inventory'] = $request->boolean('track_inventory');
        $validated['is_active'] = $request->boolean('is_active');
        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['is_bestseller'] = $request->boolean('is_bestseller');
        $validated['is_new_arrival'] = $request->boolean('is_new_arrival');
        $validated['is_trending'] = $request->boolean('is_trending');

        $categoryIds = $this->resolveCategoryIds($request, $validated['category_id'] ?? null);
        $validated['category_id'] = $categoryIds[0] ?? null;

        $oldStock = (int) $product->stock_quantity;
        $product->update($validated);
        $newStock = (int) $product->stock_quantity;

        if ($oldStock !== $newStock) {
            $this->recordInventoryTransaction([
                'product_id' => $product->id,
                'quantity_change' => $newStock - $oldStock,
                'stock_after' => $newStock,
                'reason' => 'admin_adjustment',
                'note' => 'Updated via product editor',
                'acted_by' => Auth::id(),
            ]);
        }

        if (Schema::hasTable('category_product')) {
            $product->categories()->sync($categoryIds);
        }
        $product->productTypes()->sync($request->input('product_types', []));
        $product->giftingCategories()->sync($request->input('gifting_categories', []));

        $this->handleImageUploads($request, $product);

        return back()->with('success', 'Product updated successfully.');
    }

    public function destroy(Request $request, Product $product): JsonResponse|RedirectResponse
    {
        $id = $product->id;
        $product->delete();

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'deleted_id' => $id,
                'message' => 'Product deleted.',
            ]);
        }

        return redirect()->route('admin.products.index')->with('success', 'Product deleted.');
    }

    public function bulkDestroy(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer', 'exists:products,id'],
        ]);

        $ids = array_values(array_unique(array_map('intval', $validated['ids'])));
        $deletedCount = Product::whereIn('id', $ids)->delete();

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'deleted_ids' => $ids,
                'count' => $deletedCount,
                'message' => "{$deletedCount} product(s) deleted.",
            ]);
        }

        return back()->with('success', "{$deletedCount} product(s) deleted.");
    }

    public function setPrimaryImage(Product $product, ProductImage $image): RedirectResponse
    {
        abort_if($image->product_id !== $product->id, 404);

        $product->images()->update(['is_primary' => false]);
        $image->update(['is_primary' => true]);

        return back()->with('success', 'Primary product image updated.');
    }

    public function destroyImage(Product $product, ProductImage $image): RedirectResponse
    {
        abort_if($image->product_id !== $product->id, 404);
        Storage::disk('public')->delete($image->image_path);
        $wasPrimary = $image->is_primary;
        $image->delete();

        if ($wasPrimary) {
            $next = $product->images()->first();
            if ($next) {
                $next->update(['is_primary' => true]);
            }
        }

        return back()->with('success', 'Image removed.');
    }

    public function storeVariant(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'sku' => ['required', 'string', 'max:80', 'unique:product_variants,sku'],
            'price' => ['required', 'numeric', 'min:0'],
            'compare_at_price' => ['nullable', 'numeric', 'min:0'],
            'stock_quantity' => ['required', 'integer', 'min:0'],
        ]);

        ProductVariant::create($validated + [
            'product_id' => $product->id,
            'is_active' => true,
        ]);

        if (! $product->has_variants) {
            $product->update(['has_variants' => true]);
        }

        return back()->with('success', 'Variant added.');
    }

    public function destroyVariant(Product $product, ProductVariant $variant): RedirectResponse
    {
        abort_if($variant->product_id !== $product->id, 404);
        $variant->delete();

        return back()->with('success', 'Variant removed.');
    }

    private function validateProduct(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'category_id' => ['nullable', 'exists:categories,id'],
            'categories' => ['nullable', 'array'],
            'categories.*' => ['integer', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:180'],
            'slug' => ['nullable', 'string', 'max:200'],
            'sku' => ['required', 'string', 'max:80', 'unique:products,sku,' . ($ignoreId ?? 'NULL')],
            'short_description' => ['nullable', 'string', 'max:500'],
            'description' => ['nullable', 'string'],
            'color' => ['nullable', 'string', 'max:60'],
            'material' => ['nullable', 'string', 'max:100'],
            'weight' => ['nullable', 'string', 'max:60'],
            'price' => ['required', 'numeric', 'min:0'],
            'compare_at_price' => ['nullable', 'numeric', 'min:0'],
            'stock_quantity' => ['required', 'integer', 'min:0'],
            'low_stock_threshold' => ['required', 'integer', 'min:0'],
            'seo_title' => ['nullable', 'string', 'max:255'],
            'seo_description' => ['nullable', 'string'],
            'images.*' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);
    }

    private function handleImageUploads(Request $request, Product $product): void
    {
        if (! $request->hasFile('images')) {
            return;
        }

        $hasPrimary = $product->images()->where('is_primary', true)->exists();
        foreach ($request->file('images') as $index => $file) {
            $path = $file->store('products', 'public');
            ProductImage::create([
                'product_id' => $product->id,
                'image_path' => $path,
                'alt_text' => $product->name,
                'is_primary' => ! $hasPrimary && $index === 0,
                'sort_order' => $product->images()->count() + $index,
            ]);
            $hasPrimary = true;
        }
    }

    private function uniqueSlug(string $source, ?int $ignoreId = null): string
    {
        $base = Str::slug($source) ?: 'product';
        $slug = $base;
        $counter = 1;
        while (Product::withTrashed()->where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }

    private function resolveCategoryIds(Request $request, mixed $fallbackCategoryId = null): array
    {
        if ($request->has('categories')) {
            return array_values(array_unique(array_filter(array_map('intval', (array) $request->input('categories', [])))));
        }

        return $fallbackCategoryId ? [(int) $fallbackCategoryId] : [];
    }

    private function recordInventoryTransaction(array $attributes): void
    {
        try {
            InventoryTransaction::create($attributes);
        } catch (\Illuminate\Database\QueryException $e) {
            if (($attributes['acted_by'] ?? null) !== null && str_contains($e->getMessage(), 'acted_by')) {
                $attributes['acted_by'] = null;
                InventoryTransaction::create($attributes);

                return;
            }

            throw $e;
        }
    }
}
