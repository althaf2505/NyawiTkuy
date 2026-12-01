<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderDocument;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminOrderController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status');
        $search = trim((string) $request->query('q'));

        $orders = Order::query()
            ->with(['buyer', 'exporter', 'product', 'payments', 'latestTracking'])
            ->when($status, fn ($q) => $q->where('status', $status))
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

        return view('admin.orders.index', compact('orders', 'status', 'search'));
    }

    public function show(Order $order): View
    {
        $order->load(['buyer', 'exporter', 'product', 'inquiry.negotiations', 'payments.verifier', 'payments.bankAccount', 'documents', 'trackings.updater']);

        return view('admin.orders.show', compact('order'));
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
