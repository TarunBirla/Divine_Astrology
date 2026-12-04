<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Crystal;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CrystalController extends Controller
{
    public function index(): View
    {
        $crystals = Crystal::with([
            'products' => fn ($q) => $q->select('products.id', 'products.name', 'products.slug')->orderBy('products.name'),
        ])->withCount('products')->orderBy('sort_order')->paginate(20);

        return view('admin.crystals.index', compact('crystals'));
    }

    public function create(): View
    {
        return view('admin.crystals.form', ['crystal' => new Crystal()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateData($request);
        $data['slug'] = Str::slug(($data['slug'] ?? null) ?: $data['name']);
        $data['is_active'] = $request->boolean('is_active', true);
        $data['is_featured'] = $request->boolean('is_featured');

        Crystal::create($data);

        return redirect()->route('admin.crystals.index')->with('success', 'Crystal added.');
    }

    public function edit(Crystal $crystal): View
    {
        return view('admin.crystals.form', compact('crystal'));
    }

    public function update(Request $request, Crystal $crystal): RedirectResponse
    {
        $data = $this->validateData($request, $crystal->id);
        $data['slug'] = Str::slug(($data['slug'] ?? null) ?: $data['name']);
        $data['is_active'] = $request->boolean('is_active');
        $data['is_featured'] = $request->boolean('is_featured');

        $crystal->update($data);

        return redirect()->route('admin.crystals.index')->with('success', 'Crystal updated.');
    }

    public function destroy(Crystal $crystal): RedirectResponse
    {
        $crystal->delete();

        return redirect()->route('admin.crystals.index')->with('success', 'Crystal deleted.');
    }

    private function validateData(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'slug' => ['nullable', 'string', 'max:140', 'unique:crystals,slug,' . ($ignoreId ?? 'NULL')],
            'color' => ['nullable', 'string', 'max:100'],
            'chakra' => ['nullable', 'string', 'max:100'],
            'element' => ['nullable', 'string', 'max:100'],
            'planet_association' => ['nullable', 'string', 'max:100'],
            'origin' => ['nullable', 'string', 'max:120'],
            'short_description' => ['nullable', 'string'],
            'traditional_associations' => ['nullable', 'string'],
            'properties' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);
    }
}
