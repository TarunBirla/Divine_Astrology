@extends('layouts.app')

@section('title', 'Address Book — Divine Astrology')

@section('content')
    <div class="bg-ivory-soft border-b border-ivory-deep py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-breadcrumb :items="[['label' => 'My Account', 'url' => route('account.dashboard')], ['label' => 'Address Book']]" />
            <h1 class="mt-4 font-serif text-4xl font-semibold text-celestial">Address Book</h1>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <div class="lg:col-span-3">@include('pages.account.partials.nav')</div>

            <div class="lg:col-span-9 space-y-8">
                @if ($addresses->isNotEmpty())
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @foreach ($addresses as $addr)
                            <div class="card-luxury p-5 flex flex-col justify-between gap-4">
                                <div>
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="font-semibold text-sm text-celestial">{{ $addr->label ?: 'Saved Address' }}</span>
                                        @if ($addr->is_default)
                                            <x-badge variant="gold">Default</x-badge>
                                        @endif
                                    </div>
                                    <p class="mt-2 text-sm text-ink">{{ $addr->full_name }} &bull; {{ $addr->phone }}</p>
                                    <p class="mt-1 text-xs text-ink-muted">{{ $addr->address_line_1 }}, {{ $addr->city }}, {{ $addr->state }} - {{ $addr->postal_code }}, {{ $addr->country }}</p>
                                </div>
                                <div class="flex items-center gap-3 pt-3 border-t border-ivory-deep text-xs">
                                    @if (!$addr->is_default)
                                        <form method="POST" action="{{ route('account.addresses.default', $addr->id) }}">
                                            @csrf
                                            <button type="submit" class="font-semibold text-celestial hover:underline">Set Default</button>
                                        </form>
                                    @endif
                                    <form method="POST" action="{{ route('account.addresses.destroy', $addr->id) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:underline">Delete</button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif

                <div class="rounded-2xl border border-ivory-deep bg-white p-6 shadow-card">
                    <h2 class="font-serif text-2xl font-semibold text-celestial mb-4">Add New Address</h2>
                    <form method="POST" action="{{ route('account.addresses.store') }}" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @csrf
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Label (Home / Office)</label>
                            <input type="text" name="label" class="input-luxury">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Full Name *</label>
                            <input type="text" name="full_name" required class="input-luxury">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Phone *</label>
                            <input type="text" name="phone" required class="input-luxury">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Address Line 1 *</label>
                            <input type="text" name="address_line_1" required class="input-luxury">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">City *</label>
                            <input type="text" name="city" required class="input-luxury">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">State *</label>
                            <input type="text" name="state" required class="input-luxury">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">PIN Code *</label>
                            <input type="text" name="postal_code" required class="input-luxury">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Country *</label>
                            <input type="text" name="country" value="India" required class="input-luxury">
                        </div>
                        <div class="sm:col-span-2">
                            <button type="submit" class="btn-primary !py-2.5">Save Address</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
