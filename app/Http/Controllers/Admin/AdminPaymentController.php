<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Services\PaymentVerificationService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminPaymentController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status');

        $payments = Payment::query()
            ->with(['order.exporter', 'order.product', 'buyer', 'bankAccount', 'verifier'])
            ->when($status, fn ($q) => $q->where('payment_status', $status))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('admin.payments.index', compact('payments', 'status'));
    }

    public function show(Payment $payment): View
    {
        $payment->load(['order.exporter', 'order.product', 'buyer', 'bankAccount', 'verifier']);

        return view('admin.payments.show', compact('payment'));
    }

    public function verify(
        Request $request,
        Payment $payment,
        PaymentVerificationService $verificationService
    ): RedirectResponse {
        $validated = $request->validate([
            'action' => ['required', 'in:verify,reject'],
            'rejection_reason' => ['required_if:action,reject', 'nullable', 'string', 'max:1000'],
        ]);

        $message = $verificationService->verifyOrReject(
            $payment,
            $validated['action'],
            $request->user()->id,
            $validated['rejection_reason'] ?? null
        );

        return back()->with('success', $message);
    }

    public function downloadProof(Payment $payment): StreamedResponse
    {
        abort_unless($payment->payment_proof && Storage::disk('private')->exists($payment->payment_proof), 404);

        return Storage::disk('private')->download(
            $payment->payment_proof,
            'payment-proof-'.$payment->payment_number.'.'.pathinfo($payment->payment_proof, PATHINFO_EXTENSION)
        );
    }
}
