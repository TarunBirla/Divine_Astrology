@extends('layouts.admin')

@section('title', 'CMS Pages — Admin')
@section('page_title', 'Storefront Pages')

@section('content')
    <x-admin-filter-bar
        placeholder="Search page title or slug..."
        :statusOptions="['active' => 'Published', 'inactive' => 'Draft']"
    />
    <div class="card-luxury overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-ivory-soft text-xs uppercase text-ink-muted border-b border-ivory-deep">
                <tr><th class="px-5 py-3">Title</th><th class="px-5 py-3">Slug</th><th class="px-5 py-3">Status</th><th class="px-5 py-3 text-right">Actions</th></tr>
            </thead>
            <tbody class="divide-y divide-ivory-deep/60">
                @foreach ($pages as $p)
                    <tr>
                        <td class="px-5 py-3 font-semibold text-celestial">{{ $p->title }}</td>
                        <td class="px-5 py-3 text-xs text-ink-muted">/{{ $p->slug }}</td>
                        <td class="px-5 py-3"><x-badge variant="{{ $p->is_active ? 'sage' : 'neutral' }}">{{ $p->is_active ? 'Published' : 'Draft' }}</x-badge></td>
                        <td class="px-5 py-3 text-right whitespace-nowrap">
                            <x-admin-actions
                                :viewUrl="url('/' . ltrim($p->slug, '/'))"
                                viewTarget="_blank"
                                viewTitle="View Page"
                                :editUrl="route('admin.pages.edit', $p)"
                                editTitle="Edit Content"
                            />
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <x-pagination :paginator="$pages" />
@endsection
