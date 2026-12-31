<?php

namespace App\Services;

use App\Models\DelhiveryLog;
use App\Models\Order;
use App\Models\Setting;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use RuntimeException;
use Throwable;

class DelhiveryService extends BaseService
{
    public const PRODUCTION_BASE_URL = 'https://track.delhivery.com';

    public const STAGING_BASE_URL = 'https://staging-express.delhivery.com';

    public function getConfig(): array
    {
        $enabled = (bool) config('divine.delhivery.enabled', true);
        $mode = (string) config('divine.delhivery.mode', 'production');
        $token = trim((string) config('divine.delhivery.api_token', ''));
        $pickupLocation = trim((string) config('divine.delhivery.pickup_location', 'Crystal Urja'));
        $originPincode = trim((string) config('divine.delhivery.origin_pincode', '302001'));
        $autoManifest = false;

        if (Schema::hasTable('settings')) {
            $dbEnabled = Setting::getValue('delhivery_enabled', '');
            if ($dbEnabled !== '') {
                $enabled = in_array(strtolower($dbEnabled), ['1', 'true', 'yes', 'on'], true);
            }

            $dbMode = trim((string) Setting::getValue('delhivery_mode', ''));
            if (in_array($dbMode, ['production', 'staging'], true)) {
                $mode = $dbMode;
            }

            $dbToken = trim((string) Setting::getValue('delhivery_api_token', ''));
            if ($dbToken !== '') {
                $token = $dbToken;
            }

            $dbPickup = trim((string) Setting::getValue('delhivery_pickup_location', ''));
            if ($dbPickup !== '' && ! $this->isPlaceholderPickup($dbPickup)) {
                $pickupLocation = $dbPickup;
            } elseif ($dbPickup !== '' && $this->isPlaceholderPickup($pickupLocation)) {
                $pickupLocation = $dbPickup;
            }

            $dbOrigin = trim((string) Setting::getValue('delhivery_origin_pincode', ''));
            if ($dbOrigin !== '') {
                $originPincode = $dbOrigin;
            }

            $dbAuto = Setting::getValue('delhivery_auto_manifest', '');
            if ($dbAuto !== '') {
                $autoManifest = in_array(strtolower($dbAuto), ['1', 'true', 'yes', 'on'], true);
            }
        }

        $baseUrl = $mode === 'staging' ? self::STAGING_BASE_URL : self::PRODUCTION_BASE_URL;
        $isPlaceholderPickup = $this->isPlaceholderPickup($pickupLocation);

        return [
            'enabled' => $enabled && $token !== '',
            'flag_enabled' => $enabled,
            'mode' => $mode,
            'base_url' => $baseUrl,
            'api_token' => $token,
            'pickup_location' => $pickupLocation !== '' ? $pickupLocation : 'Crystal Urja',
            'is_placeholder_pickup' => $isPlaceholderPickup,
            'origin_pincode' => $originPincode !== '' ? $originPincode : '302001',
            'auto_manifest' => $autoManifest,
        ];
    }

    private function isPlaceholderPickup(string $pickup): bool
    {
        return trim($pickup) === '' || stripos($pickup, 'YourRegisteredWarehouseName') !== false;
    }

    public function checkPincodeServiceability(string $pincode): array
    {
        $cleanPin = preg_replace('/\D+/', '', $pincode);
        if (strlen((string) $cleanPin) !== 6) {
            return [
                'ok' => false,
                'serviceable' => false,
                'pincode' => $pincode,
                'message' => 'Please enter a valid 6-digit Indian PIN code.',
            ];
        }

        $cfg = $this->getConfig();
        if (! $cfg['enabled']) {
            return [
                'ok' => false,
                'serviceable' => false,
                'pincode' => $cleanPin,
                'message' => 'Delhivery API token is not configured.',
            ];
        }

        $url = $cfg['base_url'] . '/c/api/pin-codes/json/';
        $requestPayload = ['filter_codes' => $cleanPin];

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Token ' . $cfg['api_token'],
                'Accept' => 'application/json',
            ])->timeout(15)->get($url, $requestPayload);

            $json = $response->json() ?? [];
            $postal = $json['delivery_codes'][0]['postal_code'] ?? null;

            $isEmbargo = $postal && ! empty($postal['remarks']) && stripos((string) $postal['remarks'], 'embargo') !== false;
            $prepaid = $postal && strtoupper((string) ($postal['pre_paid'] ?? '')) === 'Y';
            $cod = $postal && strtoupper((string) ($postal['cod'] ?? '')) === 'Y';
            $serviceable = $response->successful() && is_array($postal) && ! $isEmbargo && $prepaid;

            $this->writeLog(
                null,
                'serviceability',
                null,
                $cleanPin,
                $requestPayload,
                is_array($json) ? $json : [],
                $response->status(),
                $serviceable,
                $serviceable ? null : ($isEmbargo ? 'PIN code temporarily under embargo.' : 'Delivery not available or token rejected.')
            );

            if (! $response->successful()) {
                return [
                    'ok' => false,
                    'serviceable' => false,
                    'pincode' => $cleanPin,
                    'message' => 'Unable to verify PIN code with Delhivery right now (HTTP ' . $response->status() . ').',
                ];
            }

            if (! is_array($postal)) {
                return [
                    'ok' => true,
                    'serviceable' => false,
                    'pincode' => $cleanPin,
                    'message' => "PIN code {$cleanPin} is currently not serviceable via Delhivery Express.",
                ];
            }

            $city = (string) ($postal['city'] ?? $postal['district'] ?? '');
            $state = (string) ($postal['state_code'] ?? '');

            return [
                'ok' => true,
                'serviceable' => $serviceable,
                'pincode' => $cleanPin,
                'city' => $city,
                'state' => $state,
                'prepaid' => $prepaid,
                'cod' => $cod,
                'pickup' => strtoupper((string) ($postal['pickup'] ?? '')) === 'Y',
                'message' => $serviceable
                    ? "Delhivery Express delivery available for {$cleanPin}" . ($city !== '' ? " ({$city}" . ($state !== '' ? ", {$state}" : '') . ')' : '') . '.'
                    : ($isEmbargo
                        ? "PIN code {$cleanPin} is temporarily restricted (embargo)."
                        : "Prepaid delivery is not active for PIN code {$cleanPin}."),
            ];
        } catch (Throwable $e) {
            $this->writeLog(null, 'serviceability', null, $cleanPin, $requestPayload, null, null, false, $e->getMessage());

            return [
                'ok' => false,
                'serviceable' => false,
                'pincode' => $cleanPin,
                'message' => 'Delhivery serviceability request timed out. Please try again.',
            ];
        }
    }

    public function calculateShippingCharge(string $destPincode, int $weightGrams = 150): array
    {
        $cleanPin = preg_replace('/\D+/', '', $destPincode);
        if (strlen((string) $cleanPin) !== 6) {
            return ['ok' => false, 'charge' => null, 'message' => 'Invalid 6-digit PIN code.'];
        }

        $cfg = $this->getConfig();
        if (! $cfg['enabled']) {
            return ['ok' => false, 'charge' => null, 'message' => 'Delhivery API is not configured.'];
        }

        $weight = max(150, $weightGrams);
        $query = [
            'md' => 'S',
            'ss' => 'Delivered',
            'd_pin' => $cleanPin,
            'o_pin' => $cfg['origin_pincode'],
            'cgm' => $weight,
            'pt' => 'Pre-paid',
            'cod' => 0,
        ];

        $url = $cfg['base_url'] . '/api/kinko/v1/invoice/charges/.json';

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Token ' . $cfg['api_token'],
                'Accept' => 'application/json',
            ])->timeout(15)->get($url, $query);

            $json = $response->json() ?? [];
            $first = is_array($json) && isset($json[0]) && is_array($json[0]) ? $json[0] : (is_array($json) ? $json : []);
            $rawAmount = $first['total_amount'] ?? ($first['gross_amount'] ?? null);
            $ok = $response->successful() && is_numeric($rawAmount) && (float) $rawAmount > 0;
            $charge = $ok ? (float) ceil(round((float) $rawAmount, 2)) : null;

            $this->writeLog(
                null,
                'rate_quote',
                null,
                $cleanPin,
                $query,
                is_array($json) ? $json : [],
                $response->status(),
                $ok,
                $ok ? null : 'Unable to parse Delhivery shipping rate.'
            );

            return [
                'ok' => $ok,
                'charge' => $charge,
                'pincode' => $cleanPin,
                'weight_grams' => $weight,
            ];
        } catch (Throwable $e) {
            $this->writeLog(null, 'rate_quote', null, $cleanPin, $query, null, null, false, $e->getMessage());

            return ['ok' => false, 'charge' => null, 'message' => $e->getMessage()];
        }
    }

    public function createShipment(Order $order): array
    {
        $cfg = $this->getConfig();
        if (! $cfg['enabled']) {
            throw new RuntimeException('Delhivery API token is not configured in Settings.');
        }

        if (! empty($cfg['is_placeholder_pickup'])) {
            throw new RuntimeException('Please enter your exact registered Delhivery Warehouse / Pickup Location Name in Admin → Settings or .env (DELHIVERY_PICKUP_LOCATION) before manifesting shipments.');
        }

        $order->loadMissing(['items', 'payment']);

        $totalQty = max(1, (int) $order->items->sum('quantity'));
        $productsDesc = $order->items->pluck('product_name')->take(4)->implode(', ');
        if ($productsDesc === '') {
            $productsDesc = 'Natural Healing Crystals & Spiritual Accessories';
        }

        $fullAddress = trim($order->shipping_address_line_1 . ($order->shipping_address_line_2 ? ', ' . $order->shipping_address_line_2 : ''));

        $payloadData = [
            'shipments' => [
                [
                    'name' => $order->customer_name,
                    'add' => $fullAddress,
                    'pin' => preg_replace('/\D+/', '', (string) $order->shipping_postal_code),
                    'city' => $order->shipping_city,
                    'state' => $order->shipping_state,
                    'country' => $order->shipping_country ?: 'India',
                    'phone' => preg_replace('/\D+/', '', (string) $order->customer_phone),
                    'order' => $order->order_number,
                    'payment_mode' => 'Prepaid',
                    'products_desc' => mb_substr($productsDesc, 0, 180),
                    'total_amount' => number_format((float) $order->grand_total, 2, '.', ''),
                    'cod_amount' => '0',
                    'quantity' => (string) $totalQty,
                    'weight' => (string) max(150, $totalQty * 100),
                    'shipment_width' => '12',
                    'shipment_height' => '8',
                    'shipment_length' => '14',
                    'shipping_mode' => 'Surface',
                    'address_type' => 'home',
                ],
            ],
            'pickup_location' => [
                'name' => $cfg['pickup_location'],
            ],
        ];

        $url = $cfg['base_url'] . '/api/cmu/create.json';

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Token ' . $cfg['api_token'],
                'Accept' => 'application/json',
            ])->asForm()->timeout(20)->post($url, [
                'format' => 'json',
                'data' => json_encode($payloadData, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            ]);

            $json = $response->json() ?? [];
            $pkg = $json['packages'][0] ?? [];
            $waybill = (string) ($pkg['waybill'] ?? $json['upload_wbn'] ?? '');
            $pkgSuccess = ! empty($json['success']) || (($pkg['status'] ?? '') === 'Success' && $waybill !== '');

            $errMsg = null;
            if (! $response->successful() || ! $pkgSuccess || $waybill === '') {
                $remarks = is_array($pkg['remarks'] ?? null) ? implode(' ', $pkg['remarks']) : ($pkg['remarks'] ?? null);
                $errMsg = (string) ($remarks ?: ($json['rmk'] ?? $json['error'] ?? 'Delhivery shipment manifestation failed.'));
            }

            $this->writeLog(
                $order->id,
                'manifest',
                $waybill !== '' ? $waybill : null,
                $order->shipping_postal_code,
                $payloadData,
                is_array($json) ? $json : [],
                $response->status(),
                $errMsg === null && $waybill !== '',
                $errMsg
            );

            if ($errMsg !== null || $waybill === '') {
                throw new RuntimeException($errMsg ?: 'Delhivery did not return a waybill number.');
            }

            $update = [
                'courier_name' => 'Delhivery',
                'tracking_number' => $waybill,
                'delhivery_waybill' => $waybill,
                'delhivery_status' => 'Manifested',
                'delhivery_tracking_data' => $json,
                'manifested_at' => now(),
            ];

            if (in_array($order->status, ['pending', 'confirmed', 'processing'], true)) {
                $update['status'] = 'packed';
            }

            $order->update($update);

            return [
                'ok' => true,
                'waybill' => $waybill,
                'status' => 'Manifested',
                'response' => $json,
            ];
        } catch (RuntimeException $e) {
            throw $e;
        } catch (Throwable $e) {
            $this->writeLog($order->id, 'manifest', null, $order->shipping_postal_code, $payloadData, null, null, false, $e->getMessage());
            throw new RuntimeException('Delhivery manifest connection failed: ' . $e->getMessage());
        }
    }

    public function trackShipment(Order $order): array
    {
        $cfg = $this->getConfig();
        if (! $cfg['enabled']) {
            throw new RuntimeException('Delhivery API token is not configured in Settings.');
        }

        $waybill = trim((string) ($order->delhivery_waybill ?: $order->tracking_number));
        $query = $waybill !== ''
            ? ['waybill' => $waybill]
            : ['ref_ids' => $order->order_number];

        $url = $cfg['base_url'] . '/api/v1/packages/json/';

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Token ' . $cfg['api_token'],
                'Accept' => 'application/json',
            ])->timeout(15)->get($url, $query);

            $json = $response->json() ?? [];
            $shipment = $json['ShipmentData'][0]['Shipment'] ?? null;

            if (! $response->successful() || ! is_array($shipment)) {
                $errMsg = (string) ($json['Error'] ?? 'No active Delhivery tracking record found yet.');
                $this->writeLog($order->id, 'track', $waybill !== '' ? $waybill : null, $order->shipping_postal_code, $query, is_array($json) ? $json : [], $response->status(), false, $errMsg);

                throw new RuntimeException($errMsg);
            }

            $awb = (string) ($shipment['AWB'] ?? $waybill);
            $statusObj = $shipment['Status'] ?? [];
            $statusName = (string) ($statusObj['Status'] ?? 'In Progress');
            $location = (string) ($statusObj['StatusLocation'] ?? '');
            $scans = is_array($shipment['Scans'] ?? null) ? $shipment['Scans'] : [];

            $this->writeLog($order->id, 'track', $awb, $order->shipping_postal_code, $query, $json, $response->status(), true, null);

            $update = [
                'courier_name' => 'Delhivery',
                'tracking_number' => $awb !== '' ? $awb : $order->tracking_number,
                'delhivery_waybill' => $awb !== '' ? $awb : $order->delhivery_waybill,
                'delhivery_status' => $statusName,
                'delhivery_last_location' => $location !== '' ? $location : null,
                'delhivery_tracked_at' => now(),
                'delhivery_tracking_data' => $shipment,
            ];

            $lowerStatus = strtolower($statusName);
            if (str_contains($lowerStatus, 'delivered') && $order->status !== 'delivered') {
                $update['status'] = 'delivered';
                $update['delivered_at'] = $order->delivered_at ?? now();
            } elseif ((str_contains($lowerStatus, 'in transit') || str_contains($lowerStatus, 'dispatched') || str_contains($lowerStatus, 'out for delivery')) && ! in_array($order->status, ['shipped', 'delivered', 'cancelled', 'returned'], true)) {
                $update['status'] = 'shipped';
                $update['shipped_at'] = $order->shipped_at ?? now();
            }

            $order->update($update);

            return [
                'ok' => true,
                'waybill' => $awb,
                'status' => $statusName,
                'location' => $location,
                'instructions' => (string) ($statusObj['Instructions'] ?? ''),
                'scans' => $scans,
            ];
        } catch (RuntimeException $e) {
            throw $e;
        } catch (Throwable $e) {
            $this->writeLog($order->id, 'track', $waybill !== '' ? $waybill : null, $order->shipping_postal_code, $query, null, null, false, $e->getMessage());
            throw new RuntimeException('Delhivery tracking lookup failed: ' . $e->getMessage());
        }
    }

    private function writeLog(
        ?int $orderId,
        string $action,
        ?string $waybill,
        ?string $pincode,
        ?array $requestPayload,
        ?array $responsePayload,
        ?int $httpStatus,
        bool $isSuccess,
        ?string $errorMessage
    ): void {
        if (! Schema::hasTable('delhivery_logs')) {
            return;
        }

        DelhiveryLog::create([
            'order_id' => $orderId,
            'action' => $action,
            'waybill' => $waybill,
            'pincode' => $pincode,
            'request_payload' => $requestPayload,
            'response_payload' => $responsePayload,
            'http_status' => $httpStatus,
            'is_success' => $isSuccess,
            'error_message' => $errorMessage,
        ]);
    }

    public function testConnection(): array
    {
        $cfg = $this->getConfig();
        if (! $cfg['enabled']) {
            return [
                'ok' => false,
                'message' => 'Delhivery API is disabled or API token is missing.',
            ];
        }

        $pinCheck = $this->checkPincodeServiceability($cfg['origin_pincode']);
        if (empty($pinCheck['ok'])) {
            return [
                'ok' => false,
                'message' => $pinCheck['message'] ?? 'Unable to connect to Delhivery API.',
            ];
        }

        $pickupNote = ! empty($cfg['is_placeholder_pickup'])
            ? ' Warning: Pickup Warehouse is still placeholder ("YourRegisteredWarehouseName") — set your exact warehouse name before manifesting orders.'
            : ' Pickup Warehouse: ' . $cfg['pickup_location'] . '.';

        return [
            'ok' => true,
            'message' => 'Delhivery ' . strtoupper($cfg['mode']) . ' API connected! Origin PIN ' . $cfg['origin_pincode'] . ' verified.' . $pickupNote,
        ];
    }

    public function refreshTrackingIfStale(Order $order, int $minutes = 15): void
    {
        if (empty($order->delhivery_waybill) && empty($order->tracking_number)) {
            return;
        }

        $cfg = $this->getConfig();
        if (! $cfg['enabled']) {
            return;
        }

        if ($order->delhivery_tracked_at && $order->delhivery_tracked_at->gt(now()->subMinutes($minutes))) {
            return;
        }

        try {
            $this->trackShipment($order);
            $order->refresh();
        } catch (Throwable $e) {
            // Non-blocking refresh for customer/public views
        }
    }
}
