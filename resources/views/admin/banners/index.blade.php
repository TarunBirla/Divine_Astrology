@extends('layouts.admin')

@section('title', 'Banners — Admin')
@section('page_title', 'Homepage Banners')

@section('content')
    <x-admin-filter-bar
        placeholder="Search banner title..."
        :addUrl="route('admin.banners.create')"
        addLabel="+ Add Banner"
    >
        <select name="placement" class="input-luxury !w-36 !py-2 text-xs">
            <option value="">All Placements</option>
            <option value="hero" @selected(request('placement') === 'hero')>Hero</option>
            <option value="promo" @selected(request('placement') === 'promo')>Promo</option>
        </select>
    </x-admin-filter-bar>
    <div class="card-luxury overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-ivory-soft text-xs uppercase text-ink-muted border-b border-ivory-deep">
                <tr><th class="px-5 py-3">Title</th><th class="px-5 py-3">Placement</th><th class="px-5 py-3">Status</th><th class="px-5 py-3 text-right">Actions</th></tr>
            </thead>
            <tbody class="divide-y divide-ivory-deep/60">
                @foreach ($banners as $b)
                    <tr>
                        <td class="px-5 py-3 font-semibold text-celestial">{{ $b->title }}</td>
                        <td class="px-5 py-3 uppercase text-xs">{{ $b->placement }}</td>
                        <td class="px-5 py-3"><x-badge variant="{{ $b->is_active ? 'sage' : 'neutral' }}">{{ $b->is_active ? 'Active' : 'Hidden' }}</x-badge></td>
                        <td class="px-5 py-3 text-right whitespace-nowrap">
                            <x-admin-actions
                                :viewUrl="route('home')"
                                viewTarget="_blank"
                                viewTitle="Preview on Homepage"
                                :editUrl="route('admin.banners.edit', $b)"
                                :deleteUrl="route('admin.banners.destroy', $b)"
                                confirmText="Delete this banner?"
                            />
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <x-pagination :paginator="$banners" />
@endsection
