@props([
    'products' => collect(),
    'title' => 'Products',
    'limit' => 4,
])

@if ($products->isEmpty())
    <span class="text-xs text-ink-subtle italic">No products linked</span>
@else
    <div class="flex flex-wrap items-center gap-1.5 max-w-md">
        @foreach ($products->take($limit) as $prod)
            <a href="{{ route('admin.products.edit', $prod) }}"
               title="Edit {{ $prod->name }}"
               class="inline-flex items-center rounded-md bg-ivory-soft border border-ivory-deep px-2 py-0.5 text-[11px] font-medium text-celestial hover:border-champagne hover:bg-[#F4EFF7] transition">
                {{ \Illuminate\Support\Str::limit($prod->name, 28) }}
            </a>
        @endforeach

        @if ($products->count() > $limit)
            @php
                $allPreview = json_encode([
                    'title' => $title . ' — Linked Products (' . $products->count() . ')',
                    'badge' => $products->count() . ' Products',
                    'fields' => $products->map(fn ($p, $idx) => [
                        'label' => 'Product #' . ($idx + 1),
                        'value' => $p->name,
                    ])->values()->all(),
                ]);
            @endphp
            <button type="button"
                    onclick="window.openAdminQuickView({{ $allPreview }})"
                    class="inline-flex items-center rounded-md bg-celestial/10 border border-celestial/20 px-2 py-0.5 text-[11px] font-semibold text-celestial hover:bg-celestial hover:text-white transition cursor-pointer">
                +{{ $products->count() - $limit }} more
            </button>
        @endif
    </div>
@endif
