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
            <form method="GET" @submit.prevent="fetchProducts(1)" class="flex flex-wrap items-center gap-2">
                <input
                    type="text"
                    name="q"
                    x-model="filters.q"
                    @input.debounce.300ms="fetchProducts(1)"
                    placeholder="Search name or SKU..."
                    class="input-luxury !w-56 !py-2"
                >
                <select
                    name="product_type_id"
                    x-model="filters.product_type_id"
                    @change="fetchProducts(1)"
                    class="input-luxury !w-48 !py-2"
                >
                    <option value="">All Product Types</option>
                    @foreach ($productTypes as $pt)
                        <option value="{{ $pt->id }}">{{ $pt->name }}</option>
                    @endforeach
                </select>
                <select
                    name="category_id"
                    x-model="filters.category_id"
                    @change="fetchProducts(1)"
                    class="input-luxury !w-48 !py-2"
                >
                    <option value="">All Categories</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn-secondary !py-2 !px-4" :disabled="loading">
                    <span x-text="loading ? 'Searching...' : 'Filter'"></span>
                </button>
                <button
                    type="button"
                    x-show="filters.q || filters.category_id || filters.product_type_id"
                    x-cloak
                    @click="resetFilters()"
                    class="text-xs font-semibold text-ink-muted hover:text-celestial px-2 py-2"
                >
                    Reset
                </button>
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

        <div class="flex items-center justify-between text-xs text-ink-muted px-1">
            <p>
                Showing <strong class="text-celestial" x-text="countLabel"></strong>
            </p>
            <span x-show="loading" x-cloak class="text-celestial font-medium">Updating...</span>
        </div>

        <div class="card-luxury overflow-hidden transition-opacity" :class="loading ? 'opacity-60' : ''">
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
                            <th class="px-4 py-3.5">Product Type</th>
                            <th class="px-4 py-3.5">Category</th>
                            <th class="px-4 py-3.5">Price</th>
                            <th class="px-4 py-3.5">Stock</th>
                            <th class="px-4 py-3.5">Status</th>
                            <th class="px-5 py-3.5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-ivory-deep/60" id="admin-products-tbody" x-ref="tbody">
                        @include('admin.products._rows', ['products' => $products])
                    </tbody>
                </table>
            </div>
        </div>

        <div x-ref="pagination" @click="handlePaginationClick($event)">
            <x-pagination :paginator="$products" />
        </div>
    </div>

    @push('scripts')
        <script>
            function adminProductsManager() {
                return {
                    filters: {
                        q: @json((string) request('q', '')),
                        category_id: @json((string) request('category_id', '')),
                        product_type_id: @json((string) request('product_type_id', '')),
                    },
                    allIds: @json($products->pluck('id')->values()->all()),
                    totalCount: {{ $products->total() }},
                    firstItem: {{ $products->firstItem() ?? 0 }},
                    lastItem: {{ $products->lastItem() ?? 0 }},
                    selectedIds: [],
                    removedIds: [],
                    loading: false,
                    deleting: false,
                    toastMessage: '',
                    toastError: false,
                    get visibleIds() {
                        return this.allIds.filter((id) => !this.removedIds.includes(id));
                    },
                    get allVisibleSelected() {
                        return this.visibleIds.length > 0 && this.visibleIds.every((id) => this.selectedIds.includes(id));
                    },
                    get countLabel() {
                        const effectiveTotal = Math.max(0, this.totalCount - this.removedIds.length);
                        if (effectiveTotal === 0) return '0 products';
                        const shown = Math.max(0, this.visibleIds.length);
                        const start = this.firstItem > 0 ? this.firstItem : 1;
                        const end = Math.min(effectiveTotal, start + Math.max(0, shown - 1));
                        return `${start}–${end} of ${effectiveTotal} product${effectiveTotal === 1 ? '' : 's'}`;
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
                    resetFilters() {
                        this.filters.q = '';
                        this.filters.category_id = '';
                        this.filters.product_type_id = '';
                        this.fetchProducts(1);
                    },
                    handlePaginationClick(event) {
                        const link = event.target.closest('a[href]');
                        if (!link) return;
                        event.preventDefault();
                        const url = new URL(link.href, window.location.origin);
                        const page = parseInt(url.searchParams.get('page') || '1', 10) || 1;
                        this.fetchProducts(page);
                    },
                    async fetchProducts(page = 1) {
                        this.loading = true;
                        const params = new URLSearchParams();
                        if (this.filters.q.trim() !== '') params.set('q', this.filters.q.trim());
                        if (this.filters.product_type_id !== '') params.set('product_type_id', this.filters.product_type_id);
                        if (this.filters.category_id !== '') params.set('category_id', this.filters.category_id);
                        if (page > 1) params.set('page', String(page));

                        const qs = params.toString();
                        const fetchUrl = @json(route('admin.products.index')) + (qs ? `?${qs}` : '');

                        try {
                            const res = await fetch(fetchUrl, {
                                headers: {
                                    'Accept': 'application/json',
                                    'X-Requested-With': 'XMLHttpRequest',
                                },
                            });
                            const data = await res.json();
                            if (!res.ok || !data.ok) {
                                this.showToast('Unable to load products.', true);
                                return;
                            }

                            this.$refs.tbody.innerHTML = data.tbody_html;
                            this.$refs.pagination.innerHTML = data.pagination_html || '';
                            this.allIds = data.ids || [];
                            this.totalCount = Number(data.total || 0);
                            this.firstItem = Number(data.first_item || 0);
                            this.lastItem = Number(data.last_item || 0);
                            this.removedIds = [];
                            this.selectedIds = [];

                            window.history.replaceState({}, '', fetchUrl);
                            if (window.lucide && typeof window.lucide.createIcons === 'function') {
                                window.lucide.createIcons();
                            }
                        } catch (e) {
                            this.showToast('Network error while filtering products.', true);
                        } finally {
                            this.loading = false;
                        }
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
