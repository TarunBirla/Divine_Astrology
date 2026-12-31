<?php

namespace App\Http\Controllers;

use App\Http\Requests\CheckoutRequest;
use App\Models\Order;
use App\Models\Setting;
use App\Services\CartService;
use App\Services\CheckoutService;
use App\Services\DelhiveryService;
use App\Services\RazorpayService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Throwable;

class CheckoutController extends Controller
{
    public function __construct(
        private readonly CartService $cartService,
        private readonly CheckoutService $checkoutService,
        private readonly RazorpayService $razorpayService,
        private readonly DelhiveryService $delhiveryService
    ) {
    }

    public function index(Request $request): View|RedirectResponse
    {
        $shippingId = $request->integer('shipping_method_id') ?: null;
        $summary = $this->cartService->getSummary($shippingId);

        if ($summary['items']->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'Your bag is empty. Add items before proceeding to checkout.');
        }

        $stockIssues = $this->cartService->getStockIssues($summary['cart']);
        if ($stockIssues !== []) {
            return redirect()->route('cart.index')
                ->with('error', implode(' ', $stockIssues));
        }

        $user = Auth::user();
        $addresses = $user ? $user->addresses()->orderByDesc('is_default')->get() : collect();
        $upiId = Setting::getValue('manual_upi_id', 'divineastrology@upi');
        $bankDetails = Setting::getValue('manual_bank_details', '');
        $razorpay = $this->razorpayService->getConfig();
        $delhivery = $this->delhiveryService->getConfig();

        return view('pages.checkout', compact('summary', 'user', 'addresses', 'upiId', 'bankDetails', 'razorpay', 'delhivery'));
    }

    public function checkPincode(Request $request): JsonResponse
    {
        $pincode = trim((string) $request->query('pincode', ''));
        $result = $this->delhiveryService->checkPincodeServiceability($pincode);

        if (! empty($result['serviceable'])) {
            $summary = $this->cartService->getSummary();
            $weightGrams = max(150, ((int) ($summary['item_count'] ?? 1)) * 100);
            $rate = $this->delhiveryService->calculateShippingCharge($result['pincode'], $weightGrams);

            if (! empty($rate['ok']) && isset($rate['charge'])) {
                session([
                    'delhivery_shipping_quote' => [
                        'pincode' => $result['pincode'],
                        'charge' => (float) $rate['charge'],
                        'weight_grams' => $weightGrams,
                    ],
                ]);
                $result['delhivery_rate'] = (float) $rate['charge'];
            } else {
                session()->forget('delhivery_shipping_quote');
            }

            $updatedSummary = $this->cartService->getSummary();
            $result['totals'] = [
                'subtotal' => $updatedSummary['subtotal'],
                'discount_total' => $updatedSummary['discount_total'],
                'shipping_total' => $updatedSummary['shipping_total'],
                'tax_total' => $updatedSummary['tax_total'],
                'grand_total' => $updatedSummary['grand_total'],
            ];
        }

        return response()->json($result, ! empty($result['ok']) ? 200 : 422);
    }

    public function createRazorpayOrder(Request $request): JsonResponse
    {
        $shippingId = $request->integer('shipping_method_id') ?: null;
        $summary = $this->cartService->getSummary($shippingId);

        if ($summary['items']->isEmpty()) {
            return response()->json(['ok' => false, 'message' => 'Your cart is empty.'], 422);
        }

        $stockIssues = $this->cartService->getStockIssues($summary['cart']);
        if ($stockIssues !== []) {
            return response()->json(['ok' => false, 'message' => implode(' ', $stockIssues)], 422);
        }

        try {
            $rzpOrder = $this->razorpayService->createOrder(
                (float) $summary['grand_total'],
                'CU-' . now()->format('YmdHis') . '-' . Str::upper(Str::random(4)),
                ['brand' => 'Crystal Urja']
            );

            $demoPaymentId = null;
            $demoSignature = null;
            if (! empty($rzpOrder['is_demo'])) {
                $demoPaymentId = 'pay_demo_' . strtoupper(Str::random(14));
                $demoSignature = $this->razorpayService->signDemoPayment($rzpOrder['order_id'], $demoPaymentId);
            }

            return response()->json([
                'ok' => true,
                'order_id' => $rzpOrder['order_id'],
                'amount' => $rzpOrder['amount_paise'],
                'currency' => $rzpOrder['currency'],
                'key_id' => $rzpOrder['key_id'],
                'is_demo' => (bool) $rzpOrder['is_demo'],
                'demo_payment_id' => $demoPaymentId,
                'demo_signature' => $demoSignature,
            ]);
        } catch (Throwable $e) {
            return response()->json(['ok' => false, 'message' => $e->getMessage()], 422);
        }
    }

    public function verifyRazorpayPayment(CheckoutRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $rzpOrderId = trim((string) ($validated['razorpay_order_id'] ?? ''));
        $rzpPaymentId = trim((string) ($validated['razorpay_payment_id'] ?? ''));
        $rzpSignature = trim((string) ($validated['razorpay_signature'] ?? ''));

        if ($rzpOrderId === '' || $rzpPaymentId === '' || $rzpSignature === '') {
            return response()->json(['ok' => false, 'message' => 'Missing Razorpay payment confirmation fields.'], 422);
        }

        if (! $this->razorpayService->verifySignature($rzpOrderId, $rzpPaymentId, $rzpSignature)) {
            return response()->json(['ok' => false, 'message' => 'Razorpay payment signature verification failed.'], 422);
        }

        $rzpConfig = $this->razorpayService->getConfig();
        $gatewayDetails = $this->razorpayService->fetchPaymentDetails($rzpPaymentId);

        $validated['payment_method'] = 'razorpay';
        $validated['razorpay_verified'] = true;
        $validated['razorpay_mode'] = ! empty($rzpConfig['is_demo']) ? 'demo' : 'live';
        $validated['gateway_details'] = $gatewayDetails;

        $order = $this->checkoutService->placeOrder($validated);

        return response()->json([
            'ok' => true,
            'redirect_url' => route('order.success', $order->tracking_token),
        ]);
    }

    public function stockCheck(): \Illuminate\Http\JsonResponse
    {
        $issues = $this->cartService->getStockIssues();

        return response()->json([
            'ok' => $issues === [],
            'issues' => $issues,
        ]);
    }

    public function store(CheckoutRequest $request): RedirectResponse
    {
        $order = $this->checkoutService->placeOrder($request->validated());

        return redirect()->route('order.success', $order->tracking_token);
    }

    public function success(string $token): View
    {
        $order = Order::with(['items', 'payment'])
            ->where('tracking_token', $token)
            ->firstOrFail();

        return view('pages.order-success', compact('order'));
    }

    public function trackForm(Request $request): View
    {
        $order = null;
        $searched = false;

        if ($token = $request->input('token')) {
            $searched = true;
            $order = Order::with(['items', 'payment'])
                ->where('tracking_token', $token)
                ->first();
            if ($order) {
                $this->delhiveryService->refreshTrackingIfStale($order);
            }
        }

        return view('pages.track-order', compact('order', 'searched'));
    }

    public function trackSearch(Request $request): View
    {
        $validated = $request->validate([
            'order_number' => ['required', 'string', 'max:50'],
            'contact' => ['required', 'string', 'max:150'],
        ]);

        $contact = trim($validated['contact']);
        $order = Order::with(['items', 'payment'])
            ->where('order_number', strtoupper(trim($validated['order_number'])))
            ->where(function ($q) use ($contact) {
                $q->where('customer_email', strtolower($contact))
                    ->orWhere('customer_phone', $contact);
            })
            ->first();

        if ($order) {
            $this->delhiveryService->refreshTrackingIfStale($order);
        }

        return view('pages.track-order', [
            'order' => $order,
            'searched' => true,
        ]);
    }
}
