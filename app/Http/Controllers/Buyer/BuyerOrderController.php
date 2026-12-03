<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\BankAccount;
use App\Models\Order;
use App\Models\OrderDocument;
use App\Models\Payment;
use App\Services\ActivityLogger;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\StreamedResponse;

class BuyerOrderController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status');

        $orders = Order::query()
            ->where('buyer_id', $request->user()->id)
            ->with(['exporter', 'product', 'payments', 'latestTracking'])
            ->when($status, fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('buyer.orders.index', compact('orders', 'status'));
    }

    public function show(Order $order): View
    {
        Gate::authorize('view', $order);

        $order->load(['exporter', 'product', 'inquiry', 'payments.bankAccount', 'payments.verifier', 'documents', 'trackings']);
        $bankAccounts = BankAccount::query()->active()->orderBy('bank_name')->get();

        return view('buyer.orders.show', compact('order', 'bankAccounts'));
    }

    public function invoice(Order $order): View
    {
        Gate::authorize('view', $order);

        $order->load(['buyer', 'exporter', 'product', 'payments']);
        $bankAccounts = BankAccount::query()->active()->orderBy('bank_name')->get();

        return view('buyer.orders.invoice', compact('order', 'bankAccounts'));
    }

    public function payments(Request $request): View
    {
        $payments = Payment::query()
            ->where('buyer_id', $request->user()->id)
            ->with(['order.exporter', 'order.product', 'bankAccount'])
            ->latest()
            ->paginate(12);

        return view('buyer.payments.index', compact('payments'));
    }

    public function trackings(Request $request): View
    {
        $orders = Order::query()
            ->where('buyer_id', $request->user()->id)
            ->with(['exporter', 'product', 'latestTracking', 'trackings'])
            ->latest()
            ->paginate(10);

        return view('buyer.trackings.index', compact('orders'));
    }

    public function submitPayment(Request $request, Order $order): RedirectResponse
    {
        Gate::authorize('submitPayment', $order);

        $validated = $request->validate([
<<<<<<< HEAD
<<<<<<< HEAD
            'bank_account_id' => ['required', 'exists:bank_accounts,id'],
=======
            'bank_account_id' => ['required', Rule::exists('bank_accounts', 'id')->where('is_active', true)],
>>>>>>> 5b37df9 (Perbaikan)
=======
            'bank_account_id' => ['required', Rule::exists('bank_accounts', 'id')->where('is_active', true)],
>>>>>>> e97a005 (update penampilan)
            'bank_name' => ['required', 'string', 'max:150'],
            'account_name' => ['required', 'string', 'max:150'],
            'reference_number' => ['nullable', 'string', 'max:150'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'payment_date' => ['required', 'date'],
            'payment_proof' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $filePath = $request->file('payment_proof')->store('payments', 'private');

        DB::transaction(function () use ($order, $validated, $filePath, $request): void {
            $lockedOrder = Order::query()->lockForUpdate()->findOrFail($order->id);
            abort_unless($lockedOrder->canUploadPayment(), 409, 'Payment upload is not available for this order.');

            $payment = Payment::query()->create([
                'order_id' => $lockedOrder->id,
                'buyer_id' => $request->user()->id,
                'bank_account_id' => $validated['bank_account_id'],
                'payment_method' => 'Manual Bank Transfer',
                'bank_name' => $validated['bank_name'],
                'account_name' => $validated['account_name'],
                'reference_number' => $validated['reference_number'] ?? null,
                'amount' => $validated['amount'],
                'currency' => $lockedOrder->currency,
                'payment_date' => $validated['payment_date'],
                'payment_proof' => $filePath,
                'notes' => $validated['notes'] ?? null,
                'payment_status' => 'waiting_verification',
            ]);

            $lockedOrder->update(['status' => 'payment_review']);

            ActivityLogger::log(
                'payment.submitted',
                "Buyer submitted payment proof {$payment->payment_number} for Order {$lockedOrder->order_number}.",
                $payment
            );
        });

<<<<<<< HEAD
        return back()->with('success', 'Bukti transfer berhasil diunggah dan berstatus Waiting Verification oleh Admin.');
=======
        return back()->with('success', __('payment.uploaded_flash'));
>>>>>>> e97a005 (update penampilan)
    }

    public function downloadPaymentProof(Payment $payment): StreamedResponse
    {
        Gate::authorize('view', $payment->order);
        abort_unless($payment->payment_proof && Storage::disk('private')->exists($payment->payment_proof), 404);

        return Storage::disk('private')->download(
            $payment->payment_proof,
            'payment-proof-'.$payment->payment_number.'.'.pathinfo($payment->payment_proof, PATHINFO_EXTENSION)
        );
    }

    public function downloadOrderDocument(OrderDocument $document): StreamedResponse
    {
        Gate::authorize('view', $document->order);
        abort_unless(Storage::disk('private')->exists($document->file_path), 404);

        return Storage::disk('private')->download(
            $document->file_path,
            $document->title.'.'.pathinfo($document->file_path, PATHINFO_EXTENSION)
        );
    }
}
