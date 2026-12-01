@extends('layouts.admin')

@section('title', 'Reviews — Admin')
@section('page_title', 'Customer Reviews')

@section('content')
    <div class="card-luxury overflow-hidden">
        <table class="w-full text-sm text-left">
            <thead class="bg-ivory-soft text-xs uppercase text-ink-muted border-b border-ivory-deep">
                <tr><th class="px-5 py-3">Product</th><th class="px-5 py-3">Reviewer</th><th class="px-5 py-3">Rating</th><th class="px-5 py-3">Comment</th><th class="px-5 py-3">Status</th><th class="px-5 py-3 text-right">Actions</th></tr>
            </thead>
            <tbody class="divide-y divide-ivory-deep/60">
                @forelse ($reviews as $r)
                    <tr>
                        <td class="px-5 py-3 font-medium text-celestial">{{ $r->product?->name }}</td>
                        <td class="px-5 py-3 text-xs">{{ $r->reviewer_name }}</td>
                        <td class="px-5 py-3 font-semibold text-champagne-dark">{{ $r->rating }}/5</td>
                        <td class="px-5 py-3 text-xs text-ink-muted max-w-xs">{{ $r->comment }}</td>
                        <td class="px-5 py-3"><x-badge variant="{{ $r->is_approved ? 'sage' : 'gold' }}">{{ $r->is_approved ? 'Approved' : 'Pending' }}</x-badge></td>
                        <td class="px-5 py-3 text-right space-x-2">
                            @if (!$r->is_approved)
                                <form method="POST" action="{{ route('admin.reviews.approve', $r) }}" class="inline">@csrf<button type="submit" class="text-xs font-semibold text-celestial hover:underline">Approve</button></form>
                            @else
                                <form method="POST" action="{{ route('admin.reviews.reject', $r) }}" class="inline">@csrf<button type="submit" class="text-xs text-ink-muted hover:underline">Hide</button></form>
                            @endif
                            <form method="POST" action="{{ route('admin.reviews.destroy', $r) }}" class="inline">@csrf @method('DELETE')<button type="submit" class="text-xs text-red-600 hover:underline">Delete</button></form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-5 py-8 text-center text-ink-muted">No reviews submitted yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <x-pagination :paginator="$reviews" />
@endsection
