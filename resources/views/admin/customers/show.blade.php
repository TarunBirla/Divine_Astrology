@extends('layouts.admin')

@section('title', $customer->name . ' — Admin')
@section('page_title', 'Customer: ' . $customer->name)

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-4 card-luxury p-6 space-y-2 text-sm">
            <h2 class="font-serif text-xl font-semibold text-celestial">Profile</h2>
            <p><strong>Email:</strong> {{ $customer->email }}</p>
            <p><strong>Phone:</strong> {{ $customer->phone ?: '—' }}</p>
            <p><strong>Joined:</strong> {{ $customer->created_at->format('d M Y') }}</p>
        </div>
        <div class="lg:col-span-8 card-luxury p-6">
            <h2 class="font-serif text-xl font-semibold text-celestial mb-4">Order History</h2>
            @forelse ($customer->orders as $order)
                <a href="{{ route('admin.orders.show', $order) }}" class="flex justify-between items-center py-3 border-b border-ivory-deep/60 text-sm hover:bg-ivory-soft/50 px-2 rounded">
                    <div>
                        <span class="font-semibold text-celestial">{{ $order->order_number }}</span>
                        <span class="text-xs text-ink-muted ml-2">{{ $order->created_at->format('d M Y') }}</span>
                    </div>
                    <span class="font-semibold">₹{{ number_format((float) $order->grand_total, 2) }}</span>
                </a>
            @empty
                <p class="text-sm text-ink-muted">No orders placed yet.</p>
            @endforelse
        </div>
    </div>
@endsection
