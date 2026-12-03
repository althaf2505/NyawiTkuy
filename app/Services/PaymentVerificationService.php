<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;

class PaymentVerificationService
{
    public function verifyOrReject(Payment $payment, string $action, int $adminUserId, ?string $rejectionReason = null): string
    {
        return DB::transaction(function () use ($payment, $action, $adminUserId, $rejectionReason): string {
            $lockedPayment = Payment::query()->lockForUpdate()->findOrFail($payment->id);
            $lockedOrder = Order::query()->lockForUpdate()->findOrFail($lockedPayment->order_id);

            if (! in_array($lockedPayment->payment_status, ['pending', 'waiting_verification'], true)) {
                abort(409, 'This payment has already been reviewed.');
            }

            if ($action === 'verify') {
                if ($lockedOrder->payments()->where('payment_status', 'verified')->exists()) {
                    abort(409, 'This order already has a verified payment.');
                }

                $lockedPayment->update([
                    'payment_status' => 'verified',
                    'verified_by' => $adminUserId,
                    'verified_at' => now(),
                    'rejection_reason' => null,
                ]);

                if (in_array($lockedOrder->status, ['pending_payment', 'payment_review'], true)) {
                    $lockedOrder->update(['status' => 'processing']);
                }

                ActivityLogger::log(
                    'payment.verified',
                    "Payment {$lockedPayment->payment_number} verified by Admin. Order {$lockedOrder->order_number} moved to processing.",
                    $lockedPayment,
                    ['order_id' => $lockedOrder->id, 'amount' => $lockedPayment->amount],
                    $adminUserId,
                );

<<<<<<< HEAD
                return "Payment {$lockedPayment->payment_number} verified. Order {$lockedOrder->order_number} is now in processing.";
=======
                return __('payment.verified_flash', ['payment' => $lockedPayment->payment_number, 'order' => $lockedOrder->order_number]);
>>>>>>> e97a005 (update penampilan)
            }

            $lockedPayment->update([
                'payment_status' => 'rejected',
                'rejection_reason' => $rejectionReason,
                'verified_by' => $adminUserId,
                'verified_at' => now(),
            ]);

            if ($lockedOrder->status === 'payment_review') {
                $lockedOrder->update(['status' => 'pending_payment']);
            }

            ActivityLogger::log(
                'payment.rejected',
                "Payment {$lockedPayment->payment_number} rejected by Admin. Order {$lockedOrder->order_number} returned to pending payment.",
                $lockedPayment,
                ['order_id' => $lockedOrder->id, 'reason' => $rejectionReason],
                $adminUserId,
            );

<<<<<<< HEAD
            return "Payment {$lockedPayment->payment_number} rejected. Buyer can re-upload new payment proof.";
=======
            return __('payment.rejected_flash', ['payment' => $lockedPayment->payment_number]);
>>>>>>> e97a005 (update penampilan)
        });
    }
}
