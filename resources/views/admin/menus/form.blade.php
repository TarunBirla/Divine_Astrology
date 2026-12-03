@extends('layouts.admin')

@section('title', ($item->exists ? 'Edit' : 'Add') . ' Menu Item — Admin')
@section('page_title', $item->exists ? 'Edit Header Menu Item' : 'Add Header Menu Item')

@section('content')
    <div class="max-w-2xl card-luxury p-6 sm:p-8">
        <form method="POST" action="{{ $item->exists ? route('admin.menus.update', $item) : route('admin.menus.store') }}" class="space-y-4">
            @csrf
            @if ($item->exists) @method('PUT') @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold uppercase text-ink-muted mb-1">Parent Dropdown (Blank = Top Header)</label>
                    <select name="parent_id" class="input-luxury">
                        <option value="">— Top-Level Header Menu —</option>
                        @foreach ($parents as $p)
                            <option value="{{ $p->id }}" @selected((string) old('parent_id', $item->parent_id) === (string) $p->id)>Inside: {{ $p->title }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-ink-muted mb-1">Title *</label>
                    <input type="text" name="title" value="{{ old('title', $item->title) }}" required class="input-luxury" placeholder="e.g., Amethyst or By Category">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold uppercase text-ink-muted mb-1">Link URL *</label>
                    <input type="text" name="url" value="{{ old('url', $item->url) }}" required class="input-luxury" placeholder="e.g., /category/bracelets or /shop?color=purple or #">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-ink-muted mb-1">Group Key</label>
                    <input type="text" name="group_key" value="{{ old('group_key', $item->group_key) }}" list="menu-group-keys" class="input-luxury" placeholder="category / meaning / crystal / color / decor / jewellery / gifting">
                    <datalist id="menu-group-keys">
                        <option value="category">
                        <option value="meaning">
                        <option value="crystal">
                        <option value="color">
                        <option value="decor">
                        <option value="jewellery">
                        <option value="gifting">
                    </datalist>
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-ink-muted mb-1">Mega-Menu Columns (Top Level)</label>
                    <select name="columns" class="input-luxury">
                        @foreach ([1, 2, 3, 4, 5] as $c)
                            <option value="{{ $c }}" @selected((int) old('columns', $item->columns ?? 1) === $c)>{{ $c }} Column(s)</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-ink-muted mb-1">Color Swatch Hex (Optional)</label>
                    <input type="text" name="swatch_color" value="{{ old('swatch_color', $item->swatch_color) }}" class="input-luxury" placeholder="e.g., #7C3AED">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-ink-muted mb-1">Sort Order</label>
                    <input type="number" name="sort_order" value="{{ old('sort_order', $item->sort_order ?? 1) }}" min="0" class="input-luxury">
                </div>
            </div>

            <label class="flex items-center gap-2 text-xs">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $item->exists ? $item->is_active : true))>
                Active / Visible in Header
            </label>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="btn-primary">{{ $item->exists ? 'Update Menu Item' : 'Create Menu Item' }}</button>
                <a href="{{ route('admin.menus.index') }}" class="btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
@endsection
