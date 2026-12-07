@extends('layouts.admin')

@section('title', 'Categories — Admin')
@section('page_title', 'Categories')

@section('content')
    <x-admin-filter-bar
        placeholder="Search category or product..."
        :addUrl="route('admin.categories.create')"
        addLabel="+ Add Category"
    />
    <div class="card-luxury overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-ivory-soft text-xs uppercase text-ink-muted border-b border-ivory-deep">
                <tr><th class="px-5 py-3">Name</th><th class="px-5 py-3">Parent</th><th class="px-5 py-3">Products</th><th class="px-5 py-3">Order</th><th class="px-5 py-3 text-right">Actions</th></tr>
            </thead>
            <tbody class="divide-y divide-ivory-deep/60">
                @foreach ($categories as $cat)
                    <tr>
                        <td class="px-5 py-3 font-semibold text-celestial">{{ $cat->name }}</td>
                        <td class="px-5 py-3 text-ink-muted">{{ $cat->parent?->name ?? 'Top-level' }}</td>
                        <td class="px-5 py-3"><x-admin-product-names :products="$cat->products" :title="$cat->name" /></td>
                        <td class="px-5 py-3">{{ $cat->sort_order }}</td>
                        <td class="px-5 py-3 text-right whitespace-nowrap">
                            <x-admin-actions
                                :viewUrl="route('categories.show', $cat->slug)"
                                viewTarget="_blank"
                                viewTitle="View Category"
                                :editUrl="route('admin.categories.edit', $cat)"
                                :deleteUrl="route('admin.categories.destroy', $cat)"
                                confirmText="Delete this category?"
                            />
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <x-pagination :paginator="$categories" />
@endsection
