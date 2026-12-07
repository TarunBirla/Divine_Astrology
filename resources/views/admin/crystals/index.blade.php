@extends('layouts.admin')

@section('title', 'Crystals — Admin')
@section('page_title', 'Crystal Collection')

@section('content')
    <x-admin-filter-bar
        placeholder="Search crystal, chakra, product..."
        :addUrl="route('admin.crystals.create')"
        addLabel="+ Add Crystal"
    />
    <div class="card-luxury overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-ivory-soft text-xs uppercase text-ink-muted border-b border-ivory-deep">
                <tr><th class="px-5 py-3">Crystal</th><th class="px-5 py-3">Chakra</th><th class="px-5 py-3">Element</th><th class="px-5 py-3">Color</th><th class="px-5 py-3">Products</th><th class="px-5 py-3 text-right">Actions</th></tr>
            </thead>
            <tbody class="divide-y divide-ivory-deep/60">
                @foreach ($crystals as $c)
                    <tr>
                        <td class="px-5 py-3 font-semibold text-celestial">{{ $c->name }}</td>
                        <td class="px-5 py-3 text-ink-muted">{{ $c->chakra }}</td>
                        <td class="px-5 py-3 text-ink font-medium">{{ $c->element ?: '—' }}</td>
                        <td class="px-5 py-3 text-ink-muted">{{ $c->color }}</td>
                        <td class="px-5 py-3"><x-admin-product-names :products="$c->products" :title="$c->name" /></td>
                        <td class="px-5 py-3 text-right whitespace-nowrap">
                            <x-admin-actions
                                :viewUrl="route('crystals.show', $c->slug)"
                                viewTarget="_blank"
                                viewTitle="View Crystal Collection"
                                :editUrl="route('admin.crystals.edit', $c)"
                                :deleteUrl="route('admin.crystals.destroy', $c)"
                                confirmText="Delete this crystal?"
                            />
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <x-pagination :paginator="$crystals" />
@endsection
