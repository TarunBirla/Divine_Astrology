<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function index(): View
    {
        $settings = Setting::all()->pluck('value', 'key');

        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'site_name' => ['required', 'string', 'max:120'],
            'announcement_bar' => ['nullable', 'string', 'max:255'],
            'support_email' => ['required', 'email', 'max:150'],
            'support_phone' => ['nullable', 'string', 'max:30'],
            'store_address' => ['nullable', 'string', 'max:255'],
            'currency_code' => ['required', 'string', 'max:10'],
            'currency_symbol' => ['required', 'string', 'max:5'],
            'gst_percentage' => ['required', 'numeric', 'min:0', 'max:100'],
            'manual_upi_id' => ['nullable', 'string', 'max:120'],
            'manual_bank_details' => ['nullable', 'string', 'max:1000'],
            'razorpay_enabled' => ['nullable', 'boolean'],
            'razorpay_mode' => ['nullable', 'in:demo,live'],
            'razorpay_key_id' => ['nullable', 'string', 'max:120'],
            'razorpay_key_secret' => ['nullable', 'string', 'max:150'],
        ]);

        $groups = [
            'site_name' => 'general',
            'announcement_bar' => 'general',
            'support_email' => 'contact',
            'support_phone' => 'contact',
            'store_address' => 'contact',
            'currency_code' => 'commerce',
            'currency_symbol' => 'commerce',
            'gst_percentage' => 'commerce',
            'manual_upi_id' => 'payment',
            'manual_bank_details' => 'payment',
            'razorpay_enabled' => 'payment',
            'razorpay_mode' => 'payment',
            'razorpay_key_id' => 'payment',
            'razorpay_key_secret' => 'payment',
        ];

        $validated['razorpay_enabled'] = $request->boolean('razorpay_enabled') ? '1' : '0';
        $validated['razorpay_mode'] = $validated['razorpay_mode'] ?? 'demo';

        foreach ($validated as $key => $value) {
            if ($key === 'razorpay_key_secret' && trim((string) $value) === '') {
                continue; // Preserve existing secret when left blank in admin form
            }
            Setting::setValue($key, (string) ($value ?? ''), $groups[$key] ?? 'general');
        }

        return back()->with('success', 'Store settings saved successfully.');
    }
}
