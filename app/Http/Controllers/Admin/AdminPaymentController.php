<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminPaymentController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status');

        $payments = Payment::query()
            ->with(['order.user', 'verifier'])
            ->when($status, fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.payments.index', [
            'payments' => $payments,
            'status' => $status,
        ]);
    }

    public function show(Payment $payment): View
    {
        $payment->load(['order.user', 'order.items', 'verifier']);

        return view('admin.payments.show', [
            'payment' => $payment,
        ]);
    }

    public function verify(Request $request, Payment $payment): RedirectResponse
    {
        $validated = $request->validate([
            'action' => ['required', 'in:verify,reject'],
            'rejection_reason' => ['required_if:action,reject', 'nullable', 'string', 'max:500'],
        ]);

        $message = DB::transaction(function () use ($payment, $request, $validated): string {
            $payment = Payment::query()->with('order')->lockForUpdate()->findOrFail($payment->id);

            if (! in_array($payment->status, ['submitted', 'pending'], true)) {
                abort(409, 'This payment has already been reviewed.');
            }

            if ($validated['action'] === 'verify') {
                $payment->update(['status' => 'verified', 'verified_by' => $request->user()->id, 'verified_at' => now(), 'rejection_reason' => null]);
                if ($payment->order && $payment->order->status === 'awaiting_payment') {
                    $payment->order->update(['status' => 'processing']);
                }
                return 'Payment verified successfully. Order moved to processing.';
            }

            $payment->update(['status' => 'rejected', 'rejection_reason' => $validated['rejection_reason'], 'verified_by' => $request->user()->id, 'verified_at' => now()]);
            return 'Payment rejected with stated reason.';
        });

        return back()->with('success', $message);
    }

    public function downloadProof(Payment $payment): StreamedResponse
    {
        abort_unless($payment->proof_file && Storage::disk('private')->exists($payment->proof_file), 404);

        return Storage::disk('private')->download($payment->proof_file, 'payment-proof-'.$payment->payment_number.'.'.pathinfo($payment->proof_file, PATHINFO_EXTENSION));
    }
}
