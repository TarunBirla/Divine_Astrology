@extends('layouts.admin')

@section('title', 'Edit ' . $page->title . ' — Admin')
@section('page_title', 'Edit Page: ' . $page->title)

@section('content')
    <div class="max-w-3xl card-luxury p-6">
        <form method="POST" action="{{ route('admin.pages.update', $page) }}" class="space-y-4">
            @csrf @method('PUT')
            <div><label class="block text-xs font-semibold uppercase text-ink-muted mb-1">Title *</label><input type="text" name="title" value="{{ old('title', $page->title) }}" required class="input-luxury"></div>
            <div><label class="block text-xs font-semibold uppercase text-ink-muted mb-1">Content *</label><textarea name="content" rows="8" required class="input-luxury">{{ old('content', $page->content) }}</textarea></div>
            <div><label class="block text-xs font-semibold uppercase text-ink-muted mb-1">SEO Title</label><input type="text" name="seo_title" value="{{ old('seo_title', $page->seo_title) }}" class="input-luxury"></div>
            <div><label class="block text-xs font-semibold uppercase text-ink-muted mb-1">SEO Description</label><textarea name="seo_description" rows="2" class="input-luxury">{{ old('seo_description', $page->seo_description) }}</textarea></div>
            <label class="flex items-center gap-2 text-xs"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $page->is_active))> Published</label>
            <button type="submit" class="btn-primary">Save Page</button>
        </form>
    </div>
@endsection
