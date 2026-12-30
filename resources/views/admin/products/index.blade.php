@extends('layouts.admin')

@section('title', 'Products — Admin')
@section('page_title', 'Products')

@section('content')
    <div x-data="adminProductsManager()" class="space-y-4">
        <div
            x-show="toastMessage"
            x-cloak
            x-transition
            class="rounded-2xl border px-4 py-3 text-sm flex items-center justify-between gap-3"
            :class="toastError ? 'border-red-200 bg-red-50 text-red-700' : 'border-emerald-200 bg-emerald-50 text-emerald-800'"
        >
            <span x-text="toastMessage"></span>
            <button type="button" @click="toastMessage = ''" class="text-xs font-semibold opacity-70 hover:opacity-100">&times;</button>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-4 mb-2">
            <form method="GET" class="flex flex-wrap items-center gap-2">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Search name or SKU..." class="input-luxury !w-60 !py-2">
                <select name="category_id" class="input-luxury !w-48 !py-2">
                    <option value="">All Categories</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" @selected((string) request('category_id') === (string) $cat->id)>{{ $cat->name }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn-secondary !py-2 !px-4">Filter</button>
            </form>

            <div class="flex flex-wrap items-center gap-2">
                <button
                    type="button"
                    x-show="selectedIds.length > 0"
                    x-cloak
                    :disabled="deleting"
                    @click="deleteSelected()"
                    class="inline-flex items-center gap-2 rounded-full border border-red-200 bg-red-50 px-4 py-2 text-xs font-semibold text-red-700 hover:bg-red-100 transition disabled:opacity-50"
                >
                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                    <span x-text="deleting ? 'Deleting...' : `Delete Selected (${selectedIds.length})`"></span>
                </button>
                <a href="{{ route('admin.products.create') }}" class="btn-primary !py-2.5">+ Add Product</a>
            </div>
        </div>

        <div class="card-luxury overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-ivory-soft text-xs uppercase text-ink-muted border-b border-ivory-deep">
                        <tr>
                            <th class="pl-5 pr-2 py-3.5 w-10">
                                <input
                                    type="checkbox"
                                    :checked="allVisibleSelected"
                                    @change="toggleAll($event.target.checked)"
                                    aria-label="Select all products"
                                    class="h-4 w-4 rounded border-ivory-deep text-celestial focus:ring-celestial"
                                >
                            </th>
                            <th class="px-4 py-3.5">Product</th>
                            <th class="px-5 py-3.5">Category</th>
                            <th class="px-5 py-3.5">Price</th>
                            <th class="px-5 py-3.5">Stock</th>
                            <th class="px-5 py-3.5">Status</th>
                            <th class="px-5 py-3.5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-ivory-deep/60" id="admin-products-tbody">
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
                                <td class="px-5 py-3.5 text-ink-muted">{{ $product->category?->name ?? '—' }}</td>
                                <td class="px-5 py-3.5 font-semibold text-celestial">₹{{ number_format((float) $product->price, 0) }}</td>
                                <td class="px-5 py-3.5">{{ $product->stock_quantity }}</td>
                                <td class="px-5 py-3.5">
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
                            <tr><td colspan="7" class="px-5 py-8 text-center text-ink-muted">No products found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <x-pagination :paginator="$products" />
    </div>

    @push('scripts')
        <script>
            function adminProductsManager() {
                return {
                    allIds: @json($products->pluck('id')->values()->all()),
                    selectedIds: [],
                    removedIds: [],
                    deleting: false,
                    toastMessage: '',
                    toastError: false,
                    get visibleIds() {
                        return this.allIds.filter((id) => !this.removedIds.includes(id));
                    },
                    get allVisibleSelected() {
                        return this.visibleIds.length > 0 && this.visibleIds.every((id) => this.selectedIds.includes(id));
                    },
                    toggleAll(checked) {
                        this.selectedIds = checked ? [...this.visibleIds] : [];
                    },
                    toggleOne(id, checked) {
                        if (checked) {
                            if (!this.selectedIds.includes(id)) this.selectedIds.push(id);
                        } else {
                            this.selectedIds = this.selectedIds.filter((x) => x !== id);
                        }
                    },
                    showToast(msg, isError = false) {
                        this.toastMessage = msg;
                        this.toastError = isError;
                    },
                    async deleteSelected() {
                        if (this.selectedIds.length === 0 || this.deleting) return;
                        if (!window.confirm(`Delete ${this.selectedIds.length} selected product(s)?`)) return;

                        this.deleting = true;
                        const idsToDelete = [...this.selectedIds];
                        try {
                            const res = await fetch(@json(route('admin.products.bulk-destroy')), {
                                method: 'DELETE',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'Accept': 'application/json',
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                                },
                                body: JSON.stringify({ ids: idsToDelete }),
                            });
                            const data = await res.json();
                            if (!res.ok || !data.ok) {
                                this.showToast(data.message || 'Unable to delete selected products.', true);
                                return;
                            }
                            this.removedIds = [...new Set([...this.removedIds, ...idsToDelete])];
                            this.selectedIds = [];
                            this.showToast(data.message || `${idsToDelete.length} product(s) deleted.`);
                        } catch (e) {
                            this.showToast('Network error while deleting products.', true);
                        } finally {
                            this.deleting = false;
                        }
                    },
                    async deleteSingle(event, id) {
                        const form = event.target.closest('form');
                        if (!form) return;

                        try {
                            const res = await fetch(form.action, {
                                method: 'DELETE',
                                headers: {
                                    'Accept': 'application/json',
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                                },
                            });
                            const data = await res.json();
                            if (!res.ok || !data.ok) {
                                this.showToast(data.message || 'Unable to delete product.', true);
                                return;
                            }
                            this.removedIds = [...new Set([...this.removedIds, id])];
                            this.selectedIds = this.selectedIds.filter((x) => x !== id);
                            this.showToast(data.message || 'Product deleted.');
                        } catch (e) {
                            this.showToast('Network error while deleting product.', true);
                        }
                    },
                };
            }
        </script>
    @endpush
@endsection
