@extends('layouts.admin')

@section('title', ($blog->exists ? 'Edit' : 'New') . ' Article — Admin')
@section('page_title', $blog->exists ? 'Edit Article' : 'New Article')

@section('content')
    <div class="max-w-3xl card-luxury p-6">
        <form method="POST" action="{{ $blog->exists ? route('admin.blogs.update', $blog) : route('admin.blogs.store') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @if ($blog->exists) @method('PUT') @endif
            <div><label class="block text-xs font-semibold uppercase text-ink-muted mb-1">Title *</label><input type="text" name="title" value="{{ old('title', $blog->title) }}" required class="input-luxury"></div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div><label class="block text-xs font-semibold uppercase text-ink-muted mb-1">Category</label><input type="text" name="category" value="{{ old('category', $blog->category) }}" class="input-luxury" placeholder="Crystal Guides"></div>
                <div><label class="block text-xs font-semibold uppercase text-ink-muted mb-1">Read Time (mins)</label><input type="number" name="read_time_minutes" value="{{ old('read_time_minutes', $blog->read_time_minutes ?? 4) }}" class="input-luxury"></div>
            </div>
            <div><label class="block text-xs font-semibold uppercase text-ink-muted mb-1">Excerpt</label><textarea name="excerpt" rows="2" class="input-luxury">{{ old('excerpt', $blog->excerpt) }}</textarea></div>
            <div><label class="block text-xs font-semibold uppercase text-ink-muted mb-1">Content *</label><textarea name="content" rows="8" required class="input-luxury">{{ old('content', $blog->content) }}</textarea></div>
            <div><label class="block text-xs font-semibold uppercase text-ink-muted mb-1">Featured Image</label><input type="file" name="featured_image" accept="image/*" class="input-luxury"></div>
            <label class="flex items-center gap-2 text-xs"><input type="checkbox" name="is_published" value="1" @checked(old('is_published', $blog->exists ? $blog->is_published : true))> Published</label>
            <button type="submit" class="btn-primary">{{ $blog->exists ? 'Update Article' : 'Publish Article' }}</button>
        </form>
    </div>
@endsection
