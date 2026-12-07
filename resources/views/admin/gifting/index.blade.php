@extends('layouts.admin')

@section('title', 'Gifting Collections — Admin')
@section('page_title', 'Gifting Collections')

@section('content')
    <x-admin-filter-bar
        placeholder="Search gifting or product..."
        :addUrl="route('admin.gifting.create')"
        addLabel="+ Add Collection"
    />
    <div class="card-luxury overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-ivory-soft text-xs uppercase text-ink-muted border-b border-ivory-deep">
                <tr><th class="px-5 py-3">Name</th><th class="px-5 py-3">Occasion</th><th class="px-5 py-3">Products</th><th class="px-5 py-3 text-right">Actions</th></tr>
            </thead>
            <tbody class="divide-y divide-ivory-deep/60">
                @foreach ($collections as $g)
                    <tr>
                        <td class="px-5 py-3 font-semibold text-celestial">{{ $g->name }}</td>
                        <td class="px-5 py-3 text-ink-muted">{{ $g->occasion }}</td>
                        <td class="px-5 py-3"><x-admin-product-names :products="$g->products" :title="$g->name" /></td>
                        <td class="px-5 py-3 text-right whitespace-nowrap">
                            <x-admin-actions
                                :viewUrl="route('gifting.show', $g->slug)"
                                viewTarget="_blank"
                                viewTitle="View Gifting Collection"
                                :editUrl="route('admin.gifting.edit', $g)"
                                :deleteUrl="route('admin.gifting.destroy', $g)"
                                confirmText="Delete this gifting collection?"
                            />
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <x-pagination :paginator="$collections" />
@endsection
