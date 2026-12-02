@extends('layouts.admin')

@section('title', ($item->exists ? 'Edit' : 'Add') . ' Gallery Image — Admin')
@section('page_title', $item->exists ? 'Edit Gallery Image' : 'Add Gallery Image')

@section('content')
    <div class="max-w-2xl card-luxury p-6 sm:p-8">
        <form method="POST" action="{{ $item->exists ? route('admin.gallery.update', $item) : route('admin.gallery.store') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @if ($item->exists) @method('PUT') @endif

            <div>
                <label class="block text-xs font-semibold uppercase text-ink-muted mb-1">Title *</label>
                <input type="text" name="title" value="{{ old('title', $item->title) }}" required class="input-luxury" placeholder="e.g., Amethyst Geode Sanctuary">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold uppercase text-ink-muted mb-1">Category *</label>
                    <input type="text" name="category" value="{{ old('category', $item->category ?: 'Crystals') }}" required list="gallery-categories" class="input-luxury">
                    <datalist id="gallery-categories">
                        <option value="Crystals">
                        <option value="Sanctuary">
                        <option value="Consultations">
                        <option value="Healing Rituals">
                        <option value="Gifting">
                    </datalist>
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-ink-muted mb-1">Sort Order</label>
                    <input type="number" name="sort_order" value="{{ old('sort_order', $item->sort_order ?? 1) }}" min="0" class="input-luxury">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold uppercase text-ink-muted mb-1">Alt Text (SEO)</label>
                    <input type="text" name="alt_text" value="{{ old('alt_text', $item->alt_text) }}" class="input-luxury">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase text-ink-muted mb-1">Caption</label>
                <textarea name="caption" rows="3" class="input-luxury">{{ old('caption', $item->caption) }}</textarea>
            </div>

            @if ($item->exists && $item->image_path)
                <div class="rounded-xl border border-ivory-deep p-2 inline-block bg-ivory-soft">
                    <img src="{{ $item->image_url }}" alt="{{ $item->title }}" class="h-32 w-44 object-cover rounded-lg">
                </div>
            @endif

            <div>
                <label class="block text-xs font-semibold uppercase text-ink-muted mb-1">Photo {{ $item->exists ? '(Optional to replace)' : '*' }}</label>
                <input type="file" name="image" accept="image/*" {{ $item->exists ? '' : 'required' }} class="input-luxury">
            </div>

            <div class="flex items-center gap-6 text-xs">
                <label class="flex items-center gap-2"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $item->is_featured))> Featured</label>
                <label class="flex items-center gap-2"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $item->exists ? $item->is_active : true))> Active / Visible</label>
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="btn-primary">{{ $item->exists ? 'Update Gallery Image' : 'Upload Gallery Image' }}</button>
                <a href="{{ route('admin.gallery.index') }}" class="btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
@endsection
