@extends('layouts.app')

@section('title', 'My Transactions — Crystal ऊर्जा')
@section('robots', 'noindex, nofollow')

@section('content')
    @php $symbol = config('divine.currency_symbol', '₹'); @endphp

    <div class="bg-ivory-soft border-b border-ivory-deep py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-breadcrumb :items="[['label' => 'My Account', 'url' => route('account.dashboard')], ['label' => 'My Transactions']]" />
            <h1 class="mt-4 font-serif text-4xl font-semibold text-celestial">Payment &amp; Transaction History</h1>
            <p class="mt-1.5 text-sm text-ink-muted">Track every payment, gateway reference, and status update across your orders.</p>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <div class="lg:col-span-3">@include('pages.account.partials.nav')</div>

            <div class="lg:col-span-9 space-y-6">
                {{-- Summary Cards --}}
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="card-luxury p-5">
                        <span class="text-xs uppercase tracking-wider text-ink-muted">Total Paid</span>
                        <p class="mt-2 font-serif text-3xl font-semibold text-celestial">{{ $symbol }}{{ number_format($stats['paid_total'], 2) }}</p>
                    </div>
                    <div class="card-luxury p-5">
                        <span class="text-xs uppercase tracking-wider text-ink-muted">Successful Orders</span>
                        <p class="mt-2 font-serif text-3xl font-semibold text-celestial">{{ $stats['paid_count'] }}</p>
                    </div>
                    <div class="card-luxury p-5">
                        <span class="text-xs uppercase tracking-wider text-ink-muted">Transaction Events</span>
                        <p class="mt-2 font-serif text-3xl font-semibold text-celestial">{{ $stats['total_transactions'] }}</p>
                    </div>
                </div>

                {{-- Filter Form --}}
                <form method="GET" action="{{ route('account.transactions') }}" class="rounded-2xl border border-ivory-deep bg-white p-4 sm:p-5 shadow-card grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3 items-end">
                    <div class="lg:col-span-2">
                        <label class="block text-[11px] font-semibold uppercase tracking-wider text-ink-muted mb-1">Search</label>
                        <input type="text" name="q" value="{{ request('q') }}" placeholder="Order # or Transaction Ref..." class="input-luxury !py-2 text-xs">
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold uppercase tracking-wider text-ink-muted mb-1">Status</label>
                        <select name="status" class="input-luxury !py-2 text-xs">
                            <option value="">All Statuses</option>
                            @foreach (['paid', 'pending', 'failed', 'refunded'] as $st)
                                <option value="{{ $st }}" @selected(request('status') === $st)>{{ ucfirst($st) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold uppercase tracking-wider text-ink-muted mb-1">Method</label>
                        <select name="payment_method" class="input-luxury !py-2 text-xs">
                            <option value="">All Methods</option>
                            <option value="razorpay" @selected(request('payment_method') === 'razorpay')>Razorpay</option>
                            <option value="manual_upi" @selected(request('payment_method') === 'manual_upi')>UPI</option>
                            <option value="bank_transfer" @selected(request('payment_method') === 'bank_transfer')>Bank Transfer</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold uppercase tracking-wider text-ink-muted mb-1">From Date</label>
                        <input type="date" name="from_date" value="{{ request('from_date') }}" class="input-luxury !py-2 text-xs">
                    </div>
                    <div class="flex gap-2">
                        <button type="submit" class="btn-primary !py-2 !px-4 text-xs flex-1 justify-center">Filter</button>
                        @if (request()->hasAny(['q', 'status', 'payment_method', 'from_date', 'to_date']))
                            <a href="{{ route('account.transactions') }}" class="btn-secondary !py-2 !px-3 text-xs">Reset</a>
                        @endif
                    </div>
                </form>

                {{-- Transactions Table --}}
                <div class="rounded-2xl border border-ivory-deep bg-white shadow-card overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-ivory-soft text-xs uppercase text-ink-muted border-b border-ivory-deep">
                            <tr>
                                <th class="px-5 py-3.5">Date</th>
                                <th class="px-5 py-3.5">Order</th>
                                <th class="px-5 py-3.5">Gateway / Ref</th>
                                <th class="px-5 py-3.5">Amount</th>
                                <th class="px-5 py-3.5">Status</th>
                                <th class="px-5 py-3.5 text-right">Details</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-ivory-deep/60">
                            @forelse ($transactions as $tx)
                                @php
                                    $payment = $tx->payment;
                                    $order = $payment?->order;
                                    $amt = $tx->amount ?? $payment?->amount ?? 0;
                                @endphp
                                <tr>
                                    <td class="px-5 py-3.5 text-xs text-ink-muted whitespace-nowrap">
                                        {{ $tx->created_at?->format('d M Y, h:i A') }}
                                    </td>
                                    <td class="px-5 py-3.5 font-semibold text-celestial whitespace-nowrap">
                                        @if ($order)
                                            <a href="{{ route('account.orders.show', $order->order_number) }}" class="hover:underline">{{ $order->order_number }}</a>
                                        @else
                                            &mdash;
                                        @endif
                                    </td>
                                    <td class="px-5 py-3.5 text-xs">
                                        <span class="font-semibold uppercase text-celestial">
                                            {{ str_replace('_', ' ', $tx->gateway_name ?: ($payment?->payment_method ?? 'razorpay')) }}
                                            @if ($tx->gateway_mode)
                                                <span class="text-[10px] text-ink-subtle">({{ strtoupper($tx->gateway_mode) }})</span>
                                            @endif
                                        </span>
                                        <p class="font-mono text-[11px] text-ink-muted mt-0.5 break-all">{{ $tx->transaction_reference ?: 'Pending verification' }}</p>
                                    </td>
                                    <td class="px-5 py-3.5 font-semibold text-celestial whitespace-nowrap">
                                        {{ $symbol }}{{ number_format((float) $amt, 2) }}
                                    </td>
                                    <td class="px-5 py-3.5 whitespace-nowrap">
                                        <x-badge variant="{{ $tx->new_status === 'paid' ? 'celestial' : ($tx->new_status === 'pending' ? 'gold' : 'danger') }}">
                                            {{ ucfirst($tx->new_status) }}
                                        </x-badge>
                                    </td>
                                    <td class="px-5 py-3.5 text-right text-xs whitespace-nowrap">
                                        @if ($order)
                                            <a href="{{ route('account.orders.show', $order->order_number) }}" class="font-semibold text-celestial hover:underline">View Order &rarr;</a>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-5 py-10 text-center text-ink-muted text-sm">
                                        No transactions found matching your filters.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <x-pagination :paginator="$transactions" />
            </div>
        </div>
    </div>
@endsection
