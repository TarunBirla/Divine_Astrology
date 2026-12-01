@extends('layouts.admin')

@section('title', 'Enquiries — Admin')
@section('page_title', 'Contact & Bulk Gifting Enquiries')

@section('content')
    <div class="mb-6 flex flex-wrap gap-2">
        <form method="GET" class="flex gap-2">
            <select name="type" class="input-luxury !w-44 !py-2">
                <option value="">All Types</option>
                <option value="contact" @selected(request('type') === 'contact')>Contact</option>
                <option value="booking" @selected(request('type') === 'booking')>Appointment Booking</option>
                <option value="bulk_gifting" @selected(request('type') === 'bulk_gifting')>Bulk Gifting</option>
            </select>
            <select name="status" class="input-luxury !w-40 !py-2">
                <option value="">All Statuses</option>
                <option value="new" @selected(request('status') === 'new')>New</option>
                <option value="in_review" @selected(request('status') === 'in_review')>In Review</option>
                <option value="resolved" @selected(request('status') === 'resolved')>Resolved</option>
            </select>
            <button type="submit" class="btn-secondary !py-2 !px-4">Filter</button>
        </form>
    </div>

    <div class="space-y-4">
        @forelse ($enquiries as $eq)
            <div class="card-luxury p-6 grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                <div class="lg:col-span-7 space-y-2 text-sm">
                    <div class="flex items-center gap-2">
                        <x-badge variant="gold">{{ strtoupper(str_replace('_', ' ', $eq->type)) }}</x-badge>
                        <x-badge variant="{{ $eq->status === 'resolved' ? 'sage' : 'celestial' }}">{{ ucfirst(str_replace('_', ' ', $eq->status)) }}</x-badge>
                        <span class="text-xs text-ink-subtle">{{ $eq->created_at->format('d M Y, h:i A') }}</span>
                    </div>
                    <h3 class="font-serif text-xl font-semibold text-celestial">{{ $eq->name }} @if($eq->company_name) ({{ $eq->company_name }}) @endif</h3>
                    <p class="text-xs text-ink-muted">{{ $eq->email }} &bull; {{ $eq->phone }} @if($eq->quantity) &bull; Qty: {{ $eq->quantity }} @endif @if($eq->budget) &bull; Budget: {{ $eq->budget }} @endif</p>
                    <p class="text-sm text-ink">{{ $eq->message }}</p>
                </div>
                <form method="POST" action="{{ route('admin.enquiries.update', $eq) }}" class="lg:col-span-5 space-y-3">
                    @csrf @method('PATCH')
                    <select name="status" class="input-luxury !py-2">
                        <option value="new" @selected($eq->status === 'new')>New</option>
                        <option value="in_review" @selected($eq->status === 'in_review')>In Review</option>
                        <option value="resolved" @selected($eq->status === 'resolved')>Resolved</option>
                    </select>
                    <textarea name="admin_notes" rows="2" placeholder="Internal notes..." class="input-luxury !py-2">{{ $eq->admin_notes }}</textarea>
                    <button type="submit" class="btn-secondary !py-2 text-xs">Update Enquiry</button>
                </form>
            </div>
        @empty
            <x-empty-state icon="mail" title="No enquiries yet" message="Customer contact and corporate bulk gifting enquiries will appear here." />
        @endforelse
    </div>
    <x-pagination :paginator="$enquiries" />
@endsection
