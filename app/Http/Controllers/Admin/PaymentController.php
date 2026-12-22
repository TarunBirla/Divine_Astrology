<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\PaymentTransaction;
use App\Services\PaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PaymentController extends Controller
{
    public function __construct(private readonly PaymentService $paymentService)
    {
    }

    public function index(Request $request): View
    {
        $query = Payment::with(['order', 'verifier']);

        $this->applyPaymentFilters($query, $request);

        $perPage = in_array((int) $request->input('per_page'), [15, 20, 50, 100], true)
            ? (int) $request->input('per_page')
            : 20;

        $payments = $query->latest()->paginate($perPage)->withQueryString();

        $stats = [
            'paid_total' => (float) Payment::where('status', 'paid')->sum('amount'),
            'paid_count' => Payment::where('status', 'paid')->count(),
            'pending_total' => (float) Payment::where('status', 'pending')->sum('amount'),
            'pending_count' => Payment::where('status', 'pending')->count(),
            'refunded_failed_count' => Payment::whereIn('status', ['refunded', 'failed'])->count(),
            'transactions_count' => PaymentTransaction::count(),
        ];

        return view('admin.payments.index', [
            'payments' => $payments,
            'statuses' => PaymentService::STATUSES,
            'stats' => $stats,
        ]);
    }

    public function transactions(Request $request): View
    {
        $query = PaymentTransaction::with(['payment.order', 'actor']);

        if ($search = trim((string) $request->input('q'))) {
            $query->where(function ($q) use ($search) {
                $q->where('transaction_reference', 'like', "%{$search}%")
                    ->orWhere('note', 'like', "%{$search}%")
                    ->orWhereHas('payment.order', fn ($oq) => $oq
                        ->where('order_number', 'like', "%{$search}%")
                        ->orWhere('customer_name', 'like', "%{$search}%")
                        ->orWhere('customer_email', 'like', "%{$search}%"));
            });
        }

        if ($status = $request->input('status')) {
            $query->where('new_status', $status);
        }

        if ($method = $request->input('payment_method')) {
            $query->whereHas('payment', fn ($pq) => $pq->where('payment_method', $method));
        }

        if ($mode = $request->input('gateway_mode')) {
            $query->where('gateway_mode', $mode);
        }

        if ($fromDate = $request->input('from_date')) {
            $query->whereDate('created_at', '>=', $fromDate);
        }

        if ($toDate = $request->input('to_date')) {
            $query->whereDate('created_at', '<=', $toDate);
        }

        $perPage = in_array((int) $request->input('per_page'), [15, 25, 50, 100], true)
            ? (int) $request->input('per_page')
            : 25;

        $transactions = $query->latest()->paginate($perPage)->withQueryString();

        return view('admin.payments.transactions', [
            'transactions' => $transactions,
            'statuses' => PaymentService::STATUSES,
        ]);
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $query = Payment::with('order')->latest();
        $this->applyPaymentFilters($query, $request);
        $payments = $query->get();

        return response()->streamDownload(function () use ($payments) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Date', 'Order Number', 'Customer', 'Email', 'Method', 'Gateway Mode', 'Transaction Reference', 'Amount', 'Currency', 'Status', 'Paid At']);
            foreach ($payments as $p) {
                fputcsv($out, [
                    $p->created_at?->format('Y-m-d H:i:s'),
                    $p->order?->order_number,
                    $p->order?->customer_name,
                    $p->order?->customer_email,
                    $p->payment_method,
                    $p->gateway_mode,
                    $p->transaction_reference,
                    $p->amount,
                    $p->currency,
                    $p->status,
                    $p->paid_at?->format('Y-m-d H:i:s'),
                ]);
            }
            fclose($out);
        }, 'crystal-urja-payments-' . now()->format('Ymd') . '.csv');
    }

    private function applyPaymentFilters($query, Request $request): void
    {
        if ($search = trim((string) $request->input('q'))) {
            $query->where(function ($q) use ($search) {
                $q->where('transaction_reference', 'like', "%{$search}%")
                    ->orWhere('gateway_order_id', 'like', "%{$search}%")
                    ->orWhere('gateway_payment_id', 'like', "%{$search}%")
                    ->orWhereHas('order', fn ($oq) => $oq
                        ->where('order_number', 'like', "%{$search}%")
                        ->orWhere('customer_name', 'like', "%{$search}%")
                        ->orWhere('customer_email', 'like', "%{$search}%"));
            });
        }

        if ($method = $request->input('payment_method')) {
            $query->where('payment_method', $method);
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        if ($mode = $request->input('gateway_mode')) {
            $query->where('gateway_mode', $mode);
        }

        if ($fromDate = $request->input('from_date')) {
            $query->whereDate('created_at', '>=', $fromDate);
        }

        if ($toDate = $request->input('to_date')) {
            $query->whereDate('created_at', '<=', $toDate);
        }
    }

    public function show(Payment $payment): View
    {
        $payment->load(['order.items', 'verifier', 'transactions.actor']);

        return view('admin.payments.show', [
            'payment' => $payment,
            'statuses' => PaymentService::STATUSES,
        ]);
    }

    public function update(Request $request, Payment $payment): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:' . implode(',', PaymentService::STATUSES)],
            'transaction_reference' => ['nullable', 'string', 'max:150'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $this->paymentService->updateStatus(
            $payment,
            $validated['status'],
            $validated['transaction_reference'] ?? null,
            $validated['notes'] ?? null,
            Auth::id()
        );

        return back()->with('success', 'Payment record updated.');
    }
}
