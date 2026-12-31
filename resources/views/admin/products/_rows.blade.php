@forelse ($products as $product)
    @php
        $thumbUrl = $product->primaryImage?->url;
    @endphp
    <tr
        data-product-row="{{ $product->id }}"
        x-show="!removedIds.includes({{ $product->id }})"
        :class="selectedIds.includes({{ $product->id }}) ? 'bg-ivory-soft/60' : ''"
    >
        <td class="pl-5 pr-2 py-3.5 align-middle">
            <input
                type="checkbox"
                value="{{ $product->id }}"
                :checked="selectedIds.includes({{ $product->id }})"
                @change="toggleOne({{ $product->id }}, $event.target.checked)"
                aria-label="Select {{ $product->name }}"
                class="h-4 w-4 rounded border-ivory-deep text-celestial focus:ring-celestial"
            >
        </td>
        <td class="px-4 py-3.5">
            <div class="flex items-center gap-3">
                @if ($thumbUrl)
                    <img
                        src="{{ $thumbUrl }}"
                        alt="{{ $product->name }}"
                        width="44"
                        height="44"
                        loading="lazy"
                        class="h-11 w-11 rounded-xl border border-ivory-deep object-cover shrink-0 bg-ivory-soft"
                    >
                @else
                    <div class="h-11 w-11 rounded-xl border border-ivory-deep bg-ivory-soft flex items-center justify-center text-ink-subtle shrink-0">
                        <i data-lucide="gem" class="w-4 h-4"></i>
                    </div>
                @endif
                <div class="min-w-0">
                    <p class="font-semibold text-celestial truncate">{{ $product->name }}</p>
                    <p class="text-xs text-ink-subtle">SKU: {{ $product->sku }} &bull; {{ $product->variants_count }} variant(s)</p>
                </div>
            </div>
        </td>
        <td class="px-4 py-3.5">
            @if ($product->productTypes->isNotEmpty())
                <div class="flex flex-wrap gap-1">
                    @foreach ($product->productTypes as $pt)
                        <span class="inline-flex items-center rounded-full bg-lavender-band px-2.5 py-0.5 text-[11px] font-medium text-celestial">{{ $pt->name }}</span>
                    @endforeach
                </div>
            @else
                <span class="text-ink-muted">—</span>
            @endif
        </td>
        <td class="px-4 py-3.5 text-ink-muted">
            @php
                $catNames = $product->categories->pluck('name')->filter()->values();
                if ($catNames->isEmpty() && $product->category) {
                    $catNames = collect([$product->category->name]);
                }
            @endphp
            {{ $catNames->isNotEmpty() ? $catNames->implode(', ') : '—' }}
        </td>
        <td class="px-4 py-3.5 font-semibold text-celestial">₹{{ number_format((float) $product->price, 0) }}</td>
        <td class="px-4 py-3.5">{{ $product->stock_quantity }}</td>
        <td class="px-4 py-3.5">
            <x-badge variant="{{ $product->is_active ? 'sage' : 'neutral' }}">{{ $product->is_active ? 'Active' : 'Draft' }}</x-badge>
        </td>
        <td class="px-5 py-3.5 text-right whitespace-nowrap" @submit.prevent="deleteSingle($event, {{ $product->id }})">
            <x-admin-actions
                :viewUrl="route('product.show', $product->slug)"
                viewTarget="_blank"
                viewTitle="View on Storefront"
                :editUrl="route('admin.products.edit', $product)"
                :deleteUrl="route('admin.products.destroy', $product)"
                confirmText="Delete this product?"
            />
        </td>
    </tr>
@empty
    <tr><td colspan="8" class="px-5 py-8 text-center text-ink-muted">No products found.</td></tr>
@endforelse
