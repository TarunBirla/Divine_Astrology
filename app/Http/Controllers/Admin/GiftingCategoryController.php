<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GiftingCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class GiftingCategoryController extends Controller
{
    public function index(Request $request): View
    {
        $query = GiftingCategory::with([
            'products' => fn ($q) => $q->select('products.id', 'products.name', 'products.slug')->orderBy('products.name'),
        ])->withCount('products');

        if ($search = trim((string) $request->input('q'))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('occasion', 'like', "%{$search}%")
                    ->orWhereHas('products', fn ($pq) => $pq->where('name', 'like', "%{$search}%"));
            });
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->input('status') === 'active');
        }

        $collections = $query->orderBy('sort_order')->paginate(20)->withQueryString();

        return view('admin.gifting.index', compact('collections'));
    }

    public function create(): View
    {
        return view('admin.gifting.form', ['collection' => new GiftingCategory()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateData($request);
        $data['slug'] = Str::slug(($data['slug'] ?? null) ?: $data['name']);
        $data['is_active'] = $request->boolean('is_active', true);

        GiftingCategory::create($data);

        return redirect()->route('admin.gifting.index')->with('success', 'Gifting collection created.');
    }

    public function edit(GiftingCategory $gifting): View
    {
        return view('admin.gifting.form', ['collection' => $gifting]);
    }

    public function update(Request $request, GiftingCategory $gifting): RedirectResponse
    {
        $data = $this->validateData($request, $gifting->id);
        $data['slug'] = Str::slug(($data['slug'] ?? null) ?: $data['name']);
        $data['is_active'] = $request->boolean('is_active');

        $gifting->update($data);

        return redirect()->route('admin.gifting.index')->with('success', 'Gifting collection updated.');
    }

    public function destroy(GiftingCategory $gifting): RedirectResponse
    {
        $gifting->delete();

        return redirect()->route('admin.gifting.index')->with('success', 'Gifting collection deleted.');
    }

    private function validateData(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'slug' => ['nullable', 'string', 'max:140', 'unique:gifting_categories,slug,' . ($ignoreId ?? 'NULL')],
            'occasion' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);
    }
}
