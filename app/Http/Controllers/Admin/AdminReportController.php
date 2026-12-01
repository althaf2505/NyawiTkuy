<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\ContactMessage;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminReportController extends Controller
{
    public function index(): View
    {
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
            'ordersByStatus',
            'topExporters',
            'contactMessages'
        ));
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
