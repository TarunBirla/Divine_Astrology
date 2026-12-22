<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\DelhiveryService;
use App\Services\RazorpayService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function index(): View
    {
        $settings = Setting::all()->pluck('value', 'key');
        $razorpayStatus = app(RazorpayService::class)->getConfig();
        $delhiveryStatus = app(DelhiveryService::class)->getConfig();

        return view('admin.settings.index', compact('settings', 'razorpayStatus', 'delhiveryStatus'));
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
            'delhivery_enabled' => ['nullable', 'boolean'],
            'delhivery_mode' => ['nullable', 'in:production,staging'],
            'delhivery_api_token' => ['nullable', 'string', 'max:150'],
            'delhivery_pickup_location' => ['nullable', 'string', 'max:120'],
            'delhivery_origin_pincode' => ['nullable', 'string', 'max:10'],
            'delhivery_auto_manifest' => ['nullable', 'boolean'],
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
            'delhivery_enabled' => 'shipping',
            'delhivery_mode' => 'shipping',
            'delhivery_api_token' => 'shipping',
            'delhivery_pickup_location' => 'shipping',
            'delhivery_origin_pincode' => 'shipping',
            'delhivery_auto_manifest' => 'shipping',
        ];

        $validated['razorpay_enabled'] = $request->boolean('razorpay_enabled') ? '1' : '0';
        $validated['razorpay_mode'] = $validated['razorpay_mode'] ?? 'demo';
        $validated['delhivery_enabled'] = $request->boolean('delhivery_enabled') ? '1' : '0';
        $validated['delhivery_mode'] = $validated['delhivery_mode'] ?? 'production';
        $validated['delhivery_auto_manifest'] = $request->boolean('delhivery_auto_manifest') ? '1' : '0';

        foreach ($validated as $key => $value) {
            if (in_array($key, ['razorpay_key_secret', 'delhivery_api_token'], true) && trim((string) $value) === '') {
                continue; // Preserve existing secret/token when left blank in admin form
            }
            Setting::setValue($key, (string) ($value ?? ''), $groups[$key] ?? 'general');
        }

        Artisan::call('config:clear');
        Artisan::call('cache:clear');

        return back()->with('success', 'Store settings saved and configuration cache refreshed.');
    }

    public function testRazorpay(): JsonResponse
    {
        $res = app(RazorpayService::class)->testConnection();

        return response()->json($res, ! empty($res['ok']) ? 200 : 422);
    }

    public function testDelhivery(): JsonResponse
    {
        $res = app(DelhiveryService::class)->testConnection();

        return response()->json($res, ! empty($res['ok']) ? 200 : 422);
    }
}
