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

                @if (!empty($razorpayStatus['is_demo']))
                    <div class="rounded-xl border border-amber-200 bg-amber-50 px-3.5 py-2.5 text-xs text-amber-900 space-y-1">
                        <p><strong>Currently in Demo Mode:</strong> {{ $razorpayStatus['fallback_reason'] ?? 'Demo mode selected.' }}</p>
                        <p>Enter your real Key ID (<code>rzp_live_...</code>) &amp; Key Secret from Razorpay Dashboard &rarr; Account &amp; Settings &rarr; API Keys, select <strong>Live Production Mode</strong>, and click <strong>Save Settings</strong>.</p>
                    </div>
                @else
                    <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-3.5 py-2.5 text-xs text-emerald-800">
                        <strong>Live Razorpay Active ({{ strtoupper($razorpayStatus['source'] ?? 'env') }}):</strong> Using Key ID <code class="font-mono">{{ substr((string) ($razorpayStatus['key_id'] ?? ''), 0, 14) }}...</code>
                    </div>
                @endif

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
                        <input type="text" name="razorpay_key_id" value="{{ old('razorpay_key_id', $settings['razorpay_key_id'] ?? '') }}" placeholder="rzp_live_... (or leave blank to use .env)" class="input-luxury">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase text-ink-muted mb-1">Razorpay Key Secret</label>
                        <input type="password" name="razorpay_key_secret" value="" placeholder="{{ !empty($settings['razorpay_key_secret']) ? '•••••••• (Saved — leave blank to keep)' : 'Enter Key Secret' }}" class="input-luxury">
                    </div>
                </div>
            </div>

            <div class="pt-4 border-t border-ivory-deep space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <h2 class="font-serif text-lg font-semibold text-celestial">Delhivery Express Shipping &amp; Tracking API</h2>
                        <p class="text-xs text-ink-muted">Connect Delhivery One API token for live PIN code serviceability checks, automatic waybill manifestation, and order tracking.</p>
                    </div>
                    <label class="inline-flex items-center gap-2 text-xs font-semibold text-celestial cursor-pointer">
                        <input type="checkbox" name="delhivery_enabled" value="1" @checked(old('delhivery_enabled', ($settings['delhivery_enabled'] ?? '1') === '1')) class="rounded border-ivory-deep text-celestial">
                        <span>Enable Delhivery API</span>
                    </label>
                </div>

                @if (!empty($delhiveryStatus['enabled']))
                    <div class="rounded-xl border {{ !empty($delhiveryStatus['is_placeholder_pickup']) ? 'border-amber-200 bg-amber-50 text-amber-900' : 'border-emerald-200 bg-emerald-50 text-emerald-800' }} px-3.5 py-2.5 text-xs">
                        <strong>Delhivery {{ strtoupper($delhiveryStatus['mode'] ?? 'production') }} API Token Active</strong>
                        @if (!empty($delhiveryStatus['is_placeholder_pickup']))
                            &bull; Set your exact registered <strong>Pickup Warehouse Name</strong> (currently placeholder <code>{{ $delhiveryStatus['pickup_location'] }}</code>) before creating shipments.
                        @else
                            &bull; Warehouse: <strong>{{ $delhiveryStatus['pickup_location'] }}</strong> (PIN {{ $delhiveryStatus['origin_pincode'] }})
                        @endif
                    </div>
                @else
                    <div class="rounded-xl border border-amber-200 bg-amber-50 px-3.5 py-2.5 text-xs text-amber-900">
                        <strong>Delhivery Inactive:</strong> Enter your Delhivery API token from Delhivery One Portal &rarr; API Setup and enable it.
                    </div>
                @endif

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold uppercase text-ink-muted mb-1">API Environment</label>
                        <select name="delhivery_mode" class="input-luxury">
                            @php $dlvMode = old('delhivery_mode', $settings['delhivery_mode'] ?? config('divine.delhivery.mode', 'production')); @endphp
                            <option value="production" @selected($dlvMode === 'production')>Production (track.delhivery.com)</option>
                            <option value="staging" @selected($dlvMode === 'staging')>Staging (staging-express.delhivery.com)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase text-ink-muted mb-1">Delhivery API Token</label>
                        <input type="password" name="delhivery_api_token" value="" placeholder="{{ !empty($settings['delhivery_api_token']) || !empty($delhiveryStatus['api_token']) ? '•••••••• (Configured — leave blank to keep)' : 'Enter Delhivery Token' }}" class="input-luxury">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase text-ink-muted mb-1">Pickup Warehouse Name</label>
                        <input type="text" name="delhivery_pickup_location" value="{{ old('delhivery_pickup_location', $settings['delhivery_pickup_location'] ?? config('divine.delhivery.pickup_location', 'Crystal Urja')) }}" placeholder="Exact registered Delhivery pickup name" class="input-luxury">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase text-ink-muted mb-1">Origin PIN Code</label>
                        <input type="text" name="delhivery_origin_pincode" value="{{ old('delhivery_origin_pincode', $settings['delhivery_origin_pincode'] ?? config('divine.delhivery.origin_pincode', '302001')) }}" placeholder="302001" class="input-luxury">
                    </div>
                </div>

                <label class="inline-flex items-center gap-2 text-xs text-ink-muted cursor-pointer">
                    <input type="checkbox" name="delhivery_auto_manifest" value="1" @checked(old('delhivery_auto_manifest', ($settings['delhivery_auto_manifest'] ?? '0') === '1')) class="rounded border-ivory-deep text-celestial">
                    <span>Auto-manifest Delhivery shipment &amp; generate AWB automatically when a Razorpay order is paid</span>
                </label>
            </div>

            <div class="flex flex-wrap items-center gap-3 pt-2" x-data="gatewayTester()">
                <button type="submit" class="btn-primary">Save Settings</button>
                <button type="button" @click="runTest(@js(route('admin.settings.test-razorpay')), 'razorpay')" :disabled="testing" class="btn-secondary !py-2.5 !px-4 text-xs">
                    Test Razorpay Connection
                </button>
                <button type="button" @click="runTest(@js(route('admin.settings.test-delhivery')), 'delhivery')" :disabled="testing" class="btn-secondary !py-2.5 !px-4 text-xs">
                    Test Delhivery API
                </button>
                <p x-show="msg" x-cloak class="w-full text-xs mt-1 px-3 py-2 rounded-xl border" :class="ok ? 'bg-emerald-50 border-emerald-200 text-emerald-800' : 'bg-red-50 border-red-200 text-red-700'" x-text="msg"></p>
            </div>
        </form>
    </div>

    <script>
        function gatewayTester() {
            return {
                testing: false,
                ok: false,
                msg: '',
                async runTest(url) {
                    this.testing = true;
                    this.msg = 'Testing connection...';
                    try {
                        const res = await fetch(url, {
                            method: 'POST',
                            headers: {
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
                            },
                        });
                        const data = await res.json();
                        this.ok = Boolean(data.ok);
                        this.msg = data.message || 'Check completed.';
                    } catch (e) {
                        this.ok = false;
                        this.msg = 'Network error while testing API connection.';
                    } finally {
                        this.testing = false;
                    }
                },
            };
        }
    </script>
@endsection
