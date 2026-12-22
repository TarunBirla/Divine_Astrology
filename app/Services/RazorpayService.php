<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use RuntimeException;

class RazorpayService extends BaseService
{
    public function getConfig(): array
    {
        $enabled = (bool) config('divine.razorpay.enabled', true);
        $mode = (string) config('divine.razorpay.mode', 'demo');
        $keyId = (string) config('divine.razorpay.key_id', 'rzp_test_CrystalUrjaDemo');
        $keySecret = (string) config('divine.razorpay.key_secret', 'demo_secret_key_for_local_testing');

        if (Schema::hasTable('settings')) {
            $dbEnabled = Setting::getValue('razorpay_enabled', '');
            if ($dbEnabled !== '') {
                $enabled = in_array(strtolower($dbEnabled), ['1', 'true', 'yes', 'on'], true);
            }

            $dbMode = trim((string) Setting::getValue('razorpay_mode', ''));
            if (in_array($dbMode, ['demo', 'live'], true)) {
                $mode = $dbMode;
            }

            $dbKey = trim((string) Setting::getValue('razorpay_key_id', ''));
            if ($dbKey !== '') {
                $keyId = $dbKey;
            }

            $dbSecret = trim((string) Setting::getValue('razorpay_key_secret', ''));
            if ($dbSecret !== '') {
                $keySecret = $dbSecret;
            }
        }

        $isPlaceholder = $keyId === ''
            || $keySecret === ''
            || str_contains($keyId, 'YOUR_')
            || str_contains($keySecret, 'YOUR_')
            || str_contains($keyId, 'Demo')
            || str_contains($keySecret, 'demo_secret');

        $hasRealCredentials = ! $isPlaceholder
            && (str_starts_with($keyId, 'rzp_live_') || str_starts_with($keyId, 'rzp_test_'))
            && strlen($keySecret) >= 12;

        if ($mode === 'live' && ! $hasRealCredentials) {
            $mode = 'demo';
        }

        return [
            'enabled' => $enabled,
            'mode' => $mode,
            'is_demo' => $mode !== 'live' || ! $hasRealCredentials,
            'is_placeholder' => $isPlaceholder,
            'key_id' => $keyId !== '' ? $keyId : 'rzp_test_CrystalUrjaDemo',
            'key_secret' => $keySecret !== '' ? $keySecret : 'demo_secret_key_for_local_testing',
        ];
    }

    public function createOrder(float $amountInr, string $receipt, array $notes = []): array
    {
        $cfg = $this->getConfig();
        if (! $cfg['enabled']) {
            throw new RuntimeException('Razorpay payment is currently disabled.');
        }

        $amountPaise = (int) round($amountInr * 100);
        if ($amountPaise < 100) {
            throw new RuntimeException('Minimum payable amount for Razorpay is ₹1.00.');
        }

        if ($cfg['is_demo']) {
            $orderId = 'order_demo_' . strtoupper(Str::random(14));

            return [
                'order_id' => $orderId,
                'amount_paise' => $amountPaise,
                'currency' => config('divine.currency', 'INR'),
                'key_id' => $cfg['key_id'],
                'is_demo' => true,
            ];
        }

        $response = Http::withBasicAuth($cfg['key_id'], $cfg['key_secret'])
            ->acceptJson()
            ->timeout(15)
            ->post('https://api.razorpay.com/v1/orders', [
                'amount' => $amountPaise,
                'currency' => config('divine.currency', 'INR'),
                'receipt' => Str::limit($receipt, 40, ''),
                'payment_capture' => 1,
                'notes' => $notes,
            ]);

        if (! $response->successful()) {
            $errMsg = $response->json('error.description') ?: 'Could not create Razorpay order. Please check your Razorpay API keys.';
            if ($response->status() === 401 || stripos((string) $errMsg, 'Authentication failed') !== false) {
                $errMsg = 'Razorpay Authentication failed: Please verify your actual Key ID and Key Secret in Admin → Settings (or .env) and visit /clear-cache.';
            }
            throw new RuntimeException($errMsg);
        }

        $json = $response->json();

        return [
            'order_id' => (string) ($json['id'] ?? ''),
            'amount_paise' => (int) ($json['amount'] ?? $amountPaise),
            'currency' => (string) ($json['currency'] ?? 'INR'),
            'key_id' => $cfg['key_id'],
            'is_demo' => false,
        ];
    }

    public function verifySignature(string $razorpayOrderId, string $razorpayPaymentId, string $signature): bool
    {
        $cfg = $this->getConfig();

        if ($cfg['is_demo'] && str_starts_with($razorpayOrderId, 'order_demo_')) {
            $expected = hash_hmac('sha256', $razorpayOrderId . '|' . $razorpayPaymentId, $cfg['key_secret']);

            return hash_equals($expected, $signature);
        }

        $expected = hash_hmac('sha256', $razorpayOrderId . '|' . $razorpayPaymentId, $cfg['key_secret']);

        return hash_equals($expected, $signature);
    }

    public function signDemoPayment(string $razorpayOrderId, string $razorpayPaymentId): string
    {
        $cfg = $this->getConfig();

        return hash_hmac('sha256', $razorpayOrderId . '|' . $razorpayPaymentId, $cfg['key_secret']);
    }

    /**
     * Fetches captured payment metadata from Razorpay Payments API in Live/Test mode
     * so we can store exact payment channel (upi/card/netbanking/wallet), VPA, or bank details.
     */
    public function fetchPaymentDetails(string $razorpayPaymentId): array
    {
        $cfg = $this->getConfig();

        if ($cfg['is_demo'] || str_starts_with($razorpayPaymentId, 'pay_demo_')) {
            return [
                'id' => $razorpayPaymentId,
                'method' => 'demo_upi',
                'status' => 'captured',
                'mode' => 'demo',
            ];
        }

        try {
            $response = Http::withBasicAuth($cfg['key_id'], $cfg['key_secret'])
                ->acceptJson()
                ->timeout(10)
                ->get('https://api.razorpay.com/v1/payments/' . urlencode($razorpayPaymentId));

            if ($response->successful()) {
                $json = $response->json();

                return is_array($json) ? ($json + ['mode' => 'live']) : ['mode' => 'live'];
            }
        } catch (\Throwable $e) {
            // Signature verification already succeeded; gracefully degrade metadata fetch.
        }

        return ['id' => $razorpayPaymentId, 'mode' => $cfg['mode']];
    }
}
