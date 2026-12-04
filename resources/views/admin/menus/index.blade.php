@extends('layouts.admin')

@section('title', 'Header Menus — Admin')
@section('page_title', 'Header Mega-Menus & Dropdowns')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <form method="GET" class="flex flex-wrap items-center gap-2">
            <select name="parent_id" class="input-luxury !w-48 !py-2">
                <option value="">All Menu Items</option>
                <option value="roots" @selected(request('parent_id') === 'roots')>Top-Level Headers Only</option>
                @foreach ($parents as $p)
                    <option value="{{ $p->id }}" @selected((string) request('parent_id') === (string) $p->id)>Inside: {{ $p->title }}</option>
                @endforeach
            </select>
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Search title or URL..." class="input-luxury !w-56 !py-2">
            <button type="submit" class="btn-secondary !py-2 !px-4 text-xs">Filter</button>
        </form>

        <a href="{{ route('admin.menus.create') }}" class="btn-primary !py-2.5">+ Add Menu / Sub-Item</a>
    </div>

    <div class="card-luxury overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-ivory-soft text-xs uppercase text-ink-muted border-b border-ivory-deep">
                <tr>
                    <th class="px-5 py-3">Order</th>
                    <th class="px-5 py-3">Title</th>
                    <th class="px-5 py-3">Location / Parent</th>
                    <th class="px-5 py-3">Target URL</th>
                    <th class="px-5 py-3">Cols</th>
                    <th class="px-5 py-3">Status</th>
                    <th class="px-5 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-ivory-deep/60">
                @forelse ($items as $menuItem)
                    <tr>
                        <td class="px-5 py-3 font-mono text-xs text-ink-muted">{{ $menuItem->sort_order }}</td>
                        <td class="px-5 py-3">
                            <div class="flex items-center gap-2">
                                @if ($menuItem->swatch_color)
                                    <span class="h-3.5 w-3.5 rounded-full border border-gray-300 shrink-0" style="background: {{ $menuItem->swatch_color }};"></span>
                                @endif
                                <span class="font-semibold {{ $menuItem->parent_id ? 'text-ink' : 'text-celestial' }}">{{ $menuItem->title }}</span>
                            </div>
                        </td>
                        <td class="px-5 py-3 text-xs">
                            @if ($menuItem->parent)
                                <x-badge variant="gold">{{ $menuItem->parent->title }}</x-badge>
                            @else
                                <x-badge variant="celestial">Top Header</x-badge>
                            @endif
                        </td>
                        <td class="px-5 py-3 font-mono text-xs text-ink-muted">{{ $menuItem->url }}</td>
                        <td class="px-5 py-3 text-xs">{{ $menuItem->columns }}</td>
                        <td class="px-5 py-3"><x-badge variant="{{ $menuItem->is_active ? 'sage' : 'neutral' }}">{{ $menuItem->is_active ? 'Active' : 'Hidden' }}</x-badge></td>
                        <td class="px-5 py-3 text-right whitespace-nowrap">
                            <x-admin-actions
                                :viewUrl="url($menuItem->url)"
                                viewTarget="_blank"
                                viewTitle="Open Menu Target"
                                :editUrl="route('admin.menus.edit', $menuItem)"
                                :deleteUrl="route('admin.menus.destroy', $menuItem)"
                                confirmText="Delete this menu item?"
                            >
                                @if (! $menuItem->parent_id)
                                    <a href="{{ route('admin.menus.create', ['parent_id' => $menuItem->id]) }}"
                                       title="Add Sub-Item"
                                       aria-label="Add Sub-Item"
                                       class="admin-icon-btn">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="M12 5v14"/></svg>
                                    </a>
                                @endif
                            </x-admin-actions>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-5 py-10 text-center text-sm text-ink-muted">No header menu items yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <x-pagination :paginator="$items" />
@endsection
