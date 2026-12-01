@extends('layouts.admin')

@section('title', 'Coupons — Admin')
@section('page_title', 'Coupons & Discounts')

@section('content')
    <div class="flex justify-end mb-6">
        <a href="{{ route('admin.coupons.create') }}" class="btn-primary !py-2.5">+ Add Coupon</a>
    </div>
    <div class="card-luxury overflow-hidden">
        <table class="w-full text-sm text-left">
            <thead class="bg-ivory-soft text-xs uppercase text-ink-muted border-b border-ivory-deep">
                <tr><th class="px-5 py-3">Code</th><th class="px-5 py-3">Discount</th><th class="px-5 py-3">Min Order</th><th class="px-5 py-3">Used</th><th class="px-5 py-3">Status</th><th class="px-5 py-3 text-right">Actions</th></tr>
            </thead>
            <tbody class="divide-y divide-ivory-deep/60">
                @foreach ($coupons as $c)
                    <tr>
                        <td class="px-5 py-3 font-semibold text-celestial">{{ $c->code }}</td>
                        <td class="px-5 py-3">{{ $c->discount_type === 'fixed' ? '₹' . number_format((float) $c->discount_value, 0) : $c->discount_value . '%' }}</td>
                        <td class="px-5 py-3">₹{{ number_format((float) $c->min_order_amount, 0) }}</td>
                        <td class="px-5 py-3">{{ $c->times_used }}{{ $c->usage_limit ? ' / ' . $c->usage_limit : '' }}</td>
                        <td class="px-5 py-3"><x-badge variant="{{ $c->is_active ? 'sage' : 'neutral' }}">{{ $c->is_active ? 'Active' : 'Disabled' }}</x-badge></td>
                        <td class="px-5 py-3 text-right space-x-2">
                            <a href="{{ route('admin.coupons.edit', $c) }}" class="text-xs font-semibold text-celestial hover:underline">Edit</a>
                            <form method="POST" action="{{ route('admin.coupons.destroy', $c) }}" class="inline">@csrf @method('DELETE')<button type="submit" class="text-xs text-red-600 hover:underline">Delete</button></form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <x-pagination :paginator="$coupons" />
@endsection
