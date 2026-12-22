<?php

namespace App\Services;

use App\Models\Payment;
use App\Models\PaymentTransaction;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PaymentService extends BaseService
{
    public const STATUSES = ['pending', 'paid', 'failed', 'refunded'];

    public function updateStatus(
        Payment $payment,
        string $newStatus,
        ?string $transactionReference = null,
        ?string $note = null,
        ?int $actedBy = null
    ): Payment {
        if (! in_array($newStatus, self::STATUSES, true)) {
            throw ValidationException::withMessages(['status' => 'Invalid payment status.']);
        }

        return DB::transaction(function () use ($payment, $newStatus, $transactionReference, $note, $actedBy) {
            $previousStatus = $payment->status;

            $payment->status = $newStatus;
            if ($transactionReference !== null && trim($transactionReference) !== '') {
                $payment->transaction_reference = trim($transactionReference);
            }

            if ($newStatus === 'paid') {
                $payment->paid_at = $payment->paid_at ?? now();
                $payment->verified_by = $actedBy;
            }

            if ($note !== null && trim($note) !== '') {
                $payment->notes = trim($note);
            }

            $payment->save();

            PaymentTransaction::create([
                'payment_id' => $payment->id,
                'previous_status' => $previousStatus,
                'new_status' => $newStatus,
                'transaction_reference' => $payment->transaction_reference,
                'gateway_name' => $payment->gateway_name ?: ($payment->payment_method === 'razorpay' ? 'razorpay' : 'manual'),
                'gateway_mode' => $payment->gateway_mode,
                'amount' => $payment->amount,
                'currency' => $payment->currency,
                'note' => $note ?: "Status updated from {$previousStatus} to {$newStatus}.",
                'acted_by' => $actedBy,
            ]);

            return $payment->fresh(['order', 'verifier', 'transactions']);
        });
    }
}
