@extends('layouts.admin')

@section('title', 'Reviews — Admin')
@section('page_title', 'Customer Reviews')

@section('content')
    <x-admin-filter-bar
        placeholder="Search product, reviewer, comment..."
        :statusOptions="['approved' => 'Approved', 'pending' => 'Pending']"
    />
    <div class="card-luxury overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-ivory-soft text-xs uppercase text-ink-muted border-b border-ivory-deep">
                <tr><th class="px-5 py-3">Product</th><th class="px-5 py-3">Reviewer</th><th class="px-5 py-3">Rating</th><th class="px-5 py-3">Comment</th><th class="px-5 py-3">Status</th><th class="px-5 py-3 text-right">Actions</th></tr>
            </thead>
            <tbody class="divide-y divide-ivory-deep/60">
                @forelse ($reviews as $r)
                    @php
                        $reviewPreview = json_encode([
                            'title' => $r->product?->name ?? 'Product Review',
                            'subtitle' => 'By ' . $r->reviewer_name . ' • Rating ' . $r->rating . '/5',
                            'badge' => $r->is_approved ? 'Approved' : 'Pending Moderation',
                            'fields' => [
                                ['label' => 'Reviewer', 'value' => $r->reviewer_name],
                                ['label' => 'Rating', 'value' => $r->rating . ' / 5'],
                            ],
                            'body' => $r->comment,
                        ]);
                    @endphp
                    <tr>
                        <td class="px-5 py-3 font-medium text-celestial">{{ $r->product?->name }}</td>
                        <td class="px-5 py-3 text-xs">{{ $r->reviewer_name }}</td>
                        <td class="px-5 py-3 font-semibold text-champagne-dark">{{ $r->rating }}/5</td>
                        <td class="px-5 py-3 text-xs text-ink-muted max-w-xs">{{ $r->comment }}</td>
                        <td class="px-5 py-3"><x-badge variant="{{ $r->is_approved ? 'sage' : 'gold' }}">{{ $r->is_approved ? 'Approved' : 'Pending' }}</x-badge></td>
                        <td class="px-5 py-3 text-right whitespace-nowrap">
                            <x-admin-actions
                                viewOnclick="window.openAdminQuickView({{ $reviewPreview }})"
                                viewTitle="Read Full Review"
                                :deleteUrl="route('admin.reviews.destroy', $r)"
                                confirmText="Delete this review?"
                            >
                                @if (!$r->is_approved)
                                    <form method="POST" action="{{ route('admin.reviews.approve', $r) }}" class="inline-flex">
                                        @csrf
                                        <button type="submit" title="Approve Review" aria-label="Approve Review" class="admin-icon-btn !text-emerald-700">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                                        </button>
                                    </form>
                                @else
                                    <form method="POST" action="{{ route('admin.reviews.reject', $r) }}" class="inline-flex">
                                        @csrf
                                        <button type="submit" title="Hide Review" aria-label="Hide Review" class="admin-icon-btn !text-amber-700">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10.733 5.076a10.744 10.744 0 0 1 11.205 6.575 1 1 0 0 1 0 .696 10.747 10.747 0 0 1-1.444 2.49"/><path d="M14.084 14.158a3 3 0 0 1-4.242-4.242"/><path d="M17.479 17.499a10.75 10.75 0 0 1-15.417-5.151 1 1 0 0 1 0-.696 10.75 10.75 0 0 1 4.446-5.143"/><path d="m2 2 20 20"/></svg>
                                        </button>
                                    </form>
                                @endif
                            </x-admin-actions>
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
