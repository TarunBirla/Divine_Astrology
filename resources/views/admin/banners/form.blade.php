@extends('layouts.admin')

@section('title', ($banner->exists ? 'Edit' : 'Add') . ' Banner — Admin')
@section('page_title', $banner->exists ? 'Edit Banner' : 'Add Banner')

@section('content')
    <div class="max-w-2xl card-luxury p-6">
        <form method="POST" action="{{ $banner->exists ? route('admin.banners.update', $banner) : route('admin.banners.store') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @if ($banner->exists) @method('PUT') @endif
            <div><label class="block text-xs font-semibold uppercase text-ink-muted mb-1">Title *</label><input type="text" name="title" value="{{ old('title', $banner->title) }}" required class="input-luxury"></div>
            <div><label class="block text-xs font-semibold uppercase text-ink-muted mb-1">Subtitle</label><input type="text" name="subtitle" value="{{ old('subtitle', $banner->subtitle) }}" class="input-luxury"></div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div><label class="block text-xs font-semibold uppercase text-ink-muted mb-1">Badge Text</label><input type="text" name="badge_text" value="{{ old('badge_text', $banner->badge_text) }}" class="input-luxury"></div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-ink-muted mb-1">Placement</label>
                    <select name="placement" class="input-luxury"><option value="hero" @selected(old('placement', $banner->placement) === 'hero')>Hero</option><option value="promo" @selected(old('placement', $banner->placement) === 'promo')>Promo</option></select>
                </div>
                <div><label class="block text-xs font-semibold uppercase text-ink-muted mb-1">Button Text</label><input type="text" name="button_text" value="{{ old('button_text', $banner->button_text) }}" class="input-luxury"></div>
                <div><label class="block text-xs font-semibold uppercase text-ink-muted mb-1">Button URL</label><input type="text" name="button_url" value="{{ old('button_url', $banner->button_url) }}" class="input-luxury"></div>
                <div><label class="block text-xs font-semibold uppercase text-ink-muted mb-1">Slide Sort Order</label><input type="number" name="sort_order" value="{{ old('sort_order', $banner->sort_order ?? 1) }}" min="0" class="input-luxury"></div>
            </div>
            @if ($banner->image_path)
                <div class="rounded-xl border border-ivory-deep p-2 inline-block">
                    <img src="{{ asset('storage/' . $banner->image_path) }}" alt="{{ $banner->title }}" class="h-24 w-44 object-cover rounded-lg">
                </div>
            @endif
            <div><label class="block text-xs font-semibold uppercase text-ink-muted mb-1">Banner Image</label><input type="file" name="image" accept="image/*" class="input-luxury"></div>
            <label class="flex items-center gap-2 text-xs"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $banner->exists ? $banner->is_active : true))> Active</label>
            <button type="submit" class="btn-primary">{{ $banner->exists ? 'Update Banner' : 'Create Banner' }}</button>
        </form>
    </div>
@endsection
