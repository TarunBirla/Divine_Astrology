@extends('layouts.admin')

@section('title', ($collection->exists ? 'Edit' : 'Add') . ' Gifting Collection — Admin')
@section('page_title', $collection->exists ? 'Edit Gifting Collection' : 'Add Gifting Collection')

@section('content')
    <div class="max-w-2xl card-luxury p-6">
        <form method="POST" action="{{ $collection->exists ? route('admin.gifting.update', $collection) : route('admin.gifting.store') }}" class="space-y-4">
            @csrf
            @if ($collection->exists) @method('PUT') @endif
            <div><label class="block text-xs font-semibold uppercase text-ink-muted mb-1">Name *</label><input type="text" name="name" value="{{ old('name', $collection->name) }}" required class="input-luxury"></div>
            <div><label class="block text-xs font-semibold uppercase text-ink-muted mb-1">Slug</label><input type="text" name="slug" value="{{ old('slug', $collection->slug) }}" class="input-luxury"></div>
            <div><label class="block text-xs font-semibold uppercase text-ink-muted mb-1">Occasion</label><input type="text" name="occasion" value="{{ old('occasion', $collection->occasion) }}" placeholder="Personal / Corporate / Celebration" class="input-luxury"></div>
            <div><label class="block text-xs font-semibold uppercase text-ink-muted mb-1">Description</label><textarea name="description" rows="3" class="input-luxury">{{ old('description', $collection->description) }}</textarea></div>
            <label class="flex items-center gap-2 text-xs"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $collection->exists ? $collection->is_active : true))> Active</label>
            <button type="submit" class="btn-primary">{{ $collection->exists ? 'Update Collection' : 'Create Collection' }}</button>
        </form>
    </div>
@endsection
