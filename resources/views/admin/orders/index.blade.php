@extends('layouts.admin')

@section('title', 'Orders — Admin')
@section('page_title', 'Orders Management')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <form method="GET" class="flex flex-wrap items-center gap-2">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Order #, customer, email..." class="input-luxury !w-60 !py-2">
            <select name="status" class="input-luxury !w-44 !py-2">
                <option value="">All Statuses</option>
                @foreach ($statuses as $st)
                    <option value="{{ $st }}" @selected(request('status') === $st)>{{ ucfirst($st) }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn-secondary !py-2 !px-4">Filter</button>
        </form>
        <a href="{{ route('admin.orders.export', request()->query()) }}" class="btn-secondary !py-2">Export CSV</a>
    </div>

    <div class="card-luxury overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-ivory-soft text-xs uppercase text-ink-muted border-b border-ivory-deep">
                    <tr>
                        <th class="px-5 py-3">Order</th>
                        <th class="px-5 py-3">Customer</th>
                        <th class="px-5 py-3">Order Status</th>
                        <th class="px-5 py-3">Payment</th>
                        <th class="px-5 py-3">Total</th>
                        <th class="px-5 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-ivory-deep/60">
                    @forelse ($orders as $order)
                        <tr>
                            <td class="px-5 py-3">
                                <a href="{{ route('admin.orders.show', $order) }}" class="font-semibold text-celestial hover:underline">{{ $order->order_number }}</a>
                                <p class="text-xs text-ink-subtle">{{ $order->created_at->format('d M Y, h:i A') }}</p>
                            </td>
                            <td class="px-5 py-3">
                                <p class="font-medium text-ink">{{ $order->customer_name }}</p>
                                <p class="text-xs text-ink-muted">{{ $order->customer_email }} &bull; {{ $order->is_guest ? 'Guest' : 'Registered' }}</p>
                            </td>
                            <td class="px-5 py-3"><x-badge variant="sage">{{ ucfirst($order->status) }}</x-badge></td>
                            <td class="px-5 py-3">
                                <x-badge variant="{{ $order->payment?->status === 'paid' ? 'celestial' : 'gold' }}">
                                    {{ strtoupper($order->payment?->payment_method ?? 'cod') }}: {{ ucfirst($order->payment?->status ?? 'pending') }}
                                </x-badge>
                            </td>
                            <td class="px-5 py-3 font-semibold text-celestial">₹{{ number_format((float) $order->grand_total, 2) }}</td>
                            <td class="px-5 py-3 text-right space-x-2">
                                <a href="{{ route('admin.orders.show', $order) }}" class="text-xs font-semibold text-celestial hover:underline">Manage</a>
                                <a href="{{ route('admin.orders.invoice', $order) }}" target="_blank" class="text-xs text-champagne-dark hover:underline">Invoice</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-5 py-8 text-center text-ink-muted">No orders found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <x-pagination :paginator="$orders" />
@endsection
