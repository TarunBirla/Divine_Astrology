<?php

namespace App\Http\Controllers;

use App\Http\Requests\CheckoutRequest;
use App\Models\Order;
use App\Models\Setting;
use App\Services\CartService;
use App\Services\CheckoutService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function __construct(
        private readonly CartService $cartService,
        private readonly CheckoutService $checkoutService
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

        return view('pages.checkout', compact('summary', 'user', 'addresses', 'upiId', 'bankDetails'));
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

        return view('pages.track-order', [
            'order' => $order,
            'searched' => true,
        ]);
    }
}
