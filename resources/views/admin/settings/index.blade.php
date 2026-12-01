@extends('layouts.admin')

@section('title', 'Store Settings — Admin')
@section('page_title', 'Store Settings')

@section('content')
    <div class="max-w-3xl card-luxury p-6 sm:p-8">
        <form method="POST" action="{{ route('admin.settings.update') }}" class="space-y-5">
            @csrf @method('PUT')
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div><label class="block text-xs font-semibold uppercase text-ink-muted mb-1">Brand Name *</label><input type="text" name="site_name" value="{{ old('site_name', $settings['site_name'] ?? 'Divine Astrology') }}" required class="input-luxury"></div>
                <div><label class="block text-xs font-semibold uppercase text-ink-muted mb-1">Support Email *</label><input type="email" name="support_email" value="{{ old('support_email', $settings['support_email'] ?? '') }}" required class="input-luxury"></div>
                <div><label class="block text-xs font-semibold uppercase text-ink-muted mb-1">Support Phone</label><input type="text" name="support_phone" value="{{ old('support_phone', $settings['support_phone'] ?? '') }}" class="input-luxury"></div>
                <div><label class="block text-xs font-semibold uppercase text-ink-muted mb-1">Store Address</label><input type="text" name="store_address" value="{{ old('store_address', $settings['store_address'] ?? '') }}" class="input-luxury"></div>
                <div><label class="block text-xs font-semibold uppercase text-ink-muted mb-1">Currency Code *</label><input type="text" name="currency_code" value="{{ old('currency_code', $settings['currency_code'] ?? 'INR') }}" required class="input-luxury"></div>
                <div><label class="block text-xs font-semibold uppercase text-ink-muted mb-1">Currency Symbol *</label><input type="text" name="currency_symbol" value="{{ old('currency_symbol', $settings['currency_symbol'] ?? '₹') }}" required class="input-luxury"></div>
                <div><label class="block text-xs font-semibold uppercase text-ink-muted mb-1">GST Percentage (%) *</label><input type="number" step="0.01" name="gst_percentage" value="{{ old('gst_percentage', $settings['gst_percentage'] ?? '0') }}" required class="input-luxury"></div>
                <div><label class="block text-xs font-semibold uppercase text-ink-muted mb-1">Manual UPI ID</label><input type="text" name="manual_upi_id" value="{{ old('manual_upi_id', $settings['manual_upi_id'] ?? '') }}" class="input-luxury"></div>
            </div>
            <div><label class="block text-xs font-semibold uppercase text-ink-muted mb-1">Announcement Bar Text</label><input type="text" name="announcement_bar" value="{{ old('announcement_bar', $settings['announcement_bar'] ?? '') }}" class="input-luxury"></div>
            <div><label class="block text-xs font-semibold uppercase text-ink-muted mb-1">Manual Bank Transfer Details</label><textarea name="manual_bank_details" rows="4" class="input-luxury">{{ old('manual_bank_details', $settings['manual_bank_details'] ?? '') }}</textarea></div>
            <button type="submit" class="btn-primary">Save Settings</button>
        </form>
    </div>
@endsection
