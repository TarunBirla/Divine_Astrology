<form method="GET" action="{{ route('shop') }}" class="space-y-6">
    @if (request('sort'))
        <input type="hidden" name="sort" value="{{ request('sort') }}">
    @endif

    <div>
        <label class="block text-xs font-semibold uppercase tracking-wider text-champagne-dark mb-2">Search</label>
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Keyword or SKU..." class="input-luxury !py-2">
    </div>

    <div>
        <label class="block text-xs font-semibold uppercase tracking-wider text-champagne-dark mb-2">Product Type</label>
        <select name="product_type" class="input-luxury !py-2">
            <option value="">All Product Types</option>
            @foreach ($productTypes ?? [] as $pt)
                <option value="{{ $pt->slug }}" @selected(request('product_type') === $pt->slug)>{{ $pt->name }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="block text-xs font-semibold uppercase tracking-wider text-champagne-dark mb-2">Category</label>
        <select name="category" class="input-luxury !py-2">
            <option value="">All Categories</option>
            @foreach ($categories as $cat)
                <option value="{{ $cat->slug }}" @selected(request('category') === $cat->slug)>{{ $cat->name }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="block text-xs font-semibold uppercase tracking-wider text-champagne-dark mb-2">Intention / Meaning</label>
        <select name="meaning" class="input-luxury !py-2">
            <option value="">All Meanings</option>
            @foreach ($meanings as $m)
                <option value="{{ $m->slug }}" @selected(request('meaning') === $m->slug)>{{ $m->name }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="block text-xs font-semibold uppercase tracking-wider text-champagne-dark mb-2">Crystal Type</label>
        <select name="crystal" class="input-luxury !py-2">
            <option value="">All Crystals</option>
            @foreach ($crystals as $c)
                <option value="{{ $c->slug }}" @selected(request('crystal') === $c->slug)>{{ $c->name }}</option>
            @endforeach
        </select>
    </div>

    @if ($colors->isNotEmpty())
        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-champagne-dark mb-2">Color</label>
            <select name="color" class="input-luxury !py-2">
                <option value="">Any Color</option>
                @foreach ($colors as $colorOption)
                    <option value="{{ $colorOption }}" @selected(request('color') === $colorOption)>{{ $colorOption }}</option>
                @endforeach
            </select>
        </div>
    @endif

    <div>
        <label class="block text-xs font-semibold uppercase tracking-wider text-champagne-dark mb-2">Price Range (₹)</label>
        <div class="grid grid-cols-2 gap-2">
            <input type="number" name="min_price" value="{{ request('min_price') }}" min="0" placeholder="Min" class="input-luxury !py-2">
            <input type="number" name="max_price" value="{{ request('max_price') }}" min="0" placeholder="Max" class="input-luxury !py-2">
        </div>
    </div>

    <label class="flex items-center gap-2 text-xs font-medium text-ink">
        <input type="checkbox" name="in_stock" value="1" @checked(request()->boolean('in_stock')) class="rounded border-ivory-deep text-celestial focus:ring-champagne">
        In Stock Only
    </label>

    <div class="flex flex-col gap-2 pt-2">
        <button type="submit" class="btn-primary w-full justify-center !py-2.5">Apply Filters</button>
        <a href="{{ route('shop') }}" class="btn-secondary w-full justify-center !py-2 text-xs">Clear Filters</a>
    </div>
</form>
