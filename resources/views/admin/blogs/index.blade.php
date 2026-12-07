@extends('layouts.admin')

@section('title', 'Blogs — Admin')
@section('page_title', 'Editorial & Astrology Blog')

@section('content')
    <x-admin-filter-bar
        placeholder="Search article title or category..."
        :statusOptions="['published' => 'Published', 'draft' => 'Draft']"
        :addUrl="route('admin.blogs.create')"
        addLabel="+ New Article"
    />
    <div class="card-luxury overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-ivory-soft text-xs uppercase text-ink-muted border-b border-ivory-deep">
                <tr><th class="px-5 py-3">Title</th><th class="px-5 py-3">Category</th><th class="px-5 py-3">Status</th><th class="px-5 py-3 text-right">Actions</th></tr>
            </thead>
            <tbody class="divide-y divide-ivory-deep/60">
                @foreach ($blogs as $b)
                    <tr>
                        <td class="px-5 py-3 font-semibold text-celestial">{{ $b->title }}</td>
                        <td class="px-5 py-3 text-xs text-ink-muted">{{ $b->category ?: 'General' }}</td>
                        <td class="px-5 py-3"><x-badge variant="{{ $b->is_published ? 'sage' : 'neutral' }}">{{ $b->is_published ? 'Published' : 'Draft' }}</x-badge></td>
                        <td class="px-5 py-3 text-right whitespace-nowrap">
                            <x-admin-actions
                                :viewUrl="route('blog.show', $b->slug)"
                                viewTarget="_blank"
                                viewTitle="View Article"
                                :editUrl="route('admin.blogs.edit', $b)"
                                :deleteUrl="route('admin.blogs.destroy', $b)"
                                confirmText="Delete this article?"
                            />
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <x-pagination :paginator="$blogs" />
@endsection
