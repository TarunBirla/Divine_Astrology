@extends('layouts.admin')

@section('title', 'Coupons — Admin')
@section('page_title', 'Coupons & Discounts')

@section('content')
    <x-admin-filter-bar
        placeholder="Search coupon code..."
        :statusOptions="['active' => 'Active', 'inactive' => 'Disabled']"
        :addUrl="route('admin.coupons.create')"
        addLabel="+ Add Coupon"
    />
    <div class="card-luxury overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-ivory-soft text-xs uppercase text-ink-muted border-b border-ivory-deep">
                <tr><th class="px-5 py-3">Code</th><th class="px-5 py-3">Discount</th><th class="px-5 py-3">Min Order</th><th class="px-5 py-3">Used</th><th class="px-5 py-3">Status</th><th class="px-5 py-3 text-right">Actions</th></tr>
            </thead>
            <tbody class="divide-y divide-ivory-deep/60">
                @foreach ($coupons as $c)
                    @php
                        $couponPreview = json_encode([
                            'title' => $c->code,
                            'badge' => $c->is_active ? 'Active Coupon' : 'Disabled',
                            'fields' => [
                                ['label' => 'Discount', 'value' => $c->discount_type === 'fixed' ? '₹' . number_format((float) $c->discount_value, 0) : $c->discount_value . '%'],
                                ['label' => 'Minimum Order', 'value' => '₹' . number_format((float) $c->min_order_amount, 0)],
                                ['label' => 'Usage', 'value' => $c->times_used . ($c->usage_limit ? ' / ' . $c->usage_limit : ' (Unlimited)')],
                                ['label' => 'Valid Until', 'value' => $c->expires_at?->format('d M Y') ?? 'No Expiry'],
                            ],
                        ]);
                    @endphp
                    <tr>
                        <td class="px-5 py-3 font-semibold text-celestial">{{ $c->code }}</td>
                        <td class="px-5 py-3">{{ $c->discount_type === 'fixed' ? '₹' . number_format((float) $c->discount_value, 0) : $c->discount_value . '%' }}</td>
                        <td class="px-5 py-3">₹{{ number_format((float) $c->min_order_amount, 0) }}</td>
                        <td class="px-5 py-3">{{ $c->times_used }}{{ $c->usage_limit ? ' / ' . $c->usage_limit : '' }}</td>
                        <td class="px-5 py-3"><x-badge variant="{{ $c->is_active ? 'sage' : 'neutral' }}">{{ $c->is_active ? 'Active' : 'Disabled' }}</x-badge></td>
                        <td class="px-5 py-3 text-right whitespace-nowrap">
                            <x-admin-actions
                                viewOnclick="window.openAdminQuickView({{ $couponPreview }})"
                                viewTitle="View Coupon Details"
                                :editUrl="route('admin.coupons.edit', $c)"
                                :deleteUrl="route('admin.coupons.destroy', $c)"
                                confirmText="Delete this coupon?"
                            />
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <x-pagination :paginator="$coupons" />
@endsection
