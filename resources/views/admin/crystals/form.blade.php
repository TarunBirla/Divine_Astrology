@extends('layouts.admin')

@section('title', ($crystal->exists ? 'Edit' : 'Add') . ' Crystal — Admin')
@section('page_title', $crystal->exists ? 'Edit Crystal' : 'Add Crystal')

@section('content')
    <div class="max-w-2xl card-luxury p-6">
        <form method="POST" action="{{ $crystal->exists ? route('admin.crystals.update', $crystal) : route('admin.crystals.store') }}" class="space-y-4">
            @csrf
            @if ($crystal->exists) @method('PUT') @endif
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div><label class="block text-xs font-semibold uppercase text-ink-muted mb-1">Crystal Name *</label><input type="text" name="name" value="{{ old('name', $crystal->name) }}" required class="input-luxury"></div>
                <div><label class="block text-xs font-semibold uppercase text-ink-muted mb-1">Slug</label><input type="text" name="slug" value="{{ old('slug', $crystal->slug) }}" class="input-luxury"></div>
                <div><label class="block text-xs font-semibold uppercase text-ink-muted mb-1">Color</label><input type="text" name="color" value="{{ old('color', $crystal->color) }}" class="input-luxury"></div>
                <div><label class="block text-xs font-semibold uppercase text-ink-muted mb-1">Chakra</label><input type="text" name="chakra" value="{{ old('chakra', $crystal->chakra) }}" class="input-luxury" placeholder="e.g., Heart, Third Eye / Crown"></div>
                <div><label class="block text-xs font-semibold uppercase text-ink-muted mb-1">Element</label><input type="text" name="element" value="{{ old('element', $crystal->element) }}" class="input-luxury" placeholder="e.g., Space, Air, Fire, Water, Earth"></div>
                <div><label class="block text-xs font-semibold uppercase text-ink-muted mb-1">Planet Association</label><input type="text" name="planet_association" value="{{ old('planet_association', $crystal->planet_association) }}" class="input-luxury"></div>
                <div><label class="block text-xs font-semibold uppercase text-ink-muted mb-1">Origin</label><input type="text" name="origin" value="{{ old('origin', $crystal->origin) }}" class="input-luxury"></div>
            </div>
            <div><label class="block text-xs font-semibold uppercase text-ink-muted mb-1">Short Description</label><textarea name="short_description" rows="2" class="input-luxury">{{ old('short_description', $crystal->short_description) }}</textarea></div>
            <div><label class="block text-xs font-semibold uppercase text-ink-muted mb-1">Traditional Associations</label><textarea name="traditional_associations" rows="2" class="input-luxury">{{ old('traditional_associations', $crystal->traditional_associations) }}</textarea></div>
            <div><label class="block text-xs font-semibold uppercase text-ink-muted mb-1">Properties</label><textarea name="properties" rows="2" class="input-luxury">{{ old('properties', $crystal->properties) }}</textarea></div>
            <label class="flex items-center gap-2 text-xs"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $crystal->exists ? $crystal->is_active : true))> Active</label>
            <button type="submit" class="btn-primary">{{ $crystal->exists ? 'Update Crystal' : 'Create Crystal' }}</button>
        </form>
    </div>
@endsection
