@extends('layouts.admin')

@section('title', ($product->exists ? 'Edit Product' : 'Add Product') . ' — Admin')
@section('page_title', $product->exists ? 'Edit: ' . $product->name : 'Add New Product')

@section('content')
    @if ($errors->any())
        <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            <ul class="list-disc pl-5">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
    @endif

    <form method="POST" action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @if ($product->exists) @method('PUT') @endif

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <div class="lg:col-span-8 card-luxury p-6 space-y-4">
                <h2 class="font-serif text-xl font-semibold text-celestial">Basic Information</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Product Name *</label>
                        <input type="text" name="name" value="{{ old('name', $product->name) }}" required class="input-luxury">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">SKU *</label>
                        <input type="text" name="sku" value="{{ old('sku', $product->sku) }}" required class="input-luxury">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Slug (Auto if blank)</label>
                        <input type="text" name="slug" value="{{ old('slug', $product->slug) }}" class="input-luxury">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Price (₹) *</label>
                        <input type="number" step="0.01" name="price" value="{{ old('price', $product->price) }}" required class="input-luxury">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Original / Compare Price (₹)</label>
                        <input type="number" step="0.01" name="compare_at_price" value="{{ old('compare_at_price', $product->compare_at_price) }}" class="input-luxury">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Stock Quantity *</label>
                        <input type="number" name="stock_quantity" value="{{ old('stock_quantity', $product->stock_quantity ?? 10) }}" required class="input-luxury">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Low Stock Alert At *</label>
                        <input type="number" name="low_stock_threshold" value="{{ old('low_stock_threshold', $product->low_stock_threshold ?? 5) }}" required class="input-luxury">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Color</label>
                        <input type="text" name="color" value="{{ old('color', $product->color) }}" class="input-luxury">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Material</label>
                        <input type="text" name="material" value="{{ old('material', $product->material) }}" class="input-luxury">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Short Description</label>
                        <textarea name="short_description" rows="2" class="input-luxury">{{ old('short_description', $product->short_description) }}</textarea>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Full Description</label>
                        <textarea name="description" rows="4" class="input-luxury">{{ old('description', $product->description) }}</textarea>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Upload Images (Multiple)</label>
                        <input type="file" name="images[]" multiple accept="image/*" class="input-luxury">
                    </div>
                </div>
            </div>

            <div class="lg:col-span-4 space-y-6">
                <div class="card-luxury p-6 space-y-4">
                    <h2 class="font-serif text-xl font-semibold text-celestial">Organization</h2>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Category</label>
                        <select name="category_id" class="input-luxury">
                            <option value="">Select Category</option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->id }}" @selected((string) old('category_id', $product->category_id) === (string) $cat->id)>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Product Types</label>
                        <div class="max-h-36 overflow-y-auto space-y-1.5 text-xs border border-ivory-deep rounded-xl p-3">
                            @php $selectedTypes = $product->exists ? $product->productTypes->pluck('id')->all() : []; @endphp
                            @foreach ($productTypes ?? [] as $pt)
                                <label class="flex items-center gap-2"><input type="checkbox" name="product_types[]" value="{{ $pt->id }}" @checked(in_array($pt->id, old('product_types', $selectedTypes)))>{{ $pt->name }}</label>
                            @endforeach
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Meanings</label>
                        <div class="max-h-36 overflow-y-auto space-y-1.5 text-xs border border-ivory-deep rounded-xl p-3">
                            @php $selectedMeanings = $product->exists ? $product->meanings->pluck('id')->all() : []; @endphp
                            @foreach ($meanings as $m)
                                <label class="flex items-center gap-2"><input type="checkbox" name="meanings[]" value="{{ $m->id }}" @checked(in_array($m->id, old('meanings', $selectedMeanings)))>{{ $m->name }}</label>
                            @endforeach
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Crystals</label>
                        <div class="max-h-36 overflow-y-auto space-y-1.5 text-xs border border-ivory-deep rounded-xl p-3">
                            @php $selectedCrystals = $product->exists ? $product->crystals->pluck('id')->all() : []; @endphp
                            @foreach ($crystals as $c)
                                <label class="flex items-center gap-2"><input type="checkbox" name="crystals[]" value="{{ $c->id }}" @checked(in_array($c->id, old('crystals', $selectedCrystals)))>{{ $c->name }}</label>
                            @endforeach
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Gifting Collections</label>
                        <div class="max-h-36 overflow-y-auto space-y-1.5 text-xs border border-ivory-deep rounded-xl p-3">
                            @php $selectedGifts = $product->exists ? $product->giftingCategories->pluck('id')->all() : []; @endphp
                            @foreach ($giftingCategories as $g)
                                <label class="flex items-center gap-2"><input type="checkbox" name="gifting_categories[]" value="{{ $g->id }}" @checked(in_array($g->id, old('gifting_categories', $selectedGifts)))>{{ $g->name }}</label>
                            @endforeach
                        </div>
                    </div>

                    <div class="space-y-2 pt-2 border-t border-ivory-deep text-xs">
                        <label class="flex items-center gap-2"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->exists ? $product->is_active : true))> Active (Visible on Storefront)</label>
                        <label class="flex items-center gap-2"><input type="checkbox" name="track_inventory" value="1" @checked(old('track_inventory', $product->exists ? $product->track_inventory : true))> Track Inventory</label>
                        <label class="flex items-center gap-2"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $product->is_featured))> Featured</label>
                        <label class="flex items-center gap-2"><input type="checkbox" name="is_bestseller" value="1" @checked(old('is_bestseller', $product->is_bestseller))> Best Seller</label>
                        <label class="flex items-center gap-2"><input type="checkbox" name="is_new_arrival" value="1" @checked(old('is_new_arrival', $product->is_new_arrival))> New Arrival</label>
                        <label class="flex items-center gap-2"><input type="checkbox" name="is_trending" value="1" @checked(old('is_trending', $product->is_trending))> Trending</label>
                    </div>

                    <button type="submit" class="btn-primary w-full justify-center">{{ $product->exists ? 'Save Changes' : 'Create Product' }}</button>
                </div>
            </div>
        </div>
    </form>

    @if ($product->exists)
        {{-- Existing Images --}}
        @if ($product->images->isNotEmpty())
            <div class="mt-8 card-luxury p-6">
                <h2 class="font-serif text-xl font-semibold text-celestial mb-4">Product Gallery</h2>
                <div class="grid grid-cols-2 sm:grid-cols-5 gap-4">
                    @foreach ($product->images as $img)
                        <div class="rounded-xl border {{ $img->is_primary ? 'border-celestial ring-1 ring-champagne' : 'border-ivory-deep' }} p-2 text-center space-y-2">
                            <img src="{{ $img->url }}" class="aspect-square w-full object-cover rounded-lg">
                            <div class="flex items-center justify-center gap-2 text-xs">
                                @if ($img->is_primary)
                                    <span class="font-semibold text-celestial">Primary</span>
                                @else
                                    <form method="POST" action="{{ route('admin.products.images.primary', [$product, $img]) }}">
                                        @csrf
                                        <button type="submit" class="text-champagne-dark hover:underline">Set Primary</button>
                                    </form>
                                @endif
                                <form method="POST" action="{{ route('admin.products.images.destroy', [$product, $img]) }}">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline">Remove</button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- Variants Manager --}}
        <div class="mt-8 card-luxury p-6 space-y-5">
            <h2 class="font-serif text-xl font-semibold text-celestial">Product Variants (Size / Bead Size / Weight)</h2>
            @if ($product->variants->isNotEmpty())
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="text-xs uppercase text-ink-muted border-b border-ivory-deep">
                            <tr><th class="py-2">Variant</th><th class="py-2">SKU</th><th class="py-2">Price</th><th class="py-2">Stock</th><th class="py-2"></th></tr>
                        </thead>
                        <tbody class="divide-y divide-ivory-deep/50">
                            @foreach ($product->variants as $v)
                                <tr>
                                    <td class="py-2 font-medium text-celestial">{{ $v->name }}</td>
                                    <td class="py-2 text-xs text-ink-muted">{{ $v->sku }}</td>
                                    <td class="py-2">₹{{ number_format((float) $v->price, 0) }}</td>
                                    <td class="py-2">{{ $v->stock_quantity }}</td>
                                    <td class="py-2 text-right">
                                        <form method="POST" action="{{ route('admin.products.variants.destroy', [$product, $v]) }}">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="text-xs text-red-600 hover:underline">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif

            <form method="POST" action="{{ route('admin.products.variants.store', $product) }}" class="grid grid-cols-1 sm:grid-cols-5 gap-3 pt-4 border-t border-ivory-deep items-end">
                @csrf
                <div><label class="block text-xs text-ink-muted mb-1">Variant Name *</label><input type="text" name="name" placeholder="10mm Bead" required class="input-luxury !py-2"></div>
                <div><label class="block text-xs text-ink-muted mb-1">SKU *</label><input type="text" name="sku" placeholder="SKU-10MM" required class="input-luxury !py-2"></div>
                <div><label class="block text-xs text-ink-muted mb-1">Price *</label><input type="number" step="0.01" name="price" required class="input-luxury !py-2"></div>
                <div><label class="block text-xs text-ink-muted mb-1">Stock *</label><input type="number" name="stock_quantity" value="10" required class="input-luxury !py-2"></div>
                <button type="submit" class="btn-secondary !py-2 justify-center">+ Add Variant</button>
            </form>
        </div>
    @endif
@endsection
