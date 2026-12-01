@extends('layouts.admin')

@section('title', 'CMS Pages — Admin')
@section('page_title', 'Storefront Pages')

@section('content')
    <div class="card-luxury overflow-hidden">
        <table class="w-full text-sm text-left">
            <thead class="bg-ivory-soft text-xs uppercase text-ink-muted border-b border-ivory-deep">
                <tr><th class="px-5 py-3">Title</th><th class="px-5 py-3">Slug</th><th class="px-5 py-3">Status</th><th class="px-5 py-3 text-right">Edit</th></tr>
            </thead>
            <tbody class="divide-y divide-ivory-deep/60">
                @foreach ($pages as $p)
                    <tr>
                        <td class="px-5 py-3 font-semibold text-celestial">{{ $p->title }}</td>
                        <td class="px-5 py-3 text-xs text-ink-muted">/{{ $p->slug }}</td>
                        <td class="px-5 py-3"><x-badge variant="{{ $p->is_active ? 'sage' : 'neutral' }}">{{ $p->is_active ? 'Published' : 'Draft' }}</x-badge></td>
                        <td class="px-5 py-3 text-right"><a href="{{ route('admin.pages.edit', $p) }}" class="text-xs font-semibold text-celestial hover:underline">Edit Content</a></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <x-pagination :paginator="$pages" />
@endsection
