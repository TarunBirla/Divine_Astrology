@extends('layouts.admin')

@section('title', 'Gallery — Admin')
@section('page_title', 'Sanctuary Gallery')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <div class="flex flex-wrap items-center gap-3">
            <form method="GET" class="flex flex-wrap items-center gap-2">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Search photo title or caption..." class="input-luxury !w-52 !py-2 text-xs">
                <select name="category" class="input-luxury !w-44 !py-2 text-xs">
                    <option value="">All Categories</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat }}" @selected(request('category') === $cat)>{{ $cat }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn-secondary !py-2 !px-4 text-xs">Filter</button>
            </form>
            <span class="text-xs text-ink-muted">Live on <a href="{{ route('gallery.index') }}" target="_blank" class="text-celestial font-semibold underline">/gallery</a></span>
        </div>
        <a href="{{ route('admin.gallery.create') }}" class="btn-primary !py-2.5">+ Add Gallery Image</a>
    </div>

    <div class="card-luxury overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-ivory-soft text-xs uppercase text-ink-muted border-b border-ivory-deep">
                <tr>
                    <th class="px-5 py-3">Preview</th>
                    <th class="px-5 py-3">Title &amp; Caption</th>
                    <th class="px-5 py-3">Category</th>
                    <th class="px-5 py-3">Order</th>
                    <th class="px-5 py-3">Status</th>
                    <th class="px-5 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-ivory-deep/60">
                @forelse ($items as $item)
                    @php
                        $galleryPreview = json_encode([
                            'title' => $item->title,
                            'subtitle' => $item->category . ($item->is_featured ? ' • Featured' : ''),
                            'badge' => $item->is_active ? 'Active Photo' : 'Hidden',
                            'image' => $item->image_url,
                            'fields' => [
                                ['label' => 'Category', 'value' => $item->category],
                                ['label' => 'Display Order', 'value' => '#' . $item->sort_order],
                            ],
                            'body' => $item->caption,
                            'linkUrl' => route('gallery.index'),
                            'linkLabel' => 'Open /gallery',
                        ]);
                    @endphp
                    <tr>
                        <td class="px-5 py-3">
                            <img src="{{ $item->image_url }}" alt="{{ $item->alt_text ?: $item->title }}" class="h-12 w-16 object-cover rounded border border-ivory-deep">
                        </td>
                        <td class="px-5 py-3 max-w-sm">
                            <div class="flex items-center gap-2">
                                <span class="font-semibold text-celestial">{{ $item->title }}</span>
                                @if ($item->is_featured)
                                    <x-badge variant="gold">Featured</x-badge>
                                @endif
                            </div>
                            @if ($item->caption)
                                <p class="text-xs text-ink-muted line-clamp-1 mt-0.5">{{ $item->caption }}</p>
                            @endif
                        </td>
                        <td class="px-5 py-3 text-xs text-ink-muted">{{ $item->category }}</td>
                        <td class="px-5 py-3 font-mono text-xs">#{{ $item->sort_order }}</td>
                        <td class="px-5 py-3">
                            <x-badge variant="{{ $item->is_active ? 'sage' : 'neutral' }}">{{ $item->is_active ? 'Active' : 'Hidden' }}</x-badge>
                        </td>
                        <td class="px-5 py-3 text-right whitespace-nowrap">
                            <x-admin-actions
                                viewOnclick="window.openAdminQuickView({{ $galleryPreview }})"
                                viewTitle="Preview Photo"
                                :editUrl="route('admin.gallery.edit', $item)"
                                :deleteUrl="route('admin.gallery.destroy', $item)"
                                confirmText="Delete this gallery image?"
                            />
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-5 py-10 text-center text-sm text-ink-muted">No gallery images yet. Upload project photos here to display them dynamically on the storefront gallery.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <x-pagination :paginator="$items" />
@endsection
