@extends('layouts.admin')

@section('title', ($productType->exists ? 'Edit' : 'Add') . ' Product Type — Admin')
@section('page_title', $productType->exists ? 'Edit Product Type: ' . $productType->name : 'Add Product Type')

@section('content')
    @if ($errors->any())
        <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            <ul class="list-disc pl-5">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
    @endif

    <form
        method="POST"
        action="{{ $productType->exists ? route('admin.product-types.update', $productType) : route('admin.product-types.store') }}"
        enctype="multipart/form-data"
        class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start"
        x-data="productTypeForm({ selected: @js(old('products', $selectedProductIds)) })"
    >
        @csrf
        @if ($productType->exists) @method('PUT') @endif

        <div class="lg:col-span-5 card-luxury p-6 space-y-4">
            <h2 class="font-serif text-xl font-semibold text-celestial">Type Details</h2>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Type Name *</label>
                <input type="text" name="name" value="{{ old('name', $productType->name) }}" required class="input-luxury" placeholder="e.g. Crystals Bracelets">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Slug (Auto if blank)</label>
                <input type="text" name="slug" value="{{ old('slug', $productType->slug) }}" class="input-luxury" placeholder="e.g. crystals-bracelets">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Description</label>
                <textarea name="description" rows="3" class="input-luxury">{{ old('description', $productType->description) }}</textarea>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Sort Order</label>
                    <input type="number" name="sort_order" value="{{ old('sort_order', $productType->sort_order ?? 0) }}" min="0" class="input-luxury">
                </div>
                <div class="flex items-end pb-2">
                    <label class="flex items-center gap-2 text-xs font-semibold text-celestial">
                        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $productType->exists ? $productType->is_active : true))>
                        Active (Show in Header)
                    </label>
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Cover Image</label>
                <input type="file" name="image" accept="image/*" class="input-luxury">
                @if ($productType->image_url)
                    <img src="{{ $productType->image_url }}" alt="{{ $productType->name }}" class="mt-2 h-20 w-20 rounded-xl object-cover border border-ivory-deep">
                @endif
            </div>

            <div class="pt-2 flex flex-wrap gap-3">
                <button type="submit" class="btn-primary flex-1 justify-center">
                    {{ $productType->exists ? 'Update Product Type' : 'Create Product Type' }}
                </button>
                <a href="{{ route('admin.product-types.index') }}" class="btn-secondary">Cancel</a>
            </div>
        </div>

        <div class="lg:col-span-7 card-luxury p-6 space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="font-serif text-xl font-semibold text-celestial">Select Products</h2>
                    <p class="text-xs text-ink-muted">Choose products to show under this Product Type (<strong x-text="selectedIds.length"></strong> selected).</p>
                </div>
                <div class="flex items-center gap-2 text-xs">
                    <button type="button" @click="selectVisible()" class="btn-secondary !py-1.5 !px-3">Select All</button>
                    <button type="button" @click="clearAll()" class="btn-secondary !py-1.5 !px-3">Clear</button>
                </div>
            </div>

            <div>
                <input
                    type="text"
                    x-model="search"
                    placeholder="Filter products by name or SKU..."
                    class="input-luxury !py-2 text-xs"
                >
            </div>

            <div class="max-h-[28rem] overflow-y-auto divide-y divide-ivory-deep/60 border border-ivory-deep rounded-xl">
                @foreach ($products as $p)
                    <label
                        x-show="matches(@js(strtolower($p->name . ' ' . $p->sku)))"
                        class="flex items-center justify-between gap-3 px-4 py-2.5 text-xs hover:bg-ivory-soft/70 cursor-pointer"
                    >
                        <span class="flex items-center gap-3 min-w-0">
                            <input
                                type="checkbox"
                                name="products[]"
                                value="{{ $p->id }}"
                                x-model="selectedIds"
                                data-product-label="{{ strtolower($p->name . ' ' . $p->sku) }}"
                                class="rounded border-ivory-deep text-celestial focus:ring-champagne"
                            >
                            <span class="font-medium text-celestial truncate">{{ $p->name }}</span>
                            <span class="text-ink-subtle font-mono text-[11px] shrink-0">{{ $p->sku }}</span>
                        </span>
                        <span class="font-semibold text-champagne-dark shrink-0">₹{{ number_format((float) $p->price, 0) }}</span>
                    </label>
                @endforeach
            </div>
        </div>
    </form>

    <script>
        function productTypeForm(cfg) {
            return {
                search: '',
                selectedIds: (cfg.selected || []).map(id => String(id)),
                matches(label) {
                    const q = this.search.trim().toLowerCase();
                    return !q || label.includes(q);
                },
                selectVisible() {
                    const boxes = this.$el.querySelectorAll('input[name="products[]"]');
                    const set = new Set(this.selectedIds);
                    boxes.forEach((box) => {
                        if (this.matches(box.dataset.productLabel || '')) {
                            set.add(String(box.value));
                        }
                    });
                    this.selectedIds = Array.from(set);
                },
                clearAll() {
                    this.selectedIds = [];
                },
            };
        }
    </script>
@endsection
