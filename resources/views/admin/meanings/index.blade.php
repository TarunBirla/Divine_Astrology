@extends('layouts.admin')

@section('title', 'Shop by Meaning — Admin')
@section('page_title', 'Shop by Meaning')

@section('content')
    <div class="flex justify-end mb-6">
        <a href="{{ route('admin.meanings.create') }}" class="btn-primary !py-2.5">+ Add Meaning</a>
    </div>
    <div class="card-luxury overflow-hidden">
        <table class="w-full text-sm text-left">
            <thead class="bg-ivory-soft text-xs uppercase text-ink-muted border-b border-ivory-deep">
                <tr><th class="px-5 py-3">Name</th><th class="px-5 py-3">Tagline</th><th class="px-5 py-3">Products</th><th class="px-5 py-3 text-right">Actions</th></tr>
            </thead>
            <tbody class="divide-y divide-ivory-deep/60">
                @foreach ($meanings as $m)
                    <tr>
                        <td class="px-5 py-3 font-semibold text-celestial">{{ $m->name }}</td>
                        <td class="px-5 py-3 text-ink-muted">{{ $m->tagline }}</td>
                        <td class="px-5 py-3">{{ $m->products_count }}</td>
                        <td class="px-5 py-3 text-right space-x-2">
                            <a href="{{ route('admin.meanings.edit', $m) }}" class="text-xs font-semibold text-celestial hover:underline">Edit</a>
                            <form method="POST" action="{{ route('admin.meanings.destroy', $m) }}" class="inline">@csrf @method('DELETE')<button type="submit" class="text-xs text-red-600 hover:underline">Delete</button></form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <x-pagination :paginator="$meanings" />
@endsection
