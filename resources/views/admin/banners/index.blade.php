@extends('layouts.admin')

@section('title', 'Banners — Admin')
@section('page_title', 'Homepage Banners')

@section('content')
    <div class="flex justify-end mb-6">
        <a href="{{ route('admin.banners.create') }}" class="btn-primary !py-2.5">+ Add Banner</a>
    </div>
    <div class="card-luxury overflow-hidden">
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
                        <td class="px-5 py-3 text-right space-x-2">
                            <a href="{{ route('admin.banners.edit', $b) }}" class="text-xs font-semibold text-celestial hover:underline">Edit</a>
                            <form method="POST" action="{{ route('admin.banners.destroy', $b) }}" class="inline">@csrf @method('DELETE')<button type="submit" class="text-xs text-red-600 hover:underline">Delete</button></form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <x-pagination :paginator="$banners" />
@endsection
