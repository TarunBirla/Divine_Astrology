@extends('layouts.admin')

@section('title', 'Shipping Methods — Admin')
@section('page_title', 'Shipping Methods')

@section('content')
    <div class="flex justify-end mb-6">
        <a href="{{ route('admin.shipping.create') }}" class="btn-primary !py-2.5">+ Add Shipping Method</a>
    </div>
    <div class="card-luxury overflow-hidden">
        <table class="w-full text-sm text-left">
            <thead class="bg-ivory-soft text-xs uppercase text-ink-muted border-b border-ivory-deep">
                <tr><th class="px-5 py-3">Method</th><th class="px-5 py-3">Cost</th><th class="px-5 py-3">Free Above</th><th class="px-5 py-3">Status</th><th class="px-5 py-3 text-right">Actions</th></tr>
            </thead>
            <tbody class="divide-y divide-ivory-deep/60">
                @foreach ($methods as $m)
                    <tr>
                        <td class="px-5 py-3">
                            <p class="font-semibold text-celestial">{{ $m->name }}</p>
                            <p class="text-xs text-ink-muted">{{ $m->estimated_days }}</p>
                        </td>
                        <td class="px-5 py-3">₹{{ number_format((float) $m->cost, 2) }}</td>
                        <td class="px-5 py-3">{{ $m->free_above_amount ? '₹' . number_format((float) $m->free_above_amount, 0) : '—' }}</td>
                        <td class="px-5 py-3"><x-badge variant="{{ $m->is_active ? 'sage' : 'neutral' }}">{{ $m->is_active ? 'Active' : 'Disabled' }}</x-badge></td>
                        <td class="px-5 py-3 text-right space-x-2">
                            <a href="{{ route('admin.shipping.edit', $m) }}" class="text-xs font-semibold text-celestial hover:underline">Edit</a>
                            <form method="POST" action="{{ route('admin.shipping.destroy', $m) }}" class="inline">@csrf @method('DELETE')<button type="submit" class="text-xs text-red-600 hover:underline">Delete</button></form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <x-pagination :paginator="$methods" />
@endsection
