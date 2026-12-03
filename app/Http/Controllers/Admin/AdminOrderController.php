<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderDocument;
<<<<<<< HEAD
<<<<<<< HEAD
=======
use App\Services\ActivityLogger;
>>>>>>> 5b37df9 (Perbaikan)
=======
use App\Services\ActivityLogger;
>>>>>>> e97a005 (update penampilan)
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
<<<<<<< HEAD
<<<<<<< HEAD
=======
use Illuminate\Support\Facades\DB;
>>>>>>> 5b37df9 (Perbaikan)
=======
use Illuminate\Support\Facades\DB;
>>>>>>> e97a005 (update penampilan)
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminOrderController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status');
        $exporterId = $request->query('exporter_id');
        $buyerId = $request->query('buyer_id');
        $search = trim((string) $request->query('q'));

        $orders = Order::query()
            ->with(['buyer', 'exporter', 'product', 'payments', 'latestTracking'])
            ->when($status, fn ($q) => $q->where('status', $status))
            ->when($exporterId, fn ($q) => $q->where('exporter_id', $exporterId))
            ->when($buyerId, fn ($q) => $q->where('buyer_id', $buyerId))
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($q) use ($search): void {
                    $q->where('order_number', 'ilike', "%{$search}%")
                        ->orWhere('invoice_number', 'ilike', "%{$search}%")
                        ->orWhereHas('buyer', fn ($bq) => $bq->where('company_name', 'ilike', "%{$search}%"))
                        ->orWhereHas('exporter', fn ($eq) => $eq->where('business_name', 'ilike', "%{$search}%"));
                });
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

<<<<<<< HEAD
<<<<<<< HEAD
        return view('admin.orders.index', compact('orders', 'status', 'search'));
=======
        return view('admin.orders.index', compact('orders', 'status', 'exporterId', 'buyerId', 'search'));
>>>>>>> 5b37df9 (Perbaikan)
=======
        return view('admin.orders.index', compact('orders', 'status', 'exporterId', 'buyerId', 'search'));
>>>>>>> e97a005 (update penampilan)
    }

    public function show(Order $order): View
    {
<<<<<<< HEAD
<<<<<<< HEAD
        $order->load(['buyer', 'exporter', 'product', 'inquiry.negotiations', 'payments.verifier', 'payments.bankAccount', 'documents', 'trackings.updater']);
=======
        $order->load(['buyer', 'exporter', 'product', 'inquiry.negotiations.sender', 'payments.verifier', 'payments.bankAccount', 'documents', 'trackings.updater']);
>>>>>>> 5b37df9 (Perbaikan)
=======
        $order->load(['buyer', 'exporter', 'product', 'inquiry.negotiations.sender', 'payments.verifier', 'payments.bankAccount', 'documents', 'trackings.updater']);
>>>>>>> e97a005 (update penampilan)

        return view('admin.orders.show', compact('order'));
    }

<<<<<<< HEAD
<<<<<<< HEAD
    public function downloadDocument(OrderDocument $document): StreamedResponse
    {
        abort_unless(Storage::disk('private')->exists($document->file_path), 404);

=======
    public function cancel(Request $request, Order $order): RedirectResponse
    {
        if (! in_array($order->status, ['pending_payment', 'payment_review'], true)) {
            return back()->withErrors(['order' => 'Hanya order yang belum terverifikasi pembayarannya yang dapat dibatalkan.']);
=======
    public function cancel(Request $request, Order $order): RedirectResponse
    {
        if (! in_array($order->status, ['pending_payment', 'payment_review'], true)) {
            return back()->withErrors(['order' => __('order.cannot_cancel_paid')]);
>>>>>>> e97a005 (update penampilan)
        }

        $validated = $request->validate([
            'reason' => ['required', 'string', 'max:500'],
        ]);

        DB::transaction(function () use ($order, $validated, $request): void {
            $lockedOrder = Order::query()->lockForUpdate()->findOrFail($order->id);
            $lockedOrder->update(['status' => 'cancelled']);

            $lockedOrder->payments()
                ->whereIn('payment_status', ['pending', 'waiting_verification'])
                ->update([
                    'payment_status' => 'rejected',
                    'rejection_reason' => 'Order dibatalkan Admin: '.$validated['reason'],
                    'verified_by' => $request->user()->id,
                    'verified_at' => now(),
                ]);

            ActivityLogger::log('admin.order_cancelled', "Admin cancelled Order {$lockedOrder->order_number}: {$validated['reason']}", $lockedOrder);
        });

<<<<<<< HEAD
        return back()->with('success', "Order {$order->order_number} berhasil dibatalkan.");
=======
        return back()->with('success', __('order.cancelled_flash', ['number' => $order->order_number]));
>>>>>>> e97a005 (update penampilan)
    }

    public function downloadDocument(OrderDocument $document): StreamedResponse
    {
        abort_unless(Storage::disk('private')->exists($document->file_path), 404);

<<<<<<< HEAD
>>>>>>> 5b37df9 (Perbaikan)
=======
>>>>>>> e97a005 (update penampilan)
        return Storage::disk('private')->download(
            $document->file_path,
            $document->title.'.'.pathinfo($document->file_path, PATHINFO_EXTENSION)
        );
    }
}
