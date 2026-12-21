@extends('layouts.admin')

@section('title', 'Payments — Admin')
@section('page_title', 'Order Payments')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <form method="GET" class="flex flex-wrap items-center gap-2">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Search Order #, UTR ref..." class="input-luxury !w-52 !py-2">
            <select name="payment_method" class="input-luxury !w-44 !py-2">
                <option value="">All Methods</option>
                <option value="razorpay" @selected(request('payment_method') === 'razorpay')>Razorpay</option>
                <option value="manual_upi" @selected(request('payment_method') === 'manual_upi')>Manual UPI</option>
                <option value="bank_transfer" @selected(request('payment_method') === 'bank_transfer')>Bank Transfer</option>
            </select>
            <select name="status" class="input-luxury !w-40 !py-2">
                <option value="">All Statuses</option>
                @foreach ($statuses as $st)
                    <option value="{{ $st }}" @selected(request('status') === $st)>{{ ucfirst($st) }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn-secondary !py-2 !px-4">Filter</button>
        </form>
    </div>

    <div class="card-luxury overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-ivory-soft text-xs uppercase text-ink-muted border-b border-ivory-deep">
                <tr><th class="px-5 py-3">Order</th><th class="px-5 py-3">Method</th><th class="px-5 py-3">Reference</th><th class="px-5 py-3">Amount</th><th class="px-5 py-3">Status</th><th class="px-5 py-3 text-right">Actions</th></tr>
            </thead>
            <tbody class="divide-y divide-ivory-deep/60">
                @forelse ($payments as $p)
                    <tr>
                        <td class="px-5 py-3 font-semibold text-celestial">{{ $p->order?->order_number }}</td>
                        <td class="px-5 py-3 uppercase text-xs">{{ str_replace('_', ' ', $p->payment_method) }}</td>
                        <td class="px-5 py-3 text-xs text-ink-muted">{{ $p->transaction_reference ?: '—' }}</td>
                        <td class="px-5 py-3 font-semibold">₹{{ number_format((float) $p->amount, 2) }}</td>
                        <td class="px-5 py-3"><x-badge variant="{{ $p->status === 'paid' ? 'celestial' : ($p->status === 'pending' ? 'gold' : 'danger') }}">{{ ucfirst($p->status) }}</x-badge></td>
                        <td class="px-5 py-3 text-right whitespace-nowrap">
                            <x-admin-actions
                                :viewUrl="route('admin.payments.show', $p)"
                                viewTitle="Verify & View Payment"
                            />
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-5 py-8 text-center text-ink-muted">No payment records found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <x-pagination :paginator="$payments" />
@endsection
