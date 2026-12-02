@extends('layouts.admin')

@section('title', 'Crystals — Admin')
@section('page_title', 'Crystal Collection')

@section('content')
    <div class="flex justify-end mb-6">
        <a href="{{ route('admin.crystals.create') }}" class="btn-primary !py-2.5">+ Add Crystal</a>
    </div>
    <div class="card-luxury overflow-hidden">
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
                        <td class="px-5 py-3">{{ $c->products_count }}</td>
                        <td class="px-5 py-3 text-right space-x-2">
                            <a href="{{ route('admin.crystals.edit', $c) }}" class="text-xs font-semibold text-celestial hover:underline">Edit</a>
                            <form method="POST" action="{{ route('admin.crystals.destroy', $c) }}" class="inline">@csrf @method('DELETE')<button type="submit" class="text-xs text-red-600 hover:underline">Delete</button></form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <x-pagination :paginator="$crystals" />
@endsection
