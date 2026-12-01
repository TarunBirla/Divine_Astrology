<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderService extends BaseService
{
    public const STATUSES = [
        'pending',
        'confirmed',
        'processing',
        'packed',
        'shipped',
        'delivered',
        'cancelled',
        'returned',
    ];

    public function __construct(private readonly InventoryService $inventoryService)
    {
    }

    public function updateOrder(
        Order $order,
        string $newStatus,
        ?string $courierName = null,
        ?string $trackingNumber = null,
        ?string $adminNotes = null,
        ?int $actedBy = null
    ): Order {
        if (! in_array($newStatus, self::STATUSES, true)) {
            throw ValidationException::withMessages(['status' => 'Invalid order status.']);
        }

        return DB::transaction(function () use ($order, $newStatus, $courierName, $trackingNumber, $adminNotes, $actedBy) {
            $previousStatus = $order->status;

            // Restore inventory if cancelling an active non-cancelled order
            if ($newStatus === 'cancelled' && $previousStatus !== 'cancelled') {
                $this->inventoryService->restoreStockForOrder($order, $actedBy);
                $order->cancelled_at = $order->cancelled_at ?? now();
            }

            if ($newStatus === 'shipped' && ! $order->shipped_at) {
                $order->shipped_at = now();
            }

            if ($newStatus === 'delivered' && ! $order->delivered_at) {
                $order->delivered_at = now();
            }

            $order->status = $newStatus;
            if ($courierName !== null) {
                $order->courier_name = $courierName;
            }
            if ($trackingNumber !== null) {
                $order->tracking_number = $trackingNumber;
            }
            if ($adminNotes !== null) {
                $order->admin_notes = $adminNotes;
            }

            $order->save();

            return $order->fresh(['items', 'payment']);
        });
    }
}
