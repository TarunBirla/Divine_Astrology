@extends('layouts.admin')

@section('title', 'Shop by Meaning — Admin')
@section('page_title', 'Shop by Meaning')

@section('content')
    <x-admin-filter-bar
        placeholder="Search meaning or product..."
        :addUrl="route('admin.meanings.create')"
        addLabel="+ Add Meaning"
    />
    <div class="card-luxury overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-ivory-soft text-xs uppercase text-ink-muted border-b border-ivory-deep">
                <tr><th class="px-5 py-3">Name</th><th class="px-5 py-3">Tagline</th><th class="px-5 py-3">Products</th><th class="px-5 py-3 text-right">Actions</th></tr>
            </thead>
            <tbody class="divide-y divide-ivory-deep/60">
                @foreach ($meanings as $m)
                    <tr>
                        <td class="px-5 py-3 font-semibold text-celestial">{{ $m->name }}</td>
                        <td class="px-5 py-3 text-ink-muted">{{ $m->tagline }}</td>
                        <td class="px-5 py-3"><x-admin-product-names :products="$m->products" :title="$m->name" /></td>
                        <td class="px-5 py-3 text-right whitespace-nowrap">
                            <x-admin-actions
                                :viewUrl="route('meanings.show', $m->slug)"
                                viewTarget="_blank"
                                viewTitle="View Meaning Collection"
                                :editUrl="route('admin.meanings.edit', $m)"
                                :deleteUrl="route('admin.meanings.destroy', $m)"
                                confirmText="Delete this meaning?"
                            />
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <x-pagination :paginator="$meanings" />
@endsection
