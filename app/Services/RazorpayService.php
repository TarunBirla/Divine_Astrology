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
        $envMode = trim((string) config('divine.razorpay.mode', 'demo'));
        $envKeyId = trim((string) config('divine.razorpay.key_id', 'rzp_test_CrystalUrjaDemo'));
        $envKeySecret = trim((string) config('divine.razorpay.key_secret', 'demo_secret_key_for_local_testing'));

        $mode = in_array($envMode, ['demo', 'live'], true) ? $envMode : 'demo';
        $keyId = $envKeyId;
        $keySecret = $envKeySecret;
        $envHasRealPair = ! $this->isPlaceholderPair($envKeyId, $envKeySecret)
            && (str_starts_with($envKeyId, 'rzp_live_') || str_starts_with($envKeyId, 'rzp_test_'))
            && strlen($envKeySecret) >= 12;
        $source = $envHasRealPair ? 'env' : 'placeholder';

        if (Schema::hasTable('settings')) {
            $dbEnabled = Setting::getValue('razorpay_enabled', '');
            if ($dbEnabled !== '') {
                $enabled = in_array(strtolower($dbEnabled), ['1', 'true', 'yes', 'on'], true);
            }

            $dbKey = trim((string) Setting::getValue('razorpay_key_id', ''));
            $dbSecret = trim((string) Setting::getValue('razorpay_key_secret', ''));
            $dbHasRealKey = $dbKey !== '' && ! $this->isPlaceholderKey($dbKey) && (str_starts_with($dbKey, 'rzp_live_') || str_starts_with($dbKey, 'rzp_test_'));
            $dbHasRealSecret = $dbSecret !== '' && ! $this->isPlaceholderSecret($dbSecret) && strlen($dbSecret) >= 12;
            $dbHasRealPair = $dbHasRealKey && $dbHasRealSecret;

            // Only override .env credentials when Database holds a complete valid Key + Secret pair
            if ($dbHasRealPair) {
                $keyId = $dbKey;
                $keySecret = $dbSecret;
                $source = 'database';
            }

            $dbMode = trim((string) Setting::getValue('razorpay_mode', ''));
            if (in_array($dbMode, ['demo', 'live'], true)) {
                if (! $dbHasRealPair && $envHasRealPair && $envMode === 'live') {
                    // Never allow a stale DB 'demo' flag to block real .env Razorpay credentials
                    $mode = 'live';
                } else {
                    $mode = $dbMode;
                }
            }
        }

        $isPlaceholder = $this->isPlaceholderPair($keyId, $keySecret);
        $hasValidPrefix = str_starts_with($keyId, 'rzp_live_') || str_starts_with($keyId, 'rzp_test_');
        $hasRealCredentials = ! $isPlaceholder && $hasValidPrefix && strlen($keySecret) >= 12;

        $fallbackReason = null;
        if ($mode !== 'live') {
            $fallbackReason = 'Gateway mode is currently set to demo.';
        } elseif ($isPlaceholder) {
            $fallbackReason = 'Placeholder Razorpay credentials detected (e.g. rzp_live_YOUR_KEY_ID / YOUR_LIVE_KEY_SECRET / Demo). Set actual keys from dashboard.razorpay.com.';
        } elseif (! $hasValidPrefix || strlen($keySecret) < 12) {
            $fallbackReason = 'Razorpay Key ID must start with rzp_live_ or rzp_test_ and Key Secret must be valid.';
        }

        if ($mode === 'live' && ! $hasRealCredentials) {
            $mode = 'demo';
        }

        return [
            'enabled' => $enabled,
            'mode' => $mode,
            'is_demo' => $mode !== 'live' || ! $hasRealCredentials,
            'is_test_key' => str_starts_with($keyId, 'rzp_test_') && ! $isPlaceholder,
            'is_placeholder' => $isPlaceholder,
            'source' => $source,
            'fallback_reason' => $fallbackReason,
            'key_id' => $keyId !== '' ? $keyId : 'rzp_test_CrystalUrjaDemo',
            'key_secret' => $keySecret !== '' ? $keySecret : 'demo_secret_key_for_local_testing',
        ];
    }

    private function isPlaceholderKey(string $keyId): bool
    {
        return $keyId === ''
            || stripos($keyId, 'YOUR_') !== false
            || stripos($keyId, 'CrystalUrjaDemo') !== false
            || stripos($keyId, 'placeholder') !== false;
    }

    private function isPlaceholderSecret(string $keySecret): bool
    {
        return $keySecret === ''
            || stripos($keySecret, 'YOUR_') !== false
            || stripos($keySecret, 'demo_secret') !== false
            || stripos($keySecret, 'placeholder') !== false;
    }

    private function isPlaceholderPair(string $keyId, string $keySecret): bool
    {
        return $this->isPlaceholderKey($keyId) || $this->isPlaceholderSecret($keySecret);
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

    public function testConnection(): array
    {
        $cfg = $this->getConfig();
        if (! $cfg['enabled']) {
            return ['ok' => false, 'message' => 'Razorpay gateway is disabled in Settings.'];
        }

        if (! empty($cfg['is_placeholder'])) {
            return [
                'ok' => false,
                'message' => 'Placeholder Razorpay keys detected. Enter your real Key ID (rzp_live_... or rzp_test_...) & Key Secret from dashboard.razorpay.com and save first.',
            ];
        }

        try {
            $response = Http::withBasicAuth($cfg['key_id'], $cfg['key_secret'])
                ->acceptJson()
                ->timeout(12)
                ->get('https://api.razorpay.com/v1/orders', ['count' => 1]);

            if ($response->successful()) {
                return [
                    'ok' => true,
                    'message' => 'Connected cleanly to Razorpay API (' . strtoupper($cfg['mode']) . ' mode, Key: ' . substr($cfg['key_id'], 0, 14) . '...).',
                ];
            }

            $err = $response->json('error.description') ?: ('HTTP ' . $response->status());

            return [
                'ok' => false,
                'message' => 'Razorpay authentication failed: ' . $err . '. Verify your Key ID & Key Secret match the same Razorpay mode.',
            ];
        } catch (\Throwable $e) {
            return [
                'ok' => false,
                'message' => 'Razorpay API connection error: ' . $e->getMessage(),
            ];
        }
    }
}
