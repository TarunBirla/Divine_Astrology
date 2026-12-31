<?php

namespace App\Services;

use App\Mail\OrderAdminStockAlertMail;
use App\Mail\OrderCustomerConfirmationMail;
use App\Models\Address;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\PaymentTransaction;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Throwable;

class CheckoutService extends BaseService
{
    public function __construct(
        private readonly CartService $cartService,
        private readonly CouponService $couponService,
        private readonly InventoryService $inventoryService
    ) {
    }

    public function placeOrder(array $data): Order
    {
        return DB::transaction(function () use ($data) {
            $shippingMethodId = isset($data['shipping_method_id']) ? (int) $data['shipping_method_id'] : null;
            $summary = $this->cartService->getSummary($shippingMethodId);

            if ($summary['items']->isEmpty()) {
                throw ValidationException::withMessages(['cart' => 'Your bag is empty.']);
            }

            $user = Auth::user();
            if ($user && ! User::whereKey($user->id)->exists()) {
                Auth::logout();
                $user = null;
            }
            $isGuest = $user === null;
            $newlyRegistered = false;
            $normalizedEmail = strtolower(trim($data['customer_email']));

            // Auto-register customer BEFORE creating the order when checking out as guest
            if ($isGuest) {
                $existingUser = User::where('email', $normalizedEmail)->first();

                if ($existingUser) {
                    if (! $existingUser->is_admin) {
                        $user = $existingUser;
                        $isGuest = false;
                        session()->flash('existing_account_linked', [
                            'email' => $normalizedEmail,
                        ]);
                    }
                } else {
                    $hasCustomPassword = ! empty($data['create_account']) && ! empty($data['account_password']);
                    $plainPassword = $hasCustomPassword
                        ? $data['account_password']
                        : (string) config('divine.default_customer_password', 'Divine@123');

                    $user = User::create([
                        'name' => $data['customer_name'],
                        'email' => $normalizedEmail,
                        'phone' => $data['customer_phone'],
                        'password' => Hash::make($plainPassword),
                        'is_admin' => false,
                        'is_active' => true,
                    ]);

                    Auth::login($user);
                    $isGuest = false;
                    $newlyRegistered = true;

                    session()->flash('guest_auto_registered', [
                        'email' => $normalizedEmail,
                        'password' => $plainPassword,
                        'is_custom_password' => $hasCustomPassword,
                    ]);
                }
            }

            // Re-validate coupon using customer email if guest
            $discountTotal = $summary['discount_total'];
            $coupon = $summary['coupon'];
            if ($coupon) {
                $coupon = $this->couponService->validateForSubtotal(
                    $coupon->code,
                    $summary['subtotal'],
                    $user?->id,
                    $normalizedEmail
                );
                $discountTotal = $this->couponService->calculateDiscount($coupon, $summary['subtotal']);
            }

            // Save address automatically for newly auto-registered customer, or when requested by logged-in user
            if ($user && ($newlyRegistered || ! empty($data['save_address']))) {
                Address::create([
                    'user_id' => $user->id,
                    'label' => 'Checkout Address',
                    'full_name' => $data['customer_name'],
                    'phone' => $data['customer_phone'],
                    'address_line_1' => $data['shipping_address_line_1'],
                    'address_line_2' => $data['shipping_address_line_2'] ?? null,
                    'city' => $data['shipping_city'],
                    'state' => $data['shipping_state'],
                    'postal_code' => $data['shipping_postal_code'],
                    'country' => $data['shipping_country'] ?? 'India',
                    'is_default' => $user->addresses()->count() === 0,
                ]);
            }

            $orderPayload = [
                'order_number' => $this->generateOrderNumber(),
                'tracking_token' => Str::random(64),
                'user_id' => $user?->id,
                'is_guest' => $isGuest,
                'customer_name' => $data['customer_name'],
                'customer_email' => strtolower($data['customer_email']),
                'customer_phone' => $data['customer_phone'],
                'shipping_address_line_1' => $data['shipping_address_line_1'],
                'shipping_address_line_2' => $data['shipping_address_line_2'] ?? null,
                'shipping_city' => $data['shipping_city'],
                'shipping_state' => $data['shipping_state'],
                'shipping_postal_code' => $data['shipping_postal_code'],
                'shipping_country' => $data['shipping_country'] ?? 'India',
                'coupon_id' => $coupon?->id,
                'coupon_code' => $coupon?->code,
                'shipping_method_id' => $summary['selected_shipping']?->id,
                'shipping_method_name' => $summary['selected_shipping']?->name ?? 'Standard Delivery',
                'subtotal' => $summary['subtotal'],
                'discount_total' => $discountTotal,
                'shipping_total' => $summary['shipping_total'],
                'tax_total' => $summary['tax_total'],
                'grand_total' => $summary['grand_total'],
                'currency' => config('divine.currency', 'INR'),
                'status' => 'pending',
                'customer_notes' => $data['customer_notes'] ?? null,
            ];

            try {
                $order = Order::create($orderPayload);
            } catch (\Illuminate\Database\QueryException $e) {
                if (($orderPayload['user_id'] ?? null) !== null && str_contains($e->getMessage(), 'orders_user_id_foreign')) {
                    $orderPayload['user_id'] = null;
                    $orderPayload['is_guest'] = true;
                    $order = Order::create($orderPayload);
                } else {
                    throw $e;
                }
            }

            $stockReport = [];

            foreach ($summary['items'] as $cartItem) {
                $product = $cartItem->product;
                $variant = $cartItem->variant;
                $unitPrice = $cartItem->live_unit_price;

                $this->inventoryService->deductStock($product, $variant, $cartItem->quantity, $order);

                $remainingStock = $variant
                    ? (int) $variant->fresh()->stock_quantity
                    : (int) $product->fresh()->stock_quantity;

                $stockReport[] = [
                    'name' => $product->name,
                    'variant' => $variant?->name,
                    'sku' => $variant ? $variant->sku : $product->sku,
                    'ordered_qty' => $cartItem->quantity,
                    'remaining_stock' => $remainingStock,
                    'line_total' => round($unitPrice * $cartItem->quantity, 2),
                ];

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'product_variant_id' => $variant?->id,
                    'product_name' => $product->name,
                    'sku' => $variant ? $variant->sku : $product->sku,
                    'variant_name' => $variant?->name,
                    'variant_attributes' => $variant?->attributes,
                    'unit_price' => $unitPrice,
                    'quantity' => $cartItem->quantity,
                    'line_total' => round($unitPrice * $cartItem->quantity, 2),
                ]);
            }

            if ($coupon && $discountTotal > 0) {
                $this->couponService->recordUsage($coupon, $order, $discountTotal);
            }

            $isRazorpayPaid = ($data['payment_method'] === 'razorpay' && ! empty($data['razorpay_verified']));
            $paymentStatus = $isRazorpayPaid ? 'paid' : 'pending';
            $txnRef = $data['transaction_reference'] ?? null;
            $gatewayDetails = is_array($data['gateway_details'] ?? null) ? $data['gateway_details'] : [];
            $gatewayMode = $isRazorpayPaid ? (string) ($data['razorpay_mode'] ?? ($gatewayDetails['mode'] ?? 'live')) : 'manual';
            $gatewayName = $data['payment_method'] === 'razorpay' ? 'razorpay' : 'manual';
            $gatewayMethod = $gatewayDetails['method'] ?? ($data['payment_method'] === 'razorpay' ? null : $data['payment_method']);

            if ($isRazorpayPaid && ! empty($data['razorpay_payment_id'])) {
                $txnRef = trim($data['razorpay_payment_id'] . (! empty($data['razorpay_order_id']) ? ' | ' . $data['razorpay_order_id'] : ''));
                $order->update(['status' => 'confirmed']);
            }

            $payment = Payment::create([
                'order_id' => $order->id,
                'payment_method' => $data['payment_method'],
                'gateway_name' => $gatewayName,
                'gateway_mode' => $gatewayMode,
                'transaction_reference' => $txnRef,
                'gateway_order_id' => $data['razorpay_order_id'] ?? null,
                'gateway_payment_id' => $data['razorpay_payment_id'] ?? null,
                'gateway_method' => $gatewayMethod,
                'amount' => $order->grand_total,
                'currency' => $order->currency,
                'status' => $paymentStatus,
                'paid_at' => $isRazorpayPaid ? now() : null,
                'notes' => $isRazorpayPaid
                    ? ('Paid online via Razorpay (' . strtoupper($gatewayMode) . ($gatewayMethod ? ' • ' . strtoupper((string) $gatewayMethod) : '') . ').')
                    : 'Awaiting manual payment verification by admin.',
                'gateway_payload' => $gatewayDetails !== [] ? $gatewayDetails : null,
            ]);

            PaymentTransaction::create([
                'payment_id' => $payment->id,
                'previous_status' => null,
                'new_status' => $paymentStatus,
                'transaction_reference' => $payment->transaction_reference,
                'gateway_name' => $gatewayName,
                'gateway_mode' => $gatewayMode,
                'amount' => $order->grand_total,
                'currency' => $order->currency,
                'note' => $isRazorpayPaid
                    ? 'Razorpay payment verified and captured (' . strtoupper($gatewayMode) . ').'
                    : 'Order placed; payment initialized as pending.',
                'metadata' => $gatewayDetails !== [] ? $gatewayDetails : null,
                'acted_by' => $user?->id,
            ]);

            $this->cartService->clearCart($summary['cart']);

            $loadedOrder = $order->load(['items', 'payment']);

            DB::afterCommit(function () use ($loadedOrder, $stockReport, $isRazorpayPaid) {
                if ($isRazorpayPaid) {
                    try {
                        $delhivery = app(DelhiveryService::class);
                        $dlvCfg = $delhivery->getConfig();
                        if (! empty($dlvCfg['enabled']) && ! empty($dlvCfg['auto_manifest']) && empty($dlvCfg['is_placeholder_pickup'])) {
                            $delhivery->createShipment($loadedOrder);
                        }
                    } catch (Throwable $e) {
                        Log::warning('Delhivery auto-manifest skipped: ' . $e->getMessage(), [
                            'order_number' => $loadedOrder->order_number,
                        ]);
                    }
                }

                $rawAdmins = (string) config('divine.admin_mail', 'vippul.vasudeva@crystalurja.in,ankita.garg@crystalurja.in');
                $adminEmails = array_values(array_filter(
                    array_map('trim', explode(',', $rawAdmins)),
                    fn (string $email) => filter_var($email, FILTER_VALIDATE_EMAIL) !== false
                ));

                try {
                    if (! empty($loadedOrder->customer_email)) {
                        Mail::to($loadedOrder->customer_email)->send(new OrderCustomerConfirmationMail($loadedOrder));
                    }
                    if ($adminEmails !== []) {
                        Mail::to($adminEmails)->send(new OrderAdminStockAlertMail($loadedOrder, $stockReport));
                    }
                } catch (Throwable $e) {
                    Log::warning('Order notification email failed: ' . $e->getMessage(), [
                        'order_number' => $loadedOrder->order_number,
                    ]);
                }
            });

            return $loadedOrder;
        });
    }

    private function generateOrderNumber(): string
    {
        do {
            $code = 'DA-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6));
        } while (Order::where('order_number', $code)->exists());

        return $code;
    }
}
