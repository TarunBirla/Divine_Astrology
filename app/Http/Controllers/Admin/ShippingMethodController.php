<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ShippingMethod;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ShippingMethodController extends Controller
{
    public function index(Request $request): View
    {
        $query = ShippingMethod::orderBy('sort_order');

        if ($search = trim((string) $request->input('q'))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('estimated_days', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->input('status') === 'active');
        }

        $methods = $query->paginate(20)->withQueryString();

        return view('admin.shipping.index', compact('methods'));
    }

    public function create(): View
    {
        return view('admin.shipping.form', ['method' => new ShippingMethod()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateData($request);
        $data['code'] = Str::slug(($data['code'] ?? null) ?: $data['name'], '_');
        $data['is_active'] = $request->boolean('is_active', true);

        ShippingMethod::create($data);

        return redirect()->route('admin.shipping.index')->with('success', 'Shipping method created.');
    }

    public function edit(ShippingMethod $shipping): View
    {
        return view('admin.shipping.form', ['method' => $shipping]);
    }

    public function update(Request $request, ShippingMethod $shipping): RedirectResponse
    {
        $data = $this->validateData($request, $shipping->id);
        $data['code'] = Str::slug(($data['code'] ?? null) ?: $data['name'], '_');
        $data['is_active'] = $request->boolean('is_active');

        $shipping->update($data);

        return redirect()->route('admin.shipping.index')->with('success', 'Shipping method updated.');
    }

    public function destroy(ShippingMethod $shipping): RedirectResponse
    {
        $shipping->delete();

        return redirect()->route('admin.shipping.index')->with('success', 'Shipping method deleted.');
    }

    private function validateData(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'code' => ['nullable', 'string', 'max:60', 'unique:shipping_methods,code,' . ($ignoreId ?? 'NULL')],
            'description' => ['nullable', 'string'],
            'cost' => ['required', 'numeric', 'min:0'],
            'free_above_amount' => ['nullable', 'numeric', 'min:0'],
            'estimated_days' => ['nullable', 'string', 'max:60'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);
    }
}
