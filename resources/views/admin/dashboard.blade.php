@extends('layouts.admin')

@section('title', 'Admin Dashboard — Divine Astrology')
@section('page_title', 'Executive Overview')

@section('content')
    @php $symbol = config('divine.currency_symbol', '₹'); @endphp

    {{-- Top KPI Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <div class="card-luxury p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-ink-muted">Verified Revenue</p>
            <p class="mt-2 font-serif text-3xl font-semibold text-celestial">{{ $symbol }}{{ number_format($verifiedRevenue, 2) }}</p>
            <p class="mt-1 text-xs text-ink-subtle">{{ $pendingPaymentsCount }} payment(s) awaiting verification</p>
        </div>
        <div class="card-luxury p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-ink-muted">Total Orders</p>
            <p class="mt-2 font-serif text-3xl font-semibold text-celestial">{{ $totalOrders }}</p>
            <p class="mt-1 text-xs text-ink-subtle">{{ $pendingOrders }} pending &bull; {{ $completedOrders }} delivered</p>
        </div>
        <div class="card-luxury p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-ink-muted">Customers</p>
            <p class="mt-2 font-serif text-3xl font-semibold text-celestial">{{ $totalCustomers }}</p>
            <p class="mt-1 text-xs text-ink-subtle">Registered customer accounts</p>
        </div>
        <div class="card-luxury p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-ink-muted">Catalog Size</p>
            <p class="mt-2 font-serif text-3xl font-semibold text-celestial">{{ $totalProducts }}</p>
            <p class="mt-1 text-xs text-ink-subtle">{{ $lowStockProducts->count() }} low stock alert(s)</p>
        </div>
    </div>

    <div class="mt-8 grid grid-cols-1 lg:grid-cols-12 gap-6">
        {{-- 7-Day Order Volume Chart --}}
        <div class="lg:col-span-7 card-luxury p-6">
            <div class="flex items-center justify-between mb-6">
                <h2 class="font-serif text-2xl font-semibold text-celestial">7-Day Order Volume</h2>
                <a href="{{ route('admin.reports.index') }}" class="text-xs font-semibold text-champagne-dark hover:text-celestial">Full Reports &rarr;</a>
            </div>
            @php $maxDay = max(1, (float) $salesSeries->max('amount')); @endphp
            <div class="grid grid-cols-7 gap-3 items-end h-44 pt-4">
                @foreach ($salesSeries as $point)
                    @php $height = max(6, round(($point['amount'] / $maxDay) * 100)); @endphp
                    <div class="flex flex-col items-center justify-end h-full gap-2">
                        <span class="text-[10px] text-ink-muted">{{ $symbol }}{{ number_format($point['amount'], 0) }}</span>
                        <div class="w-full max-w-[36px] rounded-t-lg bg-celestial/85 transition-all" style="height: {{ $height }}%"></div>
                        <span class="text-[11px] font-medium text-ink-subtle">{{ $point['label'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Low Stock Alerts --}}
        <div class="lg:col-span-5 card-luxury p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="font-serif text-2xl font-semibold text-celestial">Low Stock Alerts</h2>
                <a href="{{ route('admin.inventory.index') }}" class="text-xs font-semibold text-champagne-dark hover:text-celestial">Manage &rarr;</a>
            </div>
            @if ($lowStockProducts->isNotEmpty())
                <div class="space-y-3">
                    @foreach ($lowStockProducts as $item)
                        <div class="flex items-center justify-between rounded-xl border border-ivory-deep p-3 text-sm">
                            <div>
                                <a href="{{ route('admin.products.edit', $item) }}" class="font-medium text-celestial hover:underline">{{ $item->name }}</a>
                                <p class="text-xs text-ink-subtle">SKU: {{ $item->sku }}</p>
                            </div>
                            <x-badge variant="danger">{{ $item->stock_quantity }} left</x-badge>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-sm text-ink-muted">All products are comfortably stocked.</p>
            @endif
        </div>
    </div>

    <div class="mt-8 grid grid-cols-1 lg:grid-cols-12 gap-6">
        {{-- Recent Orders --}}
        <div class="lg:col-span-8 card-luxury p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="font-serif text-2xl font-semibold text-celestial">Recent Orders</h2>
                <a href="{{ route('admin.orders.index') }}" class="text-xs font-semibold text-champagne-dark hover:text-celestial">View All &rarr;</a>
            </div>
            @if ($recentOrders->isNotEmpty())
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="text-xs uppercase text-ink-muted border-b border-ivory-deep">
                            <tr>
                                <th class="py-2.5">Order</th>
                                <th class="py-2.5">Customer</th>
                                <th class="py-2.5">Status</th>
                                <th class="py-2.5">Payment</th>
                                <th class="py-2.5 text-right">Total</th>
                                <th class="py-2.5 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-ivory-deep/60">
                            @foreach ($recentOrders as $order)
                                <tr>
                                    <td class="py-3 font-medium text-celestial">
                                        <a href="{{ route('admin.orders.show', $order) }}" class="hover:underline">{{ $order->order_number }}</a>
                                    </td>
                                    <td class="py-3 text-ink-muted">{{ $order->customer_name }}</td>
                                    <td class="py-3"><x-badge variant="sage">{{ ucfirst($order->status) }}</x-badge></td>
                                    <td class="py-3"><x-badge variant="{{ $order->payment?->status === 'paid' ? 'celestial' : 'gold' }}">{{ ucfirst($order->payment?->status ?? 'pending') }}</x-badge></td>
                                    <td class="py-3 text-right font-semibold">{{ $symbol }}{{ number_format((float) $order->grand_total, 2) }}</td>
                                    <td class="py-3 text-right whitespace-nowrap">
                                        <x-admin-actions :viewUrl="route('admin.orders.show', $order)" viewTitle="View Order" />
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-sm text-ink-muted">No orders placed yet.</p>
            @endif
        </div>

        {{-- Top Selling Products --}}
        <div class="lg:col-span-4 card-luxury p-6">
            <h2 class="font-serif text-2xl font-semibold text-celestial mb-4">Top Products</h2>
            <div class="space-y-3">
                @foreach ($topProducts as $tp)
                    <div class="flex items-center justify-between text-sm py-2 border-b border-ivory-deep/60 last:border-0">
                        <span class="font-medium text-celestial truncate pr-3">{{ $tp->name }}</span>
                        <span class="text-xs text-ink-muted shrink-0">{{ $tp->sales_count }} sold</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Recent Consultation Bookings (/book) --}}
    <div class="mt-8 card-luxury p-6">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h2 class="font-serif text-2xl font-semibold text-celestial">Recent Consultation Bookings (/book)</h2>
                <p class="text-xs text-ink-muted">{{ $pendingBookingsCount ?? 0 }} new appointment request(s) awaiting confirmation</p>
            </div>
            <a href="{{ route('admin.bookings.index') }}" class="text-xs font-semibold text-champagne-dark hover:text-celestial">Manage All Bookings &rarr;</a>
        </div>
        @if (($recentBookings ?? collect())->isNotEmpty())
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="text-xs uppercase text-ink-muted border-b border-ivory-deep">
                        <tr>
                            <th class="py-2.5">Client</th>
                            <th class="py-2.5">Practice</th>
                            <th class="py-2.5">Preferred Schedule</th>
                            <th class="py-2.5">Contact</th>
                            <th class="py-2.5">Status</th>
                            <th class="py-2.5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-ivory-deep/60">
                        @foreach ($recentBookings as $booking)
                            <tr>
                                <td class="py-3 font-medium text-celestial">{{ $booking->name }}</td>
                                <td class="py-3 text-ink">{{ $booking->resolved_practice ?? 'Consultation' }}</td>
                                <td class="py-3 text-xs text-ink-muted">
                                    {{ $booking->resolved_date ?? 'TBD' }}
                                    @if ($booking->resolved_time) &bull; {{ $booking->resolved_time }} @endif
                                </td>
                                <td class="py-3 text-xs text-ink-muted">{{ $booking->phone }} &bull; {{ $booking->email }}</td>
                                <td class="py-3">
                                    <x-badge variant="{{ $booking->status === 'resolved' ? 'sage' : ($booking->status === 'in_review' ? 'gold' : 'celestial') }}">
                                        {{ $booking->status === 'resolved' ? 'Confirmed' : ucfirst(str_replace('_', ' ', $booking->status)) }}
                                    </x-badge>
                                </td>
                                <td class="py-3 text-right whitespace-nowrap">
                                    <x-admin-actions :viewUrl="route('admin.bookings.index')" viewTitle="Manage Booking" />
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-sm text-ink-muted">No consultation bookings submitted from /book yet.</p>
        @endif
    </div>
@endsection
