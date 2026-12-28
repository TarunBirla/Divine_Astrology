@extends('layouts.admin')

@section('title', 'Consultation Bookings — Admin')
@section('page_title', 'Consultation Bookings (/book)')

@section('content')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <div class="flex flex-wrap gap-2 text-xs">
            <a href="{{ route('admin.bookings.index') }}" class="rounded-full px-3.5 py-1.5 font-semibold {{ !request('status') ? 'bg-celestial text-white' : 'bg-white border border-ivory-deep text-ink-muted hover:text-celestial' }}">
                All ({{ $counts['all'] }})
            </a>
            <a href="{{ route('admin.bookings.index', ['status' => 'new']) }}" class="rounded-full px-3.5 py-1.5 font-semibold {{ request('status') === 'new' ? 'bg-celestial text-white' : 'bg-white border border-ivory-deep text-ink-muted hover:text-celestial' }}">
                New ({{ $counts['new'] }})
            </a>
            <a href="{{ route('admin.bookings.index', ['status' => 'confirmed']) }}" class="rounded-full px-3.5 py-1.5 font-semibold {{ request('status') === 'confirmed' ? 'bg-celestial text-white' : 'bg-white border border-ivory-deep text-ink-muted hover:text-celestial' }}">
                Confirmed ({{ $counts['confirmed'] ?? 0 }})
            </a>
            <a href="{{ route('admin.bookings.index', ['status' => 'in_review']) }}" class="rounded-full px-3.5 py-1.5 font-semibold {{ request('status') === 'in_review' ? 'bg-celestial text-white' : 'bg-white border border-ivory-deep text-ink-muted hover:text-celestial' }}">
                In Review ({{ $counts['in_review'] }})
            </a>
            <a href="{{ route('admin.bookings.index', ['status' => 'resolved']) }}" class="rounded-full px-3.5 py-1.5 font-semibold {{ request('status') === 'resolved' ? 'bg-celestial text-white' : 'bg-white border border-ivory-deep text-ink-muted hover:text-celestial' }}">
                Completed ({{ $counts['resolved'] }})
            </a>
        </div>

        <form method="GET" class="flex flex-wrap items-center gap-2">
            @if (request('status'))
                <input type="hidden" name="status" value="{{ request('status') }}">
            @endif
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Search client, phone, practice..." class="input-luxury !w-60 !py-2">
            <button type="submit" class="btn-secondary !py-2 !px-4 text-xs">Search</button>
        </form>
    </div>

    <div class="card-luxury overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-ivory-soft text-xs uppercase text-ink-muted border-b border-ivory-deep">
                <tr>
                    <th class="px-5 py-3">Client</th>
                    <th class="px-5 py-3">Practice</th>
                    <th class="px-5 py-3">Preferred Schedule</th>
                    <th class="px-5 py-3">Update Status &amp; Notes</th>
                    <th class="px-5 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-ivory-deep/60">
                @forelse ($bookings as $booking)
                    @php
                        $bookingPreview = [
                            'title' => $booking->name,
                            'subtitle' => ($booking->resolved_practice ?? 'Consultation') . ' • Requested ' . $booking->created_at->format('d M Y, h:i A'),
                            'badge' => $booking->status === 'resolved' ? 'Confirmed / Resolved' : ucfirst(str_replace('_', ' ', $booking->status)),
                            'fields' => [
                                ['label' => 'Phone', 'value' => $booking->phone ?: 'N/A'],
                                ['label' => 'Email', 'value' => $booking->email],
                                ['label' => 'Preferred Date', 'value' => $booking->resolved_date ?? 'Flexible'],
                                ['label' => 'Time Preference (IST)', 'value' => $booking->resolved_time ?? 'Flexible'],
                                ['label' => 'Fee & Payment', 'value' => '₹' . number_format((float) ($booking->consultation_price ?? 1100), 0) . ' • ' . ucfirst($booking->payment_status ?: 'pending')],
                                ['label' => 'Payment Reference', 'value' => $booking->payment_reference ?: '—'],
                            ],
                            'body' => collect([
                                $booking->resolved_notes ? "Client Notes:\n" . $booking->resolved_notes : null,
                                $booking->admin_notes ? "Admin Notes / Session Link:\n" . $booking->admin_notes : null,
                            ])->filter()->implode("\n\n"),
                        ];
                    @endphp
                    <tr class="align-top">
                        <td class="px-5 py-3.5">
                            <p class="font-semibold text-celestial">{{ $booking->name }}</p>
                            <p class="text-xs text-ink-muted">{{ $booking->phone ?: 'N/A' }} &bull; {{ $booking->email }}</p>
                            @if ($booking->resolved_notes)
                                <p class="text-[11px] text-ink-subtle mt-1 line-clamp-1">{{ $booking->resolved_notes }}</p>
                            @endif
                        </td>
                        <td class="px-5 py-3.5 whitespace-nowrap">
                            <x-badge variant="gold">{{ $booking->resolved_practice ?? 'Consultation' }}</x-badge>
                            <div class="mt-1.5 flex flex-wrap gap-1.5">
                                <x-badge variant="{{ $booking->status === 'resolved' ? 'sage' : ($booking->status === 'in_review' ? 'gold' : 'celestial') }}">
                                    {{ $booking->status === 'resolved' ? 'Confirmed / Resolved' : ucfirst(str_replace('_', ' ', $booking->status)) }}
                                </x-badge>
                                @if ($booking->payment_status === 'paid')
                                    <x-badge variant="sage">Paid ₹{{ number_format((float) ($booking->consultation_price ?? 1100), 0) }}</x-badge>
                                @endif
                            </div>
                            @if ($booking->payment_reference)
                                <p class="mt-1 text-[10px] font-mono text-ink-muted">{{ $booking->payment_reference }}</p>
                            @endif
                        </td>
                        <td class="px-5 py-3.5 text-xs whitespace-nowrap">
                            <span class="font-semibold text-celestial block">{{ $booking->resolved_date ?? 'Flexible' }}</span>
                            <span class="text-ink-muted">{{ $booking->resolved_time ?? 'Flexible' }} IST</span>
                        </td>
                        <td class="px-5 py-3.5 min-w-[260px]">
                            <form method="POST" action="{{ route('admin.bookings.update', $booking) }}" class="space-y-1.5">
                                @csrf
                                @method('PATCH')
                                <div class="flex items-center gap-2">
                                    <select name="status" class="input-luxury !py-1.5 text-xs flex-1">
                                        <option value="new" @selected($booking->status === 'new')>New Request</option>
                                        <option value="confirmed" @selected($booking->status === 'confirmed')>Confirmed Slot</option>
                                        <option value="in_review" @selected($booking->status === 'in_review')>In Review / Contacted</option>
                                        <option value="resolved" @selected($booking->status === 'resolved')>Completed / Resolved</option>
                                    </select>
                                    <button type="submit" class="btn-secondary !py-1.5 !px-3 text-xs shrink-0">Save</button>
                                </div>
                                <input type="text" name="admin_notes" value="{{ $booking->admin_notes }}" placeholder="Admin note / session link..." class="input-luxury !py-1.5 text-xs">
                            </form>
                        </td>
                        <td class="px-5 py-3.5 text-right whitespace-nowrap">
                            <x-admin-actions
                                :viewData="$bookingPreview"
                                viewTitle="View Full Booking"
                            />
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-5 py-10 text-center text-sm text-ink-muted">No consultation bookings yet. Appointment requests submitted from /book will appear here automatically.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <x-pagination :paginator="$bookings" />
@endsection
