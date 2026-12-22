<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\DelhiveryService;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class OrderController extends Controller
{
    public function __construct(
        private readonly OrderService $orderService,
        private readonly DelhiveryService $delhiveryService
    ) {
    }

    public function index(Request $request): View
    {
        $query = Order::with('payment');

        if ($search = trim((string) $request->input('q'))) {
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                    ->orWhere('customer_name', 'like', "%{$search}%")
                    ->orWhere('customer_email', 'like', "%{$search}%")
                    ->orWhere('customer_phone', 'like', "%{$search}%");
            });
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        $orders = $query->latest()->paginate(20)->withQueryString();

        return view('admin.orders.index', [
            'orders' => $orders,
            'statuses' => OrderService::STATUSES,
        ]);
    }

    public function show(Order $order): View
    {
        $order->load(['items', 'payment.transactions', 'user', 'delhiveryLogs']);

        return view('admin.orders.show', [
            'order' => $order,
            'statuses' => OrderService::STATUSES,
            'delhiveryEnabled' => ! empty($this->delhiveryService->getConfig()['enabled']),
        ]);
    }

    public function manifestDelhivery(Order $order): RedirectResponse
    {
        try {
            $result = $this->delhiveryService->createShipment($order);

            return back()->with('success', 'Delhivery shipment manifested! Waybill: ' . $result['waybill']);
        } catch (Throwable $e) {
            return back()->with('error', 'Delhivery manifest error: ' . $e->getMessage());
        }
    }

    public function trackDelhivery(Order $order): RedirectResponse
    {
        try {
            $result = $this->delhiveryService->trackShipment($order);

            return back()->with('success', 'Delhivery tracking synced: ' . $result['status'] . ($result['location'] !== '' ? ' (' . $result['location'] . ')' : ''));
        } catch (Throwable $e) {
            return back()->with('error', 'Delhivery tracking error: ' . $e->getMessage());
        }
    }

    public function update(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:' . implode(',', OrderService::STATUSES)],
            'courier_name' => ['nullable', 'string', 'max:100'],
            'tracking_number' => ['nullable', 'string', 'max:100'],
            'admin_notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $this->orderService->updateOrder(
            $order,
            $validated['status'],
            $validated['courier_name'] ?? null,
            $validated['tracking_number'] ?? null,
            $validated['admin_notes'] ?? null,
            Auth::id()
        );

        return back()->with('success', 'Order updated successfully.');
    }

    public function invoice(Order $order): View
    {
        $order->load(['items', 'payment']);

        return view('admin.orders.invoice', compact('order'));
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $query = Order::with('payment')->latest();
        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        $orders = $query->get();

        return response()->streamDownload(function () use ($orders) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Order Number', 'Date', 'Customer', 'Email', 'Phone', 'Order Status', 'Payment Method', 'Payment Status', 'Grand Total']);
            foreach ($orders as $order) {
                fputcsv($out, [
                    $order->order_number,
                    $order->created_at->format('Y-m-d H:i'),
                    $order->customer_name,
                    $order->customer_email,
                    $order->customer_phone,
                    $order->status,
                    $order->payment?->payment_method,
                    $order->payment?->status,
                    $order->grand_total,
                ]);
            }
            fclose($out);
        }, 'divine-astrology-orders-' . now()->format('Ymd') . '.csv');
    }
}
