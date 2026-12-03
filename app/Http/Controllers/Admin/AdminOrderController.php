<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderDocument;
use App\Services\ActivityLogger;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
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

        return view('admin.orders.index', compact('orders', 'status', 'exporterId', 'buyerId', 'search'));
    }

    public function show(Order $order): View
    {
        $order->load(['buyer', 'exporter', 'product', 'inquiry.negotiations.sender', 'payments.verifier', 'payments.bankAccount', 'documents', 'trackings.updater']);

        return view('admin.orders.show', compact('order'));
    }

    public function cancel(Request $request, Order $order): RedirectResponse
    {
        if (! in_array($order->status, ['pending_payment', 'payment_review'], true)) {
            return back()->withErrors(['order' => __('order.cannot_cancel_paid')]);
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

        return back()->with('success', __('order.cancelled_flash', ['number' => $order->order_number]));
    }

    public function downloadDocument(OrderDocument $document): StreamedResponse
    {
        abort_unless(Storage::disk('private')->exists($document->file_path), 404);

        return Storage::disk('private')->download(
            $document->file_path,
            $document->title.'.'.pathinfo($document->file_path, PATHINFO_EXTENSION)
        );
    }
}
