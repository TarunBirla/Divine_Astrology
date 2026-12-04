<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Meaning;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class MeaningController extends Controller
{
    public function index(): View
    {
        $meanings = Meaning::with([
            'products' => fn ($q) => $q->select('products.id', 'products.name', 'products.slug')->orderBy('products.name'),
        ])->withCount('products')->orderBy('sort_order')->paginate(20);

        return view('admin.meanings.index', compact('meanings'));
    }

    public function create(): View
    {
        return view('admin.meanings.form', ['meaning' => new Meaning()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateData($request);
        $data['slug'] = Str::slug(($data['slug'] ?? null) ?: $data['name']);
        $data['is_active'] = $request->boolean('is_active', true);
        $data['is_featured'] = $request->boolean('is_featured');

        Meaning::create($data);

        return redirect()->route('admin.meanings.index')->with('success', 'Meaning created.');
    }

    public function edit(Meaning $meaning): View
    {
        return view('admin.meanings.form', compact('meaning'));
    }

    public function update(Request $request, Meaning $meaning): RedirectResponse
    {
        $data = $this->validateData($request, $meaning->id);
        $data['slug'] = Str::slug(($data['slug'] ?? null) ?: $data['name']);
        $data['is_active'] = $request->boolean('is_active');
        $data['is_featured'] = $request->boolean('is_featured');

        $meaning->update($data);

        return redirect()->route('admin.meanings.index')->with('success', 'Meaning updated.');
    }

    public function destroy(Meaning $meaning): RedirectResponse
    {
        $meaning->delete();

        return redirect()->route('admin.meanings.index')->with('success', 'Meaning deleted.');
    }

    private function validateData(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'slug' => ['nullable', 'string', 'max:140', 'unique:meanings,slug,' . ($ignoreId ?? 'NULL')],
            'tagline' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);
    }
}
