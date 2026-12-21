@extends('layouts.admin')

@section('title', 'Store Settings — Admin')
@section('page_title', 'Store Settings')

@section('content')
    <div class="max-w-3xl card-luxury p-6 sm:p-8">
        <form method="POST" action="{{ route('admin.settings.update') }}" class="space-y-5">
            @csrf @method('PUT')
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div><label class="block text-xs font-semibold uppercase text-ink-muted mb-1">Brand Name *</label><input type="text" name="site_name" value="{{ old('site_name', $settings['site_name'] ?? 'Crystal ऊर्जा') }}" required class="input-luxury"></div>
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

            <div class="pt-4 border-t border-ivory-deep space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <h2 class="font-serif text-lg font-semibold text-celestial">Razorpay Payment Gateway</h2>
                        <p class="text-xs text-ink-muted">Use Demo mode for testing; switch Mode to Live and enter your live Key ID &amp; Secret anytime.</p>
                    </div>
                    <label class="inline-flex items-center gap-2 text-xs font-semibold text-celestial cursor-pointer">
                        <input type="checkbox" name="razorpay_enabled" value="1" @checked(old('razorpay_enabled', ($settings['razorpay_enabled'] ?? '1') === '1')) class="rounded border-ivory-deep text-celestial">
                        <span>Enable Razorpay</span>
                    </label>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-semibold uppercase text-ink-muted mb-1">Gateway Mode</label>
                        <select name="razorpay_mode" class="input-luxury">
                            @php $rzpMode = old('razorpay_mode', $settings['razorpay_mode'] ?? config('divine.razorpay.mode', 'demo')); @endphp
                            <option value="demo" @selected($rzpMode === 'demo')>Demo / Test Mode</option>
                            <option value="live" @selected($rzpMode === 'live')>Live Production Mode</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase text-ink-muted mb-1">Razorpay Key ID</label>
                        <input type="text" name="razorpay_key_id" value="{{ old('razorpay_key_id', $settings['razorpay_key_id'] ?? config('divine.razorpay.key_id')) }}" placeholder="rzp_live_..." class="input-luxury">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase text-ink-muted mb-1">Razorpay Key Secret</label>
                        <input type="password" name="razorpay_key_secret" value="" placeholder="{{ !empty($settings['razorpay_key_secret']) ? '•••••••• (Saved — leave blank to keep)' : 'Enter Key Secret' }}" class="input-luxury">
                    </div>
                </div>
            </div>

            <button type="submit" class="btn-primary">Save Settings</button>
        </form>
    </div>
@endsection
