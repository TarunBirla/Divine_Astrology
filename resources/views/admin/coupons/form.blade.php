@extends('layouts.admin')

@section('title', ($coupon->exists ? 'Edit' : 'Add') . ' Coupon — Admin')
@section('page_title', $coupon->exists ? 'Edit Coupon' : 'Create Coupon')

@section('content')
    <div class="max-w-2xl card-luxury p-6">
        <form method="POST" action="{{ $coupon->exists ? route('admin.coupons.update', $coupon) : route('admin.coupons.store') }}" class="space-y-4">
            @csrf
            @if ($coupon->exists) @method('PUT') @endif
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div><label class="block text-xs font-semibold uppercase text-ink-muted mb-1">Code *</label><input type="text" name="code" value="{{ old('code', $coupon->code) }}" required class="input-luxury uppercase"></div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-ink-muted mb-1">Type *</label>
                    <select name="discount_type" class="input-luxury">
                        <option value="percentage" @selected(old('discount_type', $coupon->discount_type) === 'percentage')>Percentage (%)</option>
                        <option value="fixed" @selected(old('discount_type', $coupon->discount_type) === 'fixed')>Fixed Amount (₹)</option>
                    </select>
                </div>
                <div><label class="block text-xs font-semibold uppercase text-ink-muted mb-1">Discount Value *</label><input type="number" step="0.01" name="discount_value" value="{{ old('discount_value', $coupon->discount_value) }}" required class="input-luxury"></div>
                <div><label class="block text-xs font-semibold uppercase text-ink-muted mb-1">Min Order Amount *</label><input type="number" step="0.01" name="min_order_amount" value="{{ old('min_order_amount', $coupon->min_order_amount ?? 0) }}" required class="input-luxury"></div>
                <div><label class="block text-xs font-semibold uppercase text-ink-muted mb-1">Max Discount Cap (₹)</label><input type="number" step="0.01" name="max_discount_amount" value="{{ old('max_discount_amount', $coupon->max_discount_amount) }}" class="input-luxury"></div>
                <div><label class="block text-xs font-semibold uppercase text-ink-muted mb-1">Total Usage Limit</label><input type="number" name="usage_limit" value="{{ old('usage_limit', $coupon->usage_limit) }}" class="input-luxury"></div>
            </div>
            <div><label class="block text-xs font-semibold uppercase text-ink-muted mb-1">Description</label><input type="text" name="description" value="{{ old('description', $coupon->description) }}" class="input-luxury"></div>
            <label class="flex items-center gap-2 text-xs"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $coupon->exists ? $coupon->is_active : true))> Active</label>
            <button type="submit" class="btn-primary">{{ $coupon->exists ? 'Update Coupon' : 'Create Coupon' }}</button>
        </form>
    </div>
@endsection
