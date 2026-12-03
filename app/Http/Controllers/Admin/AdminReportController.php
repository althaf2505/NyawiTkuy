<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\ContactMessage;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminReportController extends Controller
{
    public function index(): View
    {
<<<<<<< HEAD
<<<<<<< HEAD
        $totalOrderValue = Order::query()->where('status', '!=', 'cancelled')->sum('total_price');
        $verifiedPaymentValue = Payment::query()->where('payment_status', 'verified')->sum('amount');

        $ordersByStatus = Order::query()
            ->selectRaw('status, count(*) as count, sum(total_price) as total_amount')
            ->groupBy('status')
            ->get();

        $topExporters = Order::query()
            ->with('exporter')
            ->selectRaw('exporter_id, count(*) as orders_count, sum(total_price) as total_value')
            ->groupBy('exporter_id')
            ->orderByDesc('total_value')
            ->take(5)
            ->get();

        $contactMessages = ContactMessage::query()->latest()->take(10)->get();

        return view('admin.reports.index', compact(
            'totalOrderValue',
            'verifiedPaymentValue',
=======
        $orderTotalsByCurrency = Order::query()
            ->where('status', '!=', 'cancelled')
            ->selectRaw('currency, count(*) as orders_count, sum(total_price) as total_amount')
            ->groupBy('currency')
            ->orderBy('currency')
            ->get();

        $verifiedPaymentsByCurrency = Payment::query()
            ->where('payment_status', 'verified')
            ->selectRaw('currency, count(*) as payments_count, sum(amount) as total_amount')
            ->groupBy('currency')
            ->orderBy('currency')
            ->get();

        $ordersByStatus = Order::query()
            ->selectRaw('status, currency, count(*) as count, sum(total_price) as total_amount')
            ->groupBy('status', 'currency')
            ->orderBy('status')
            ->get();

        $topExporters = Order::query()
            ->where('status', '!=', 'cancelled')
            ->with('exporter')
            ->selectRaw('exporter_id, currency, count(*) as orders_count, sum(total_price) as total_value')
            ->groupBy('exporter_id', 'currency')
            ->orderByDesc('total_value')
            ->take(8)
            ->get();

=======
        $orderTotalsByCurrency = Order::query()
            ->where('status', '!=', 'cancelled')
            ->selectRaw('currency, count(*) as orders_count, sum(total_price) as total_amount')
            ->groupBy('currency')
            ->orderBy('currency')
            ->get();

        $verifiedPaymentsByCurrency = Payment::query()
            ->where('payment_status', 'verified')
            ->selectRaw('currency, count(*) as payments_count, sum(amount) as total_amount')
            ->groupBy('currency')
            ->orderBy('currency')
            ->get();

        $ordersByStatus = Order::query()
            ->selectRaw('status, currency, count(*) as count, sum(total_price) as total_amount')
            ->groupBy('status', 'currency')
            ->orderBy('status')
            ->get();

        $topExporters = Order::query()
            ->where('status', '!=', 'cancelled')
            ->with('exporter')
            ->selectRaw('exporter_id, currency, count(*) as orders_count, sum(total_price) as total_value')
            ->groupBy('exporter_id', 'currency')
            ->orderByDesc('total_value')
            ->take(8)
            ->get();

>>>>>>> e97a005 (update penampilan)
        $contactMessages = ContactMessage::query()->latest()->take(20)->get();

        return view('admin.reports.index', compact(
            'orderTotalsByCurrency',
            'verifiedPaymentsByCurrency',
<<<<<<< HEAD
>>>>>>> 5b37df9 (Perbaikan)
=======
>>>>>>> e97a005 (update penampilan)
            'ordersByStatus',
            'topExporters',
            'contactMessages'
        ));
<<<<<<< HEAD
<<<<<<< HEAD
=======
=======
>>>>>>> e97a005 (update penampilan)
    }

    public function updateContactStatus(Request $request, ContactMessage $contactMessage): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:new,reviewed,resolved'],
        ]);

        $contactMessage->update(['status' => $validated['status']]);

<<<<<<< HEAD
        return back()->with('success', 'Status pesan kontak diperbarui.');
>>>>>>> 5b37df9 (Perbaikan)
=======
        return back()->with('success', __('admin.contact_updated'));
>>>>>>> e97a005 (update penampilan)
    }

    public function exportCsv(): StreamedResponse
    {
        $orders = Order::query()
            ->with(['buyer', 'exporter', 'product'])
            ->latest()
            ->get();

        return response()->streamDownload(function () use ($orders): void {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, [
                'Order Number',
                'Invoice Number',
                'Exporter',
                'Buyer Company',
                'Product',
                'Quantity',
                'Unit',
                'Agreed Price',
                'Total Price',
                'Currency',
                'Destination Country',
                'Status',
                'Created At',
            ]);

            foreach ($orders as $order) {
                fputcsv($handle, [
                    $order->order_number,
                    $order->invoice_number,
                    $order->exporter?->business_name ?? '-',
                    $order->buyer?->company_name ?? '-',
                    $order->product?->name ?? '-',
                    $order->quantity,
                    $order->unit,
                    $order->agreed_price,
                    $order->total_price,
                    $order->currency,
                    $order->destination_country,
                    $order->status,
                    $order->created_at?->format('Y-m-d H:i:s'),
                ]);
            }

            fclose($handle);
        }, 'palmtrade-orders-'.now()->format('Y-m-d').'.csv', [
            'Content-Type' => 'text/csv',
        ]);
    }

    public function activityLogs(Request $request): View
    {
        $action = trim((string) $request->query('action'));

        $logs = ActivityLog::query()
            ->with('user')
            ->when($action !== '', fn ($q) => $q->where('action', 'ilike', "%{$action}%"))
            ->latest('created_at')
            ->paginate(25)
            ->withQueryString();

        return view('admin.logs.index', compact('logs', 'action'));
    }
}
