<?php

namespace App\Http\Controllers\Exporter;

use App\Http\Controllers\Controller;
use App\Models\ExportTracking;
use App\Models\Order;
use App\Models\OrderDocument;
use App\Services\ActivityLogger;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExporterOrderController extends Controller
{
    public function index(Request $request): View
    {
        $business = $request->user()->business()->firstOrFail();
        $status = $request->query('status');

        $orders = Order::query()
            ->where('exporter_id', $business->id)
            ->with(['buyer', 'product', 'payments', 'latestTracking'])
            ->when($status, fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('exporter.orders.index', compact('business', 'orders', 'status'));
    }

    public function show(Order $order): View
    {
        Gate::authorize('view', $order);

        $order->load(['buyer', 'exporter', 'product', 'inquiry', 'payments.verifier', 'documents', 'trackings.updater']);

        return view('exporter.orders.show', compact('order'));
    }

    public function storeDocument(Request $request, Order $order): RedirectResponse
    {
        Gate::authorize('processAsExporter', $order);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'document_type' => ['required', 'string', 'max:100'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'document_file' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ]);

        $file = $request->file('document_file');
        $filePath = $file->store('documents/orders', 'private');

        $doc = OrderDocument::query()->create([
            'order_id' => $order->id,
            'uploaded_by' => $request->user()->id,
            'title' => $validated['title'],
            'document_type' => $validated['document_type'],
            'file_path' => $filePath,
            'file_size' => $file->getSize(),
            'status' => 'uploaded',
            'notes' => $validated['notes'] ?? null,
        ]);

        ActivityLogger::log('order_document.uploaded', "Exporter uploaded export document '{$doc->title}' for Order {$order->order_number}.", $doc);

<<<<<<< HEAD
        return back()->with('success', 'Dokumen ekspor berhasil diunggah.');
=======
        return back()->with('success', __('order.doc_uploaded'));
>>>>>>> e97a005 (update penampilan)
    }

    public function downloadDocument(OrderDocument $document): StreamedResponse
    {
        Gate::authorize('view', $document->order);
        abort_unless(Storage::disk('private')->exists($document->file_path), 404);

        return Storage::disk('private')->download(
            $document->file_path,
            $document->title.'.'.pathinfo($document->file_path, PATHINFO_EXTENSION)
        );
    }

    public function storeTracking(Request $request, Order $order): RedirectResponse
    {
        Gate::authorize('processAsExporter', $order);

        $validated = $request->validate([
            'status' => ['required', 'in:processing,customs_clearance,ready_to_ship,shipped,in_transit,arrived,completed'],
            'location' => ['required', 'string', 'max:255'],
            'carrier' => ['nullable', 'string', 'max:255'],
            'tracking_reference' => ['nullable', 'string', 'max:255'],
            'estimated_arrival' => ['nullable', 'date'],
            'description' => ['required', 'string', 'max:2000'],
            'tracking_date' => ['nullable', 'date'],
        ]);

        if ($order->status === 'completed') {
<<<<<<< HEAD
            return back()->withErrors(['tracking' => 'Order ini sudah berstatus selesai.']);
=======
            return back()->withErrors(['tracking' => __('tracking.already_completed')]);
>>>>>>> e97a005 (update penampilan)
        }

        DB::transaction(function () use ($order, $validated, $request): void {
            $tracking = ExportTracking::query()->create([
                'order_id' => $order->id,
                'updated_by' => $request->user()->id,
                'status' => $validated['status'],
                'location' => $validated['location'],
                'carrier' => $validated['carrier'] ?? null,
                'tracking_reference' => $validated['tracking_reference'] ?? null,
                'estimated_arrival' => $validated['estimated_arrival'] ?? null,
                'description' => $validated['description'],
                'tracking_date' => $validated['tracking_date'] ?? now(),
            ]);

            $newOrderStatus = match ($validated['status']) {
                'completed' => 'completed',
                'shipped', 'in_transit', 'arrived' => 'shipped',
                default => 'processing',
            };

            $order->update(['status' => $newOrderStatus]);

            ActivityLogger::log(
                'tracking.updated',
                "Exporter updated tracking for Order {$order->order_number}: {$validated['status']} at {$validated['location']}.",
                $tracking
            );
        });

<<<<<<< HEAD
        return back()->with('success', 'Informasi pelacakan ekspor dan status pengiriman berhasil diperbarui.');
=======
        return back()->with('success', __('tracking.updated_flash'));
>>>>>>> e97a005 (update penampilan)
    }

    public function payments(Request $request): View
    {
        $business = $request->user()->business()->firstOrFail();

        $payments = \App\Models\Payment::query()
            ->whereHas('order', fn ($q) => $q->where('exporter_id', $business->id))
            ->with(['order.product', 'buyer', 'bankAccount'])
            ->latest()
            ->paginate(12);

        return view('exporter.payments.index', compact('business', 'payments'));
    }

    public function trackings(Request $request): View
    {
        $business = $request->user()->business()->firstOrFail();

        $orders = Order::query()
            ->where('exporter_id', $business->id)
            ->whereIn('status', ['processing', 'shipped', 'completed'])
            ->with(['buyer', 'product', 'latestTracking', 'trackings'])
            ->latest()
            ->paginate(10);

        return view('exporter.trackings.index', compact('business', 'orders'));
    }
}
