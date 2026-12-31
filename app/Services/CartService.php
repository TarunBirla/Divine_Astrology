<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Setting;
use App\Models\ShippingMethod;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CartService extends BaseService
{
    public const GUEST_TOKEN_SESSION_KEY = 'divine_guest_cart_token';

    public function __construct(private readonly CouponService $couponService)
    {
    }

    public function getOrCreateGuestToken(): string
    {
        $token = session(self::GUEST_TOKEN_SESSION_KEY);
        if (! $token) {
            $token = (string) Str::uuid();
            session([self::GUEST_TOKEN_SESSION_KEY => $token]);
        }

        return $token;
    }

    public function resolveCart(bool $createIfMissing = true): ?Cart
    {
        if (Auth::check()) {
            $user = Auth::user();
            $cart = Cart::where('user_id', $user->id)->first();
            if (! $cart && $createIfMissing) {
                $cart = Cart::create(['user_id' => $user->id]);
            }

            return $cart;
        }

        $token = session(self::GUEST_TOKEN_SESSION_KEY);
        if (! $token && ! $createIfMissing) {
            return null;
        }

        $token = $token ?: $this->getOrCreateGuestToken();
        $cart = Cart::where('session_id', $token)->whereNull('user_id')->first();

        if (! $cart && $createIfMissing) {
            $cart = Cart::create(['session_id' => $token]);
        }

        return $cart;
    }

    public function mergeGuestCartToUser(User $user, ?string $guestToken): void
    {
        if (! $guestToken) {
            return;
        }

        $guestCart = Cart::with('items.product', 'items.variant')
            ->where('session_id', $guestToken)
            ->whereNull('user_id')
            ->first();

        if (! $guestCart) {
            return;
        }

        $userCart = Cart::firstOrCreate(['user_id' => $user->id]);

        foreach ($guestCart->items as $guestItem) {
            if (! $guestItem->product || ! $guestItem->product->is_active) {
                continue;
            }

            $existingItem = CartItem::where('cart_id', $userCart->id)
                ->where('product_id', $guestItem->product_id)
                ->where('product_variant_id', $guestItem->product_variant_id)
                ->first();

            $availableStock = $guestItem->variant
                ? $guestItem->variant->stock_quantity
                : $guestItem->product->stock_quantity;

            $desiredQty = ($existingItem?->quantity ?? 0) + $guestItem->quantity;
            $finalQty = $guestItem->product->track_inventory
                ? min($desiredQty, max(1, $availableStock))
                : $desiredQty;

            if ($existingItem) {
                $existingItem->update([
                    'quantity' => $finalQty,
                    'unit_price_snapshot' => $guestItem->unit_price_snapshot,
                ]);
            } else {
                CartItem::create([
                    'cart_id' => $userCart->id,
                    'product_id' => $guestItem->product_id,
                    'product_variant_id' => $guestItem->product_variant_id,
                    'quantity' => $finalQty,
                    'unit_price_snapshot' => $guestItem->unit_price_snapshot,
                ]);
            }
        }

        if (! $userCart->coupon_id && $guestCart->coupon_id) {
            $userCart->update(['coupon_id' => $guestCart->coupon_id]);
        }

        $guestCart->delete();
        session()->forget(self::GUEST_TOKEN_SESSION_KEY);
    }

    public function addItem(int $productId, ?int $variantId, int $quantity = 1): CartItem
    {
        $quantity = max(1, $quantity);
        $product = Product::active()->findOrFail($productId);

        $variant = null;
        if ($variantId) {
            $variant = ProductVariant::where('product_id', $product->id)
                ->where('is_active', true)
                ->findOrFail($variantId);
        } elseif ($product->has_variants && $product->variants()->where('is_active', true)->exists()) {
            $variant = $product->variants()->where('is_active', true)->first();
        }

        $cart = $this->resolveCart(true);

        $existingItem = CartItem::where('cart_id', $cart->id)
            ->where('product_id', $product->id)
            ->where('product_variant_id', $variant?->id)
            ->first();

        $newQty = ($existingItem?->quantity ?? 0) + $quantity;
        $availableStock = $variant ? $variant->stock_quantity : $product->stock_quantity;

        if ($product->track_inventory && $availableStock < $newQty) {
            throw ValidationException::withMessages([
                'quantity' => "Only {$availableStock} unit(s) available in stock.",
            ]);
        }

        $unitPrice = $variant ? (float) $variant->price : (float) $product->price;

        if ($existingItem) {
            $existingItem->update([
                'quantity' => $newQty,
                'unit_price_snapshot' => $unitPrice,
            ]);

            return $existingItem->fresh();
        }

        return CartItem::create([
            'cart_id' => $cart->id,
            'product_id' => $product->id,
            'product_variant_id' => $variant?->id,
            'quantity' => $newQty,
            'unit_price_snapshot' => $unitPrice,
        ]);
    }

    public function updateItemQuantity(int $cartItemId, int $quantity): void
    {
        $cart = $this->resolveCart(false);
        if (! $cart) {
            return;
        }

        $item = CartItem::with('product', 'variant')
            ->where('cart_id', $cart->id)
            ->find($cartItemId);

        if (! $item) {
            return;
        }

        if ($quantity <= 0) {
            $item->delete();
            return;
        }

        $availableStock = $item->variant ? $item->variant->stock_quantity : $item->product->stock_quantity;
        if ($item->product->track_inventory && $availableStock < $quantity) {
            throw ValidationException::withMessages([
                'quantity' => "Only {$availableStock} unit(s) available in stock.",
            ]);
        }

        $unitPrice = $item->variant ? (float) $item->variant->price : (float) $item->product->price;
        $item->update([
            'quantity' => $quantity,
            'unit_price_snapshot' => $unitPrice,
        ]);
    }

    public function removeItem(int $cartItemId): void
    {
        $cart = $this->resolveCart(false);
        if (! $cart) {
            return;
        }

        CartItem::where('cart_id', $cart->id)->where('id', $cartItemId)->delete();
    }

    public function applyCoupon(string $code): void
    {
        $cart = $this->resolveCart(false);
        if (! $cart || $cart->items()->count() === 0) {
            throw ValidationException::withMessages(['coupon_code' => 'Add items to your bag before applying a coupon.']);
        }

        $summary = $this->getSummary();
        $coupon = $this->couponService->validateForSubtotal($code, $summary['subtotal'], Auth::id(), Auth::user()?->email);

        $cart->update(['coupon_id' => $coupon->id]);
    }

    public function removeCoupon(): void
    {
        $cart = $this->resolveCart(false);
        if ($cart) {
            $cart->update(['coupon_id' => null]);
        }
    }

    public function clearCart(?Cart $cart = null): void
    {
        $cart = $cart ?: $this->resolveCart(false);
        if (! $cart) {
            return;
        }

        $cart->items()->delete();
        $cart->update(['coupon_id' => null]);
    }

    public function getStockIssues(?Cart $cart = null): array
    {
        $cart = $cart ?: $this->resolveCart(false);
        if (! $cart) {
            return [];
        }

        $cart->load(['items.product', 'items.variant']);
        $issues = [];

        foreach ($cart->items as $item) {
            if (! $item->product || ! $item->product->is_active) {
                $issues[] = 'An item in your bag is no longer available.';
                continue;
            }

            if (! $item->product->track_inventory) {
                continue;
            }

            $available = $item->variant
                ? (int) $item->variant->stock_quantity
                : (int) $item->product->stock_quantity;

            if ($available < $item->quantity) {
                $label = $item->product->name . ($item->variant ? " ({$item->variant->name})" : '');
                $issues[] = $available <= 0
                    ? "{$label} is currently out of stock."
                    : "Only {$available} unit(s) available in stock for {$label} (you requested {$item->quantity}).";
            }
        }

        return $issues;
    }

    public function getSummary(?int $shippingMethodId = null): array
    {
        $cart = $this->resolveCart(false);
        $shippingMethods = ShippingMethod::where('is_active', true)->orderBy('sort_order')->get();
        $selectedShipping = $shippingMethodId
            ? $shippingMethods->firstWhere('id', $shippingMethodId)
            : $shippingMethods->first();

        if (! $cart) {
            return [
                'cart' => null,
                'items' => collect(),
                'item_count' => 0,
                'subtotal' => 0.0,
                'discount_total' => 0.0,
                'coupon' => null,
                'shipping_methods' => $shippingMethods,
                'selected_shipping' => $selectedShipping,
                'shipping_total' => 0.0,
                'tax_total' => 0.0,
                'grand_total' => 0.0,
            ];
        }

        $cart->load(['items.product.primaryImage', 'items.variant', 'coupon']);

        $subtotal = 0.0;
        $itemCount = 0;
        $items = $cart->items->filter(fn (CartItem $item) => $item->product && $item->product->is_active)->values();

        foreach ($items as $item) {
            $livePrice = $item->variant ? (float) $item->variant->price : (float) $item->product->price;
            $item->live_unit_price = $livePrice;
            $item->live_line_total = round($livePrice * $item->quantity, 2);
            $subtotal += $item->live_line_total;
            $itemCount += $item->quantity;
        }

        $subtotal = round($subtotal, 2);

        $discountTotal = 0.0;
        $coupon = $cart->coupon;
        if ($coupon && $subtotal > 0) {
            try {
                $coupon = $this->couponService->validateForSubtotal($coupon->code, $subtotal, Auth::id(), Auth::user()?->email);
                $discountTotal = $this->couponService->calculateDiscount($coupon, $subtotal);
            } catch (ValidationException $e) {
                $cart->update(['coupon_id' => null]);
                $coupon = null;
            }
        }

        $netSubtotal = max(0.0, $subtotal - $discountTotal);

        $shippingTotal = 0.0;
        if ($netSubtotal > 0) {
            $freeThreshold = 2000.0;
            if ($selectedShipping && $selectedShipping->free_above_amount !== null) {
                $freeThreshold = (float) $selectedShipping->free_above_amount;
            }

            if ($netSubtotal >= $freeThreshold) {
                $shippingTotal = 0.0;
            } else {
                $quote = session('delhivery_shipping_quote');
                if (is_array($quote) && isset($quote['charge']) && is_numeric($quote['charge']) && (float) $quote['charge'] > 0) {
                    $shippingTotal = (float) ceil(round((float) $quote['charge'], 2));
                } elseif ($selectedShipping) {
                    $shippingTotal = (float) ceil(round((float) $selectedShipping->cost, 2));
                }
            }
        }

        $gstRate = (float) Setting::getValue('gst_percentage', 0);
        $taxTotal = $gstRate > 0 ? round($netSubtotal * ($gstRate / 100), 2) : 0.0;

        $grandTotal = round($netSubtotal + $shippingTotal + $taxTotal, 2);

        return [
            'cart' => $cart,
            'items' => $items,
            'item_count' => $itemCount,
            'subtotal' => $subtotal,
            'discount_total' => $discountTotal,
            'coupon' => $coupon,
            'shipping_methods' => $shippingMethods,
            'selected_shipping' => $selectedShipping,
            'shipping_total' => $shippingTotal,
            'tax_total' => $taxTotal,
            'grand_total' => $grandTotal,
        ];
    }
}
