@extends('layouts.admin')

@section('title', 'Payments — Admin')
@section('page_title', 'Order Payments')

@section('content')
    {{-- KPI Summary Strip --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="card-luxury p-4">
            <span class="text-[11px] font-semibold uppercase tracking-wider text-ink-muted">Paid Collected</span>
            <p class="mt-1 font-serif text-2xl font-semibold text-celestial">₹{{ number_format((float) ($stats['paid_total'] ?? 0), 2) }}</p>
            <span class="text-[11px] text-ink-subtle">{{ $stats['paid_count'] ?? 0 }} paid orders</span>
        </div>
        <div class="card-luxury p-4">
            <span class="text-[11px] font-semibold uppercase tracking-wider text-ink-muted">Pending Amount</span>
            <p class="mt-1 font-serif text-2xl font-semibold text-celestial">₹{{ number_format((float) ($stats['pending_total'] ?? 0), 2) }}</p>
            <span class="text-[11px] text-ink-subtle">{{ $stats['pending_count'] ?? 0 }} pending payments</span>
        </div>
        <div class="card-luxury p-4">
            <span class="text-[11px] font-semibold uppercase tracking-wider text-ink-muted">Failed / Refunded</span>
            <p class="mt-1 font-serif text-2xl font-semibold text-celestial">{{ $stats['refunded_failed_count'] ?? 0 }}</p>
            <span class="text-[11px] text-ink-subtle">Requires review</span>
        </div>
        <div class="card-luxury p-4 flex flex-col justify-between">
            <div>
                <span class="text-[11px] font-semibold uppercase tracking-wider text-ink-muted">Audit Events</span>
                <p class="mt-1 font-serif text-2xl font-semibold text-celestial">{{ $stats['transactions_count'] ?? 0 }}</p>
            </div>
            <a href="{{ route('admin.payments.transactions') }}" class="text-xs font-semibold text-celestial underline mt-1">Open Full Transactions Log &rarr;</a>
        </div>
    </div>

    <div class="card-luxury p-4 mb-6 space-y-3">
        <form method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-7 gap-2.5 items-end">
            <div class="lg:col-span-2">
                <label class="block text-[10px] font-semibold uppercase text-ink-muted mb-1">Search</label>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Order #, customer, email, Razorpay ID..." class="input-luxury !py-2 text-xs">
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
                <label class="block text-[10px] font-semibold uppercase text-ink-muted mb-1">Status</label>
                <select name="status" class="input-luxury !py-2 text-xs">
                    <option value="">All Statuses</option>
                    @foreach ($statuses as $st)
                        <option value="{{ $st }}" @selected(request('status') === $st)>{{ ucfirst($st) }}</option>
                    @endforeach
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
            <div>
                <label class="block text-[10px] font-semibold uppercase text-ink-muted mb-1">To Date</label>
                <input type="date" name="to_date" value="{{ request('to_date') }}" class="input-luxury !py-2 text-xs">
            </div>
            <div class="lg:col-span-7 flex flex-wrap items-center justify-between gap-2 pt-2 border-t border-ivory-deep/60">
                <div class="flex items-center gap-2">
                    <select name="per_page" class="input-luxury !w-28 !py-1.5 text-xs">
                        @foreach ([15, 20, 50, 100] as $pp)
                            <option value="{{ $pp }}" @selected((int) request('per_page', 20) === $pp)>{{ $pp }} / page</option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn-primary !py-2 !px-4 text-xs">Apply Filters</button>
                    @if (request()->hasAny(['q', 'payment_method', 'status', 'gateway_mode', 'from_date', 'to_date', 'per_page']))
                        <a href="{{ route('admin.payments.index') }}" class="btn-secondary !py-2 !px-3 text-xs">Reset</a>
                    @endif
                </div>
                <div class="flex items-center gap-2">
                    <a href="{{ route('admin.payments.transactions') }}" class="btn-secondary !py-2 !px-4 text-xs">All Transactions Log</a>
                    <a href="{{ route('admin.payments.export', request()->query()) }}" class="btn-secondary !py-2 !px-4 text-xs">Export CSV</a>
                </div>
            </div>
        </form>
    </div>

    <div class="card-luxury overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-ivory-soft text-xs uppercase text-ink-muted border-b border-ivory-deep">
                <tr>
                    <th class="px-5 py-3">Date</th>
                    <th class="px-5 py-3">Order / Customer</th>
                    <th class="px-5 py-3">Gateway &amp; Mode</th>
                    <th class="px-5 py-3">Reference</th>
                    <th class="px-5 py-3">Amount</th>
                    <th class="px-5 py-3">Status</th>
                    <th class="px-5 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-ivory-deep/60">
                @forelse ($payments as $p)
                    <tr>
                        <td class="px-5 py-3 text-xs text-ink-muted whitespace-nowrap">
                            {{ $p->created_at?->format('d M Y, h:i A') }}
                        </td>
                        <td class="px-5 py-3">
                            <span class="font-semibold text-celestial block">{{ $p->order?->order_number }}</span>
                            <span class="text-xs text-ink-muted">{{ $p->order?->customer_name }}</span>
                        </td>
                        <td class="px-5 py-3 text-xs">
                            <span class="uppercase font-semibold text-celestial block">{{ str_replace('_', ' ', $p->payment_method) }}</span>
                            @if ($p->gateway_mode)
                                <span class="text-[10px] uppercase tracking-wider text-ink-subtle">{{ $p->gateway_mode }} @if($p->gateway_method) &bull; {{ $p->gateway_method }} @endif</span>
                            @endif
                        </td>
                        <td class="px-5 py-3 font-mono text-xs text-ink-muted max-w-[220px] break-all">{{ $p->transaction_reference ?: '—' }}</td>
                        <td class="px-5 py-3 font-semibold whitespace-nowrap">₹{{ number_format((float) $p->amount, 2) }}</td>
                        <td class="px-5 py-3 whitespace-nowrap"><x-badge variant="{{ $p->status === 'paid' ? 'celestial' : ($p->status === 'pending' ? 'gold' : 'danger') }}">{{ ucfirst($p->status) }}</x-badge></td>
                        <td class="px-5 py-3 text-right whitespace-nowrap">
                            <x-admin-actions
                                :viewUrl="route('admin.payments.show', $p)"
                                viewTitle="Verify & View Payment"
                            />
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-5 py-8 text-center text-ink-muted">No payment records found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <x-pagination :paginator="$payments" />
@endsection
