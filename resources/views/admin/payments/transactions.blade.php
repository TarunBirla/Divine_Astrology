@extends('layouts.admin')

@section('title', 'Payment Transactions — Admin')
@section('page_title', 'Payment Transactions Log')

@section('content')
    <div class="card-luxury p-4 mb-6">
        <form method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-2.5 items-end">
            <div class="lg:col-span-2">
                <label class="block text-[10px] font-semibold uppercase text-ink-muted mb-1">Search</label>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Order #, customer, ref, note..." class="input-luxury !py-2 text-xs">
            </div>
            <div>
                <label class="block text-[10px] font-semibold uppercase text-ink-muted mb-1">Status</label>
                <select name="status" class="input-luxury !py-2 text-xs">
                    <option value="">All Statuses</option>
                    @foreach ($statuses as $st)
                        <option value="{{ $st }}" @selected(request('status') === $st)>{{ ucfirst($st) }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-[10px] font-semibold uppercase text-ink-muted mb-1">Method</label>
                <select name="payment_method" class="input-luxury !py-2 text-xs">
                    <option value="">All Methods</option>
                    <option value="razorpay" @selected(request('payment_method') === 'razorpay')>Razorpay</option>
                    <option value="manual_upi" @selected(request('payment_method') === 'manual_upi')>Manual UPI</option>
                    <option value="bank_transfer" @selected(request('payment_method') === 'bank_transfer')>Bank Transfer</option>
                </select>
            </div>
            <div>
                <label class="block text-[10px] font-semibold uppercase text-ink-muted mb-1">Mode</label>
                <select name="gateway_mode" class="input-luxury !py-2 text-xs">
                    <option value="">All Modes</option>
                    <option value="live" @selected(request('gateway_mode') === 'live')>Live</option>
                    <option value="demo" @selected(request('gateway_mode') === 'demo')>Demo</option>
                    <option value="manual" @selected(request('gateway_mode') === 'manual')>Manual</option>
                </select>
            </div>
            <div>
                <label class="block text-[10px] font-semibold uppercase text-ink-muted mb-1">From Date</label>
                <input type="date" name="from_date" value="{{ request('from_date') }}" class="input-luxury !py-2 text-xs">
            </div>
            <div class="lg:col-span-6 flex flex-wrap items-center justify-between gap-2 pt-2 border-t border-ivory-deep/60">
                <div class="flex items-center gap-2">
                    <input type="date" name="to_date" value="{{ request('to_date') }}" class="input-luxury !w-40 !py-1.5 text-xs" title="To Date">
                    <select name="per_page" class="input-luxury !w-28 !py-1.5 text-xs">
                        @foreach ([15, 25, 50, 100] as $pp)
                            <option value="{{ $pp }}" @selected((int) request('per_page', 25) === $pp)>{{ $pp }} / page</option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn-primary !py-2 !px-4 text-xs">Filter</button>
                    @if (request()->hasAny(['q', 'status', 'payment_method', 'gateway_mode', 'from_date', 'to_date', 'per_page']))
                        <a href="{{ route('admin.payments.transactions') }}" class="btn-secondary !py-2 !px-3 text-xs">Reset</a>
                    @endif
                </div>
                <a href="{{ route('admin.payments.index') }}" class="btn-secondary !py-2 !px-4 text-xs">&larr; Back to Order Payments</a>
            </div>
        </form>
    </div>

    <div class="card-luxury overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-ivory-soft text-xs uppercase text-ink-muted border-b border-ivory-deep">
                <tr>
                    <th class="px-5 py-3">Date / Time</th>
                    <th class="px-5 py-3">Order &amp; Customer</th>
                    <th class="px-5 py-3">Gateway</th>
                    <th class="px-5 py-3">Transaction Ref</th>
                    <th class="px-5 py-3">Amount</th>
                    <th class="px-5 py-3">Transition</th>
                    <th class="px-5 py-3">Note</th>
                    <th class="px-5 py-3 text-right">View</th>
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
                        <td class="px-5 py-3 text-xs text-ink-muted whitespace-nowrap">{{ $tx->created_at?->format('d M Y, h:i A') }}</td>
                        <td class="px-5 py-3">
                            <span class="font-semibold text-celestial block">{{ $order?->order_number ?? '—' }}</span>
                            <span class="text-xs text-ink-muted">{{ $order?->customer_name }}</span>
                        </td>
                        <td class="px-5 py-3 text-xs uppercase">
                            <span class="font-semibold text-celestial block">{{ str_replace('_', ' ', $tx->gateway_name ?: ($payment?->payment_method ?? '—')) }}</span>
                            @if ($tx->gateway_mode)
                                <span class="text-[10px] text-ink-subtle">{{ $tx->gateway_mode }}</span>
                            @endif
                        </td>
                        <td class="px-5 py-3 font-mono text-xs text-ink-muted max-w-[200px] break-all">{{ $tx->transaction_reference ?: '—' }}</td>
                        <td class="px-5 py-3 font-semibold whitespace-nowrap">₹{{ number_format((float) $amt, 2) }}</td>
                        <td class="px-5 py-3 whitespace-nowrap text-xs">
                            @if ($tx->previous_status)
                                <span class="text-ink-subtle">{{ ucfirst($tx->previous_status) }} &rarr;</span>
                            @endif
                            <x-badge variant="{{ $tx->new_status === 'paid' ? 'celestial' : ($tx->new_status === 'pending' ? 'gold' : 'danger') }}">
                                {{ ucfirst($tx->new_status) }}
                            </x-badge>
                        </td>
                        <td class="px-5 py-3 text-xs text-ink-muted max-w-[220px]">{{ $tx->note ?: '—' }}</td>
                        <td class="px-5 py-3 text-right whitespace-nowrap">
                            @if ($payment)
                                <x-admin-actions :viewUrl="route('admin.payments.show', $payment)" viewTitle="Inspect Payment" />
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="px-5 py-8 text-center text-ink-muted">No transaction records found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <x-pagination :paginator="$transactions" />
@endsection
