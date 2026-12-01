@extends('layouts.admin')

@section('title', 'Reports — Admin')
@section('page_title', 'Sales & Catalog Reports')

@section('content')
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
        <div class="card-luxury p-5"><p class="text-xs uppercase text-ink-muted">Verified Paid Revenue</p><p class="mt-2 font-serif text-3xl font-semibold text-celestial">₹{{ number_format($verifiedRevenue, 2) }}</p></div>
        <div class="card-luxury p-5"><p class="text-xs uppercase text-ink-muted">Pending Payment Value</p><p class="mt-2 font-serif text-3xl font-semibold text-champagne-dark">₹{{ number_format($pendingPaymentAmount, 2) }}</p></div>
        <div class="card-luxury p-5"><p class="text-xs uppercase text-ink-muted">Total Orders</p><p class="mt-2 font-serif text-3xl font-semibold text-celestial">{{ $totalOrders }}</p></div>
        <div class="card-luxury p-5"><p class="text-xs uppercase text-ink-muted">Average Order Value</p><p class="mt-2 font-serif text-3xl font-semibold text-celestial">₹{{ number_format($averageOrderValue, 2) }}</p></div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="card-luxury p-6">
            <h2 class="font-serif text-xl font-semibold text-celestial mb-4">Orders by Status</h2>
            <div class="space-y-2 text-sm">
                @foreach ($ordersByStatus as $row)
                    <div class="flex justify-between py-2 border-b border-ivory-deep/60">
                        <span class="capitalize font-medium text-celestial">{{ $row->status }} ({{ $row->total_count }})</span>
                        <span class="font-semibold">₹{{ number_format((float) $row->total_amount, 2) }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="card-luxury p-6">
            <h2 class="font-serif text-xl font-semibold text-celestial mb-4">Top Selling Products</h2>
            <div class="space-y-2 text-sm">
                @foreach ($topSellingProducts as $p)
                    <div class="flex justify-between py-2 border-b border-ivory-deep/60">
                        <span class="font-medium text-celestial">{{ $p->name }}</span>
                        <span class="text-ink-muted">{{ $p->sales_count }} units</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection
