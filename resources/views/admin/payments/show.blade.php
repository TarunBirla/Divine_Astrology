@extends('layouts.admin')

@section('title', 'Verify Payment — Admin')
@section('page_title', 'Payment Verification: ' . ($payment->order?->order_number ?? ''))

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <div class="lg:col-span-7 space-y-6">
            <div class="card-luxury p-6 space-y-3 text-sm">
                <h2 class="font-serif text-xl font-semibold text-celestial">Payment Summary</h2>
                <p><strong>Order:</strong> <a href="{{ route('admin.orders.show', $payment->order) }}" class="text-celestial underline">{{ $payment->order?->order_number }}</a></p>
                <p><strong>Customer:</strong> {{ $payment->order?->customer_name }} ({{ $payment->order?->customer_email }})</p>
                <p><strong>Method:</strong> <span class="uppercase">{{ str_replace('_', ' ', $payment->payment_method) }}</span></p>
                <p><strong>Amount:</strong> ₹{{ number_format((float) $payment->amount, 2) }}</p>
                <p><strong>Current Status:</strong> <x-badge variant="{{ $payment->status === 'paid' ? 'celestial' : 'gold' }}">{{ ucfirst($payment->status) }}</x-badge></p>
                @if ($payment->paid_at)
                    <p><strong>Verified Paid At:</strong> {{ $payment->paid_at->format('d M Y, h:i A') }} by {{ $payment->verifier?->name ?? 'Admin' }}</p>
                @endif
            </div>

            <div class="card-luxury p-6">
                <h2 class="font-serif text-xl font-semibold text-celestial mb-4">Audit History</h2>
                <div class="space-y-3 text-xs">
                    @foreach ($payment->transactions as $tx)
                        <div class="rounded-xl border border-ivory-deep p-3">
                            <p class="font-semibold text-celestial">{{ $tx->previous_status ? ucfirst($tx->previous_status) . ' → ' : '' }}{{ ucfirst($tx->new_status) }}</p>
                            <p class="text-ink-muted mt-0.5">{{ $tx->note }}</p>
                            <p class="text-ink-subtle mt-1">{{ $tx->created_at->format('d M Y, h:i A') }} @if($tx->transaction_reference) &bull; Ref: {{ $tx->transaction_reference }} @endif</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="lg:col-span-5 card-luxury p-6">
            <h2 class="font-serif text-xl font-semibold text-celestial mb-4">Update Payment Status</h2>
            <form method="POST" action="{{ route('admin.payments.update', $payment) }}" class="space-y-4">
                @csrf
                @method('PATCH')
                <div>
                    <label class="block text-xs font-semibold uppercase text-ink-muted mb-1">Status</label>
                    <select name="status" class="input-luxury">
                        @foreach ($statuses as $st)
                            <option value="{{ $st }}" @selected($payment->status === $st)>{{ ucfirst($st) }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-ink-muted mb-1">Transaction / UTR Reference</label>
                    <input type="text" name="transaction_reference" value="{{ old('transaction_reference', $payment->transaction_reference) }}" class="input-luxury">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-ink-muted mb-1">Verification Notes</label>
                    <textarea name="notes" rows="3" class="input-luxury">{{ old('notes', $payment->notes) }}</textarea>
                </div>
                <button type="submit" class="btn-primary w-full justify-center">Save Payment Update</button>
            </form>
        </div>
    </div>
@endsection
