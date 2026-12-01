@extends('layouts.admin')

@section('title', ($category->exists ? 'Edit' : 'Add') . ' Category — Admin')
@section('page_title', $category->exists ? 'Edit Category' : 'Add Category')

@section('content')
    <div class="max-w-2xl card-luxury p-6">
        <form method="POST" action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @if ($category->exists) @method('PUT') @endif
            <div>
                <label class="block text-xs font-semibold uppercase text-ink-muted mb-1">Parent Category</label>
                <select name="parent_id" class="input-luxury">
                    <option value="">None (Top-Level)</option>
                    @foreach ($parents as $p)
                        <option value="{{ $p->id }}" @selected((string) old('parent_id', $category->parent_id) === (string) $p->id)>{{ $p->name }}</option>
                    @endforeach
                </select>
            </div>
            <div><label class="block text-xs font-semibold uppercase text-ink-muted mb-1">Name *</label><input type="text" name="name" value="{{ old('name', $category->name) }}" required class="input-luxury"></div>
            <div><label class="block text-xs font-semibold uppercase text-ink-muted mb-1">Slug</label><input type="text" name="slug" value="{{ old('slug', $category->slug) }}" class="input-luxury"></div>
            <div><label class="block text-xs font-semibold uppercase text-ink-muted mb-1">Description</label><textarea name="description" rows="3" class="input-luxury">{{ old('description', $category->description) }}</textarea></div>
            <div><label class="block text-xs font-semibold uppercase text-ink-muted mb-1">Sort Order</label><input type="number" name="sort_order" value="{{ old('sort_order', $category->sort_order ?? 0) }}" class="input-luxury"></div>
            <div><label class="block text-xs font-semibold uppercase text-ink-muted mb-1">Image</label><input type="file" name="image" accept="image/*" class="input-luxury"></div>
            <label class="flex items-center gap-2 text-xs"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $category->exists ? $category->is_active : true))> Active</label>
            <button type="submit" class="btn-primary">{{ $category->exists ? 'Update Category' : 'Create Category' }}</button>
        </form>
    </div>
@endsection
