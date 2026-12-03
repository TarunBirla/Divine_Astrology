<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NavigationItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class NavigationMenuController extends Controller
{
    public function index(Request $request): View
    {
        $parents = NavigationItem::roots()->orderBy('sort_order')->orderBy('id')->get();

        $query = NavigationItem::with('parent')
            ->orderByRaw('CASE WHEN parent_id IS NULL THEN 0 ELSE 1 END')
            ->orderBy('parent_id')
            ->orderBy('sort_order')
            ->orderBy('id');

        if ($parentId = $request->input('parent_id')) {
            if ($parentId === 'roots') {
                $query->whereNull('parent_id');
            } else {
                $query->where('parent_id', (int) $parentId);
            }
        }

        if ($search = trim((string) $request->input('q'))) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('url', 'like', "%{$search}%");
            });
        }

        $items = $query->paginate(30)->withQueryString();

        return view('admin.menus.index', compact('items', 'parents'));
    }

    public function create(Request $request): View
    {
        $item = new NavigationItem([
            'parent_id' => $request->integer('parent_id') ?: null,
            'columns' => 1,
            'is_active' => true,
        ]);
        $parents = NavigationItem::roots()->orderBy('sort_order')->orderBy('id')->get();

        return view('admin.menus.form', compact('item', 'parents'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateData($request);
        $data['slug'] = Str::slug(($data['slug'] ?? '') !== '' ? $data['slug'] : $data['title']);
        $data['columns'] = (int) ($data['columns'] ?? 1);
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        $data['is_active'] = $request->boolean('is_active', true);

        if (empty($data['group_key']) && ! empty($data['parent_id'])) {
            $parent = NavigationItem::find($data['parent_id']);
            $data['group_key'] = $parent?->group_key ?? 'general';
        }
        $data['group_key'] = $data['group_key'] ?: 'general';

        NavigationItem::create($data);

        return redirect()->route('admin.menus.index')->with('success', 'Header menu item created.');
    }

    public function edit(NavigationItem $menu): View
    {
        $parents = NavigationItem::roots()->where('id', '!=', $menu->id)->orderBy('sort_order')->orderBy('id')->get();

        return view('admin.menus.form', ['item' => $menu, 'parents' => $parents]);
    }

    public function update(Request $request, NavigationItem $menu): RedirectResponse
    {
        $data = $this->validateData($request);
        $data['slug'] = Str::slug(($data['slug'] ?? '') !== '' ? $data['slug'] : $data['title']);
        $data['columns'] = (int) ($data['columns'] ?? 1);
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        $data['is_active'] = $request->boolean('is_active');
        $data['group_key'] = $data['group_key'] ?: 'general';

        $menu->update($data);

        return redirect()->route('admin.menus.index')->with('success', 'Header menu item updated.');
    }

    public function destroy(NavigationItem $menu): RedirectResponse
    {
        $menu->delete();

        return redirect()->route('admin.menus.index')->with('success', 'Header menu item deleted.');
    }

    private function validateData(Request $request): array
    {
        return $request->validate([
            'parent_id' => ['nullable', 'integer', 'exists:navigation_items,id'],
            'title' => ['required', 'string', 'max:120'],
            'slug' => ['nullable', 'string', 'max:140'],
            'url' => ['required', 'string', 'max:255'],
            'group_key' => ['nullable', 'string', 'max:40'],
            'columns' => ['nullable', 'integer', 'in:1,2,3,4,5'],
            'swatch_color' => ['nullable', 'string', 'max:30'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);
    }
}
