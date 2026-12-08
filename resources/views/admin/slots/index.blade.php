@extends('layouts.admin')

@section('title', 'Consultation Slots — Admin')
@section('page_title', 'Consultation Slots (40 Min • ₹1,100 & 10 Min • ₹250)')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 mb-6">
        {{-- Add Single Date Slot --}}
        <div class="lg:col-span-6 card-luxury p-5">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                <h2 class="font-serif text-xl font-semibold text-celestial">Add Date-Wise Slot</h2>
                <div class="flex flex-wrap gap-1.5 text-[11px]">
                    <button type="button" onclick="this.closest('form, .card-luxury').querySelector('input[name=duration_minutes]').value=40; this.closest('form, .card-luxury').querySelector('input[name=price]').value=1100;" class="px-2.5 py-1 rounded-full bg-ivory-soft border border-[#E6DCEB] font-semibold text-[#5B3A62] hover:border-[#C8A46B]">40m • ₹1,100</button>
                    <button type="button" onclick="this.closest('form, .card-luxury').querySelector('input[name=duration_minutes]').value=10; this.closest('form, .card-luxury').querySelector('input[name=price]').value=250;" class="px-2.5 py-1 rounded-full bg-ivory-soft border border-[#E6DCEB] font-semibold text-[#5B3A62] hover:border-[#C8A46B]">10m Crystal • ₹250</button>
                </div>
            </div>
            <form method="POST" action="{{ route('admin.slots.store') }}" class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                @csrf
                <div>
                    <label class="block text-[11px] font-semibold uppercase text-ink-muted mb-1">Date *</label>
                    <input type="date" name="slot_date" value="{{ now()->format('Y-m-d') }}" required class="input-luxury !py-2">
                </div>
                <div>
                    <label class="block text-[11px] font-semibold uppercase text-ink-muted mb-1">Start Time *</label>
                    <input type="text" name="start_time" placeholder="e.g. 11:00 AM" required class="input-luxury !py-2">
                </div>
                <div>
                    <label class="block text-[11px] font-semibold uppercase text-ink-muted mb-1">Duration (Min)</label>
                    <input type="number" name="duration_minutes" value="40" min="5" max="240" class="input-luxury !py-2">
                </div>
                <div>
                    <label class="block text-[11px] font-semibold uppercase text-ink-muted mb-1">Fee (₹) *</label>
                    <input type="number" step="0.01" name="price" value="1100" required class="input-luxury !py-2">
                </div>
                <div class="sm:col-span-2 pt-1">
                    <button type="submit" class="btn-primary !py-2 !px-5 text-xs">+ Add Slot</button>
                </div>
            </form>
        </div>

        {{-- Bulk Generate Standard 40-Min / 10-Min Slots --}}
        <div class="lg:col-span-6 card-luxury p-5">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                <h2 class="font-serif text-xl font-semibold text-celestial">Quick Generate Day Schedule</h2>
                <div class="flex flex-wrap gap-1.5 text-[11px]">
                    <button type="button" onclick="this.closest('.card-luxury').querySelector('input[name=duration_minutes]').value=40; this.closest('.card-luxury').querySelector('input[name=price]').value=1100;" class="px-2.5 py-1 rounded-full bg-ivory-soft border border-[#E6DCEB] font-semibold text-[#5B3A62] hover:border-[#C8A46B]">40m • ₹1,100</button>
                    <button type="button" onclick="this.closest('.card-luxury').querySelector('input[name=duration_minutes]').value=10; this.closest('.card-luxury').querySelector('input[name=price]').value=250;" class="px-2.5 py-1 rounded-full bg-ivory-soft border border-[#E6DCEB] font-semibold text-[#5B3A62] hover:border-[#C8A46B]">10m Crystal • ₹250</button>
                </div>
            </div>
            <p class="text-xs text-ink-muted mb-3">Creates 7 standard 40-minute slots (₹1,100) or 10-minute Crystal Consultation slots (₹250) from 10 AM – 6:30 PM.</p>
            <form method="POST" action="{{ route('admin.slots.bulk') }}" class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                @csrf
                <div>
                    <label class="block text-[11px] font-semibold uppercase text-ink-muted mb-1">From Date *</label>
                    <input type="date" name="from_date" value="{{ now()->format('Y-m-d') }}" required class="input-luxury !py-2">
                </div>
                <div>
                    <label class="block text-[11px] font-semibold uppercase text-ink-muted mb-1">To Date</label>
                    <input type="date" name="to_date" value="{{ now()->addDays(6)->format('Y-m-d') }}" class="input-luxury !py-2">
                </div>
                <div>
                    <label class="block text-[11px] font-semibold uppercase text-ink-muted mb-1">Duration (Min)</label>
                    <input type="number" name="duration_minutes" value="40" min="5" max="240" class="input-luxury !py-2">
                </div>
                <div>
                    <label class="block text-[11px] font-semibold uppercase text-ink-muted mb-1">Fee (₹) *</label>
                    <input type="number" step="0.01" name="price" value="1100" required class="input-luxury !py-2">
                </div>
                <div class="sm:col-span-2 pt-1">
                    <button type="submit" class="btn-secondary !py-2 !px-5 text-xs">Generate Slots</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Search & Filter --}}
    <div class="flex flex-wrap items-center justify-between gap-4 mb-5">
        <form method="GET" class="flex flex-wrap items-center gap-2">
            <input type="date" name="date" value="{{ request('date') }}" class="input-luxury !w-40 !py-2 text-xs">
            <select name="status" class="input-luxury !w-36 !py-2 text-xs">
                <option value="">All Status</option>
                <option value="available" @selected(request('status') === 'available')>Available</option>
                <option value="booked" @selected(request('status') === 'booked')>Booked</option>
                <option value="hidden" @selected(request('status') === 'hidden')>Hidden</option>
            </select>
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Search time or client..." class="input-luxury !w-52 !py-2 text-xs">
            <button type="submit" class="btn-secondary !py-2 !px-4 text-xs">Filter</button>
            @if (request()->hasAny(['date', 'status', 'q']))
                <a href="{{ route('admin.slots.index') }}" class="text-xs text-ink-muted hover:text-celestial underline">Reset</a>
            @endif
        </form>
    </div>

    {{-- Slots Table --}}
    <div class="card-luxury overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-ivory-soft text-xs uppercase text-ink-muted border-b border-ivory-deep">
                <tr>
                    <th class="px-5 py-3">Date</th>
                    <th class="px-5 py-3">Time Slot</th>
                    <th class="px-5 py-3">Fee &amp; Duration</th>
                    <th class="px-5 py-3">Status</th>
                    <th class="px-5 py-3">Booked Client</th>
                    <th class="px-5 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-ivory-deep/60">
                @forelse ($slots as $slot)
                    @php
                        $slotPreview = json_encode([
                            'title' => $slot->slot_date->format('d M Y') . ' • ' . $slot->start_time,
                            'subtitle' => $slot->time_range,
                            'badge' => $slot->is_booked ? 'Booked' : ($slot->is_active ? 'Available' : 'Hidden'),
                            'fields' => [
                                ['label' => 'Duration', 'value' => $slot->duration_minutes . ' minutes'],
                                ['label' => 'Consultation Fee', 'value' => '₹' . number_format((float) $slot->price, 2)],
                                ['label' => 'Booked Client', 'value' => $slot->booking?->name ?? 'Open Slot'],
                                ['label' => 'Client Contact', 'value' => $slot->booking ? ($slot->booking->phone . ' • ' . $slot->booking->email) : '—'],
                            ],
                        ]);
                    @endphp
                    <tr>
                        <td class="px-5 py-3 font-medium text-celestial whitespace-nowrap">{{ $slot->slot_date->format('d M Y (D)') }}</td>
                        <td class="px-5 py-3">
                            <span class="font-semibold text-ink block">{{ $slot->start_time }}</span>
                            <span class="text-xs text-ink-muted">{{ $slot->time_range }}</span>
                        </td>
                        <td class="px-5 py-3">
                            <form method="POST" action="{{ route('admin.slots.update', $slot) }}" class="flex flex-wrap items-center gap-1.5">
                                @csrf @method('PATCH')
                                <input type="number" step="1" name="price" value="{{ (int) $slot->price }}" class="input-luxury !w-20 !py-1 text-xs">
                                <input type="number" name="duration_minutes" value="{{ $slot->duration_minutes }}" class="input-luxury !w-16 !py-1 text-xs">
                                <label class="inline-flex items-center gap-1 text-[11px] text-ink-muted">
                                    <input type="checkbox" name="is_active" value="1" @checked($slot->is_active)> Active
                                </label>
                                <label class="inline-flex items-center gap-1 text-[11px] text-ink-muted">
                                    <input type="checkbox" name="is_booked" value="1" @checked($slot->is_booked)> Booked
                                </label>
                                <button type="submit" class="btn-secondary !py-1 !px-2.5 text-[11px]">Save</button>
                            </form>
                        </td>
                        <td class="px-5 py-3 whitespace-nowrap">
                            @if ($slot->is_booked)
                                <x-badge variant="danger">Booked</x-badge>
                            @elseif ($slot->is_active)
                                <x-badge variant="sage">Available</x-badge>
                            @else
                                <x-badge variant="neutral">Hidden</x-badge>
                            @endif
                        </td>
                        <td class="px-5 py-3 text-xs">
                            @if ($slot->booking)
                                <span class="font-semibold text-celestial block">{{ $slot->booking->name }}</span>
                                <span class="text-ink-muted">{{ $slot->booking->phone }}</span>
                            @else
                                <span class="text-ink-subtle">—</span>
                            @endif
                        </td>
                        <td class="px-5 py-3 text-right whitespace-nowrap">
                            <x-admin-actions
                                viewOnclick="window.openAdminQuickView({{ $slotPreview }})"
                                viewTitle="View Slot Details"
                                :deleteUrl="!$slot->is_booked ? route('admin.slots.destroy', $slot) : null"
                                confirmText="Delete this slot?"
                            />
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-5 py-10 text-center text-sm text-ink-muted">No consultation slots found. Add one above or click Generate Slots.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <x-pagination :paginator="$slots" />
@endsection
