@extends('layouts.admin')

@section('title', 'Products — Admin')
@section('page_title', 'Products')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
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
        <a href="{{ route('admin.products.create') }}" class="btn-primary !py-2.5">+ Add Product</a>
    </div>

    <div class="card-luxury overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-ivory-soft text-xs uppercase text-ink-muted border-b border-ivory-deep">
                    <tr>
                        <th class="px-5 py-3.5">Product</th>
                        <th class="px-5 py-3.5">Category</th>
                        <th class="px-5 py-3.5">Price</th>
                        <th class="px-5 py-3.5">Stock</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-ivory-deep/60">
                    @forelse ($products as $product)
                        <tr>
                            <td class="px-5 py-3.5">
                                <p class="font-semibold text-celestial">{{ $product->name }}</p>
                                <p class="text-xs text-ink-subtle">SKU: {{ $product->sku }} &bull; {{ $product->variants_count }} variant(s)</p>
                            </td>
                            <td class="px-5 py-3.5 text-ink-muted">{{ $product->category?->name ?? '—' }}</td>
                            <td class="px-5 py-3.5 font-semibold text-celestial">₹{{ number_format((float) $product->price, 0) }}</td>
                            <td class="px-5 py-3.5">{{ $product->stock_quantity }}</td>
                            <td class="px-5 py-3.5">
                                <x-badge variant="{{ $product->is_active ? 'sage' : 'neutral' }}">{{ $product->is_active ? 'Active' : 'Draft' }}</x-badge>
                            </td>
                            <td class="px-5 py-3.5 text-right space-x-2">
                                <a href="{{ route('admin.products.edit', $product) }}" class="text-xs font-semibold text-celestial hover:underline">Edit</a>
                                <form method="POST" action="{{ route('admin.products.destroy', $product) }}" class="inline" onsubmit="return confirm('Delete this product?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs text-red-600 hover:underline">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-5 py-8 text-center text-ink-muted">No products found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <x-pagination :paginator="$products" />
@endsection
