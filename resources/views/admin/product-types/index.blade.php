@extends('layouts.admin')

@section('title', 'Product Types — Admin')
@section('page_title', 'Product Types')

@section('content')
    <x-admin-filter-bar
        placeholder="Search product type or linked product..."
        :statusOptions="['active' => 'Active', 'inactive' => 'Disabled']"
        :addUrl="route('admin.product-types.create')"
        addLabel="+ Add Product Type"
    />

    <div class="card-luxury overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-ivory-soft text-xs uppercase text-ink-muted border-b border-ivory-deep">
                <tr>
                    <th class="px-5 py-3">Product Type</th>
                    <th class="px-5 py-3">Order</th>
                    <th class="px-5 py-3">Products</th>
                    <th class="px-5 py-3">Status</th>
                    <th class="px-5 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-ivory-deep/60">
                @forelse ($productTypes as $pt)
                    <tr>
                        <td class="px-5 py-3">
                            <div class="flex items-center gap-3">
                                @if ($pt->image_url)
                                    <img src="{{ $pt->image_url }}" alt="{{ $pt->name }}" class="h-10 w-10 rounded-lg object-cover border border-ivory-deep shrink-0">
                                @endif
                                <div>
                                    <p class="font-semibold text-celestial">{{ $pt->name }}</p>
                                    <p class="text-xs text-ink-muted">/product-type/{{ $pt->slug }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-5 py-3 text-ink-muted">{{ $pt->sort_order }}</td>
                        <td class="px-5 py-3"><x-admin-product-names :products="$pt->products" :title="$pt->name" /></td>
                        <td class="px-5 py-3">
                            <x-badge variant="{{ $pt->is_active ? 'sage' : 'neutral' }}">{{ $pt->is_active ? 'Active' : 'Disabled' }}</x-badge>
                        </td>
                        <td class="px-5 py-3 text-right whitespace-nowrap">
                            <x-admin-actions
                                :viewUrl="route('product-types.show', $pt->slug)"
                                viewTarget="_blank"
                                viewTitle="View on Storefront"
                                :editUrl="route('admin.product-types.edit', $pt)"
                                :deleteUrl="route('admin.product-types.destroy', $pt)"
                                confirmText="Delete this product type?"
                            />
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-5 py-8 text-center text-sm text-ink-muted">
                            No product types created yet. Click <strong>+ Add Product Type</strong> to add one.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <x-pagination :paginator="$productTypes" />
@endsection
