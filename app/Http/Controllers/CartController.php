<?php

namespace App\Http\Controllers;

use App\Services\CartService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CartController extends Controller
{
    public function __construct(private readonly CartService $cartService)
    {
    }

    public function index(): View
    {
        $summary = $this->cartService->getSummary();

        return view('pages.cart', compact('summary'));
    }

    public function drawer(): JsonResponse
    {
        return response()->json($this->formatDrawerPayload($this->cartService->getSummary()));
    }

    public function add(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'product_variant_id' => ['nullable', 'integer', 'exists:product_variants,id'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:50'],
            'buy_now' => ['nullable', 'boolean'],
        ]);

        try {
            $this->cartService->addItem(
                (int) $validated['product_id'],
                isset($validated['product_variant_id']) ? (int) $validated['product_variant_id'] : null,
                (int) ($validated['quantity'] ?? 1)
            );
        } catch (ValidationException $e) {
            if ($request->expectsJson()) {
                return response()->json(['message' => $e->getMessage(), 'errors' => $e->errors()], 422);
            }

            return back()->withErrors($e->errors());
        }

        if ($request->boolean('buy_now')) {
            return redirect()->route('checkout.index');
        }

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Added to your Sacred Bag.',
                'drawer' => $this->formatDrawerPayload($this->cartService->getSummary()),
            ]);
        }

        return back()->with('success', 'Item added to your Sacred Bag.');
    }

    public function updateItem(Request $request, int $item): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:0', 'max:50'],
        ]);

        try {
            $this->cartService->updateItemQuantity($item, (int) $validated['quantity']);
        } catch (ValidationException $e) {
            if ($request->expectsJson()) {
                return response()->json(['message' => $e->getMessage(), 'errors' => $e->errors()], 422);
            }

            return back()->withErrors($e->errors());
        }

        if ($request->expectsJson()) {
            return response()->json([
                'drawer' => $this->formatDrawerPayload($this->cartService->getSummary()),
            ]);
        }

        return back()->with('success', 'Bag updated.');
    }

    public function removeItem(Request $request, int $item): JsonResponse|RedirectResponse
    {
        $this->cartService->removeItem($item);

        if ($request->expectsJson()) {
            return response()->json([
                'drawer' => $this->formatDrawerPayload($this->cartService->getSummary()),
            ]);
        }

        return back()->with('success', 'Item removed from your bag.');
    }

    public function applyCoupon(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'coupon_code' => ['required', 'string', 'max:50'],
        ]);

        $this->cartService->applyCoupon($validated['coupon_code']);

        return back()->with('success', 'Coupon applied successfully.');
    }

    public function removeCoupon(): RedirectResponse
    {
        $this->cartService->removeCoupon();

        return back()->with('success', 'Coupon removed.');
    }

    private function formatDrawerPayload(array $summary): array
    {
        return [
            'item_count' => $summary['item_count'],
            'subtotal' => $summary['subtotal'],
            'discount_total' => $summary['discount_total'],
            'shipping_total' => $summary['shipping_total'] ?? 0,
            'tax_total' => $summary['tax_total'] ?? 0,
            'grand_total' => $summary['grand_total'],
            'items' => $summary['items']->map(fn ($item) => [
                'id' => $item->id,
                'name' => $item->product->name,
                'variant_name' => $item->variant?->name,
                'url' => route('product.show', $item->product->slug),
                'image' => $item->product->primaryImage?->url,
                'quantity' => $item->quantity,
                'unit_price' => $item->live_unit_price,
                'line_total' => $item->live_line_total,
            ])->values(),
        ];
    }
}
