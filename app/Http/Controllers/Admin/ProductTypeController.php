<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductType;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProductTypeController extends Controller
{
    public function index(Request $request): View
    {
        $query = ProductType::with([
            'products' => fn ($q) => $q->select('products.id', 'products.name', 'products.slug')->orderBy('products.name'),
        ])->withCount('products');

        if ($search = trim((string) $request->input('q'))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%")
                    ->orWhereHas('products', fn ($pq) => $pq->where('name', 'like', "%{$search}%"));
            });
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->input('status') === 'active');
        }

        $productTypes = $query->orderBy('sort_order')->orderBy('id')->paginate(20)->withQueryString();

        return view('admin.product-types.index', compact('productTypes'));
    }

    public function create(): View
    {
        $products = Product::select('id', 'name', 'sku', 'price')
            ->orderBy('name')
            ->get();

        return view('admin.product-types.form', [
            'productType' => new ProductType(),
            'products' => $products,
            'selectedProductIds' => [],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateData($request);
        $data['slug'] = $this->uniqueSlug(($data['slug'] ?? null) ?: $data['name']);
        $data['is_active'] = $request->boolean('is_active', true);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('product-types', 'public');
        }

        unset($data['products']);
        $productType = ProductType::create($data);
        $productType->products()->sync($request->input('products', []));

        return redirect()->route('admin.product-types.index')->with('success', 'Product type created successfully.');
    }

    public function edit(ProductType $productType): View
    {
        $products = Product::select('id', 'name', 'sku', 'price')
            ->orderBy('name')
            ->get();
        $selectedProductIds = $productType->products()->pluck('products.id')->all();

        return view('admin.product-types.form', compact('productType', 'products', 'selectedProductIds'));
    }

    public function update(Request $request, ProductType $productType): RedirectResponse
    {
        $data = $this->validateData($request, $productType->id);
        $data['slug'] = $this->uniqueSlug(($data['slug'] ?? null) ?: $data['name'], $productType->id);
        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('product-types', 'public');
        }

        unset($data['products']);
        $productType->update($data);
        $productType->products()->sync($request->input('products', []));

        return redirect()->route('admin.product-types.index')->with('success', 'Product type updated successfully.');
    }

    public function destroy(ProductType $productType): RedirectResponse
    {
        $productType->products()->detach();
        $productType->delete();

        return redirect()->route('admin.product-types.index')->with('success', 'Product type deleted.');
    }

    private function validateData(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'slug' => ['nullable', 'string', 'max:140', 'unique:product_types,slug,' . ($ignoreId ?? 'NULL')],
            'description' => ['nullable', 'string', 'max:2000'],
            'image' => ['nullable', 'image', 'max:4096'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'products' => ['nullable', 'array'],
            'products.*' => ['integer', 'exists:products,id'],
        ]);
    }

    private function uniqueSlug(string $source, ?int $ignoreId = null): string
    {
        $base = Str::slug($source) ?: 'product-type';
        $slug = $base;
        $i = 1;

        while (
            ProductType::withTrashed()
                ->where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }
}
