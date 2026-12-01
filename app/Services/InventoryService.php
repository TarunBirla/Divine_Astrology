<?php

namespace App\Services;

use App\Models\InventoryTransaction;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Validation\ValidationException;

class InventoryService extends BaseService
{
    public function deductStock(Product $product, ?ProductVariant $variant, int $quantity, Order $order): void
    {
        if (! $product->track_inventory) {
            return;
        }

        if ($variant) {
            $lockedVariant = ProductVariant::where('id', $variant->id)->lockForUpdate()->firstOrFail();
            if ($lockedVariant->stock_quantity < $quantity) {
                throw ValidationException::withMessages([
                    'cart' => "Insufficient stock for {$product->name} ({$lockedVariant->name}).",
                ]);
            }

            $lockedVariant->decrement('stock_quantity', $quantity);
            $lockedVariant->refresh();

            $lockedProduct = Product::where('id', $product->id)->lockForUpdate()->firstOrFail();
            if ($lockedProduct->stock_quantity >= $quantity) {
                $lockedProduct->decrement('stock_quantity', $quantity);
            }
            $lockedProduct->increment('sales_count', $quantity);

            InventoryTransaction::create([
                'product_id' => $product->id,
                'product_variant_id' => $lockedVariant->id,
                'order_id' => $order->id,
                'quantity_change' => -$quantity,
                'stock_after' => $lockedVariant->stock_quantity,
                'reason' => 'order_placed',
                'note' => "Order {$order->order_number}",
                'acted_by' => $order->user_id,
            ]);

            return;
        }

        $lockedProduct = Product::where('id', $product->id)->lockForUpdate()->firstOrFail();
        if ($lockedProduct->stock_quantity < $quantity) {
            throw ValidationException::withMessages([
                'cart' => "Insufficient stock for {$lockedProduct->name}.",
            ]);
        }

        $lockedProduct->decrement('stock_quantity', $quantity);
        $lockedProduct->increment('sales_count', $quantity);
        $lockedProduct->refresh();

        InventoryTransaction::create([
            'product_id' => $lockedProduct->id,
            'product_variant_id' => null,
            'order_id' => $order->id,
            'quantity_change' => -$quantity,
            'stock_after' => $lockedProduct->stock_quantity,
            'reason' => 'order_placed',
            'note' => "Order {$order->order_number}",
            'acted_by' => $order->user_id,
        ]);
    }

    public function restoreStockForOrder(Order $order, ?int $actedBy = null): void
    {
        $order->loadMissing('items.product', 'items.variant');

        foreach ($order->items as $item) {
            if (! $item->product || ! $item->product->track_inventory) {
                continue;
            }

            if ($item->product_variant_id && $item->variant) {
                $variant = ProductVariant::where('id', $item->product_variant_id)->lockForUpdate()->first();
                if ($variant) {
                    $variant->increment('stock_quantity', $item->quantity);
                    $variant->refresh();

                    Product::where('id', $item->product_id)->increment('stock_quantity', $item->quantity);

                    InventoryTransaction::create([
                        'product_id' => $item->product_id,
                        'product_variant_id' => $variant->id,
                        'order_id' => $order->id,
                        'quantity_change' => $item->quantity,
                        'stock_after' => $variant->stock_quantity,
                        'reason' => 'order_cancelled',
                        'note' => "Cancelled Order {$order->order_number}",
                        'acted_by' => $actedBy,
                    ]);
                }
            } else {
                $product = Product::where('id', $item->product_id)->lockForUpdate()->first();
                if ($product) {
                    $product->increment('stock_quantity', $item->quantity);
                    $product->refresh();

                    InventoryTransaction::create([
                        'product_id' => $product->id,
                        'product_variant_id' => null,
                        'order_id' => $order->id,
                        'quantity_change' => $item->quantity,
                        'stock_after' => $product->stock_quantity,
                        'reason' => 'order_cancelled',
                        'note' => "Cancelled Order {$order->order_number}",
                        'acted_by' => $actedBy,
                    ]);
                }
            }
        }
    }
}
