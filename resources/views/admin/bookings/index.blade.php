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
            <a href="{{ route('admin.bookings.index', ['status' => 'in_review']) }}" class="rounded-full px-3.5 py-1.5 font-semibold {{ request('status') === 'in_review' ? 'bg-celestial text-white' : 'bg-white border border-ivory-deep text-ink-muted hover:text-celestial' }}">
                In Review ({{ $counts['in_review'] }})
            </a>
            <a href="{{ route('admin.bookings.index', ['status' => 'resolved']) }}" class="rounded-full px-3.5 py-1.5 font-semibold {{ request('status') === 'resolved' ? 'bg-celestial text-white' : 'bg-white border border-ivory-deep text-ink-muted hover:text-celestial' }}">
                Confirmed ({{ $counts['resolved'] }})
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

    <div class="space-y-4">
        @forelse ($bookings as $booking)
            <div class="card-luxury p-6 grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                <div class="lg:col-span-7 space-y-2.5 text-sm">
                    <div class="flex flex-wrap items-center gap-2">
                        <x-badge variant="gold">{{ $booking->resolved_practice ?? 'Consultation' }}</x-badge>
                        <x-badge variant="{{ $booking->status === 'resolved' ? 'sage' : ($booking->status === 'in_review' ? 'gold' : 'celestial') }}">
                            {{ $booking->status === 'resolved' ? 'Confirmed / Resolved' : ucfirst(str_replace('_', ' ', $booking->status)) }}
                        </x-badge>
                        <span class="text-xs text-ink-subtle">Requested {{ $booking->created_at->format('d M Y, h:i A') }}</span>
                    </div>

                    <h3 class="font-serif text-2xl font-semibold text-celestial">{{ $booking->name }}</h3>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 rounded-xl bg-ivory-soft/70 border border-ivory-deep p-3 text-xs">
                        <div>
                            <span class="block text-[10px] uppercase tracking-wider text-ink-subtle font-semibold">Contact</span>
                            <span class="font-medium text-ink">{{ $booking->phone ?: 'N/A' }}</span>
                            <span class="block text-ink-muted truncate">{{ $booking->email }}</span>
                        </div>
                        <div>
                            <span class="block text-[10px] uppercase tracking-wider text-ink-subtle font-semibold">Preferred Date</span>
                            <span class="font-semibold text-celestial">{{ $booking->resolved_date ?? 'Flexible' }}</span>
                        </div>
                        <div>
                            <span class="block text-[10px] uppercase tracking-wider text-ink-subtle font-semibold">Time Preference (IST)</span>
                            <span class="font-semibold text-ink">{{ $booking->resolved_time ?? 'Flexible' }}</span>
                        </div>
                    </div>

                    @if ($booking->resolved_notes)
                        <div class="text-sm text-ink leading-relaxed bg-white border border-ivory-deep/70 rounded-xl p-3">
                            <span class="block text-[10px] uppercase tracking-wider text-ink-subtle font-semibold mb-1">Client Notes</span>
                            {{ $booking->resolved_notes }}
                        </div>
                    @endif
                </div>

                <form method="POST" action="{{ route('admin.bookings.update', $booking) }}" class="lg:col-span-5 space-y-3 bg-ivory-soft/40 p-4 rounded-xl border border-ivory-deep/70">
                    @csrf
                    @method('PATCH')
                    <div>
                        <label class="block text-[11px] font-semibold uppercase tracking-wider text-ink-muted mb-1">Appointment Status</label>
                        <select name="status" class="input-luxury !py-2">
                            <option value="new" @selected($booking->status === 'new')>New Request</option>
                            <option value="in_review" @selected($booking->status === 'in_review')>In Review / Contacted</option>
                            <option value="resolved" @selected($booking->status === 'resolved')>Confirmed / Completed</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold uppercase tracking-wider text-ink-muted mb-1">Admin Notes / Session Link</label>
                        <textarea name="admin_notes" rows="3" placeholder="Confirmed time slot, video link, or follow-up notes..." class="input-luxury !py-2">{{ $booking->admin_notes }}</textarea>
                    </div>
                    <button type="submit" class="btn-primary !py-2 text-xs">Save Booking Update</button>
                </form>
            </div>
        @empty
            <x-empty-state icon="sparkles" title="No consultation bookings yet" message="Appointment requests submitted from /book will appear here automatically." />
        @endforelse
    </div>

    <x-pagination :paginator="$bookings" />
@endsection
