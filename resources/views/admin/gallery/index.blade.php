@extends('layouts.admin')

@section('title', 'Gallery — Admin')
@section('page_title', 'Sanctuary Gallery')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <div class="flex flex-wrap items-center gap-3">
            <form method="GET" class="flex items-center gap-2">
                <select name="category" class="input-luxury !w-44 !py-2">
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

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
        @forelse ($items as $item)
            <div class="card-luxury overflow-hidden flex flex-col justify-between">
                <div>
                    <div class="aspect-[4/3] bg-ivory-soft relative overflow-hidden">
                        <img src="{{ $item->image_url }}" alt="{{ $item->alt_text ?: $item->title }}" class="h-full w-full object-cover">
                        <span class="absolute top-2.5 left-2.5 rounded-full bg-white/90 px-2.5 py-0.5 text-[10px] font-semibold uppercase tracking-wider text-celestial">
                            {{ $item->category }}
                        </span>
                        <span class="absolute top-2.5 right-2.5 rounded-full px-2 py-0.5 text-[10px] font-semibold {{ $item->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-gray-200 text-gray-700' }}">
                            {{ $item->is_active ? 'Active' : 'Hidden' }}
                        </span>
                    </div>
                    <div class="p-4">
                        <div class="flex items-center justify-between gap-2 text-[11px] text-ink-subtle mb-1">
                            <span>Order #{{ $item->sort_order }}</span>
                            @if ($item->is_featured)
                                <span class="text-champagne-dark font-semibold">Featured</span>
                            @endif
                        </div>
                        <h3 class="font-serif text-lg font-semibold text-celestial line-clamp-1">{{ $item->title }}</h3>
                        @if ($item->caption)
                            <p class="mt-1 text-xs text-ink-muted line-clamp-2">{{ $item->caption }}</p>
                        @endif
                    </div>
                </div>
                <div class="px-4 pb-4 pt-2 border-t border-ivory-deep/60 flex items-center justify-between">
                    <a href="{{ route('admin.gallery.edit', $item) }}" class="text-xs font-semibold text-celestial hover:underline">Edit</a>
                    <form method="POST" action="{{ route('admin.gallery.destroy', $item) }}" onsubmit="return confirm('Delete this gallery image?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-xs text-red-600 hover:underline">Delete</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="col-span-full">
                <x-empty-state icon="image" title="No gallery images yet" message="Upload project photos here to display them dynamically on the storefront gallery." />
            </div>
        @endforelse
    </div>

    <x-pagination :paginator="$items" />
@endsection
