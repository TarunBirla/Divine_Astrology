<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Services\PaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function __construct(private readonly PaymentService $paymentService)
    {
    }

    public function index(Request $request): View
    {
        $query = Payment::with(['order', 'verifier']);

        if ($search = trim((string) $request->input('q'))) {
            $query->where(function ($q) use ($search) {
                $q->where('transaction_reference', 'like', "%{$search}%")
                    ->orWhereHas('order', fn ($oq) => $oq->where('order_number', 'like', "%{$search}%")->orWhere('customer_name', 'like', "%{$search}%"));
            });
        }

        if ($method = $request->input('payment_method')) {
            $query->where('payment_method', $method);
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        $payments = $query->latest()->paginate(20)->withQueryString();

        return view('admin.payments.index', [
            'payments' => $payments,
            'statuses' => PaymentService::STATUSES,
        ]);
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
