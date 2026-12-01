@extends('layouts.admin')

@section('title', ($meaning->exists ? 'Edit' : 'Add') . ' Meaning — Admin')
@section('page_title', $meaning->exists ? 'Edit Meaning' : 'Add Meaning')

@section('content')
    <div class="max-w-2xl card-luxury p-6">
        <form method="POST" action="{{ $meaning->exists ? route('admin.meanings.update', $meaning) : route('admin.meanings.store') }}" class="space-y-4">
            @csrf
            @if ($meaning->exists) @method('PUT') @endif
            <div><label class="block text-xs font-semibold uppercase text-ink-muted mb-1">Name *</label><input type="text" name="name" value="{{ old('name', $meaning->name) }}" required class="input-luxury"></div>
            <div><label class="block text-xs font-semibold uppercase text-ink-muted mb-1">Slug</label><input type="text" name="slug" value="{{ old('slug', $meaning->slug) }}" class="input-luxury"></div>
            <div><label class="block text-xs font-semibold uppercase text-ink-muted mb-1">Tagline</label><input type="text" name="tagline" value="{{ old('tagline', $meaning->tagline) }}" class="input-luxury"></div>
            <div><label class="block text-xs font-semibold uppercase text-ink-muted mb-1">Description</label><textarea name="description" rows="3" class="input-luxury">{{ old('description', $meaning->description) }}</textarea></div>
            <div><label class="block text-xs font-semibold uppercase text-ink-muted mb-1">Sort Order</label><input type="number" name="sort_order" value="{{ old('sort_order', $meaning->sort_order ?? 0) }}" class="input-luxury"></div>
            <label class="flex items-center gap-2 text-xs"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $meaning->exists ? $meaning->is_active : true))> Active</label>
            <button type="submit" class="btn-primary">{{ $meaning->exists ? 'Update Meaning' : 'Create Meaning' }}</button>
        </form>
    </div>
@endsection
