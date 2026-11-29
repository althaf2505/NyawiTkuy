<?php

namespace App\Http\Controllers\Sales;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Quotation;
use App\Models\QuotationOffer;
use App\Models\Shipment;
use App\Models\User;
use Illuminate\Contracts\View\View;

class SalesWorkspaceController extends Controller
{
    /**
     * Sales Representative operates as a transaction coordinator and monitoring role.
     * Exposes operational pipeline information while strictly preventing:
     * - price determination or editing offers on seller behalf
     * - payment verification or rejection
     * - product deletion or full administrator privileges.
     */
    public function dashboard(): View
    {
        $metrics = $this->metrics();

        $recentRfqs = Quotation::query()
            ->with(['user', 'items.product'])
            ->latest()
            ->take(5)
            ->get();

        $recentOrders = Order::query()
            ->with(['user', 'items'])
            ->latest()
            ->take(5)
            ->get();

        return view('sales.dashboard', [
            'title' => 'Dashboard Sales Representative',
            'metrics' => $metrics,
            'recentRfqs' => $recentRfqs,
            'recentOrders' => $recentOrders,
        ]);
    }

    public function monitoring(string $area): View
    {
        abort_unless(in_array($area, ['rfqs', 'negotiations', 'orders', 'shipments', 'follow-ups'], true), 404);

        $data = [
            'title' => 'Monitoring ' . match($area) {
                'rfqs' => 'Permintaan Penawaran (RFQ)',
                'negotiations' => 'Proses Negosiasi Penawaran',
                'orders' => 'Pesanan Berjalan (Orders)',
                'shipments' => 'Pengiriman & Logistik Ekspor',
                'follow-ups' => 'Aktivitas Follow-Up Transaksi',
            },
            'area' => $area,
            'metrics' => $this->metrics(),
        ];

        switch ($area) {
            case 'rfqs':
                $data['items'] = Quotation::query()
                    ->with(['user', 'items.product', 'latestOffer'])
                    ->latest()
                    ->paginate(10);
                break;

            case 'negotiations':
                $data['items'] = Quotation::query()
                    ->whereIn('status', ['quoted', 'under_review'])
                    ->with(['user', 'items.product', 'offers' => fn ($q) => $q->latest()])
                    ->latest()
                    ->paginate(10);
                break;

            case 'orders':
                $data['items'] = Order::query()
                    ->with(['user', 'items', 'latestShipment'])
                    ->latest()
                    ->paginate(10);
                break;

            case 'shipments':
                $data['items'] = Shipment::query()
                    ->with(['order.user', 'latestUpdate'])
                    ->latest()
                    ->paginate(10);
                break;

            case 'follow-ups':
                $data['pendingRfqs'] = Quotation::query()
                    ->whereIn('status', ['submitted', 'under_review'])
                    ->with(['user', 'items.product'])
                    ->latest()
                    ->take(5)
                    ->get();

                $data['awaitingPayments'] = Order::query()
                    ->where('status', 'awaiting_payment')
                    ->with('user')
                    ->latest()
                    ->take(5)
                    ->get();

                $data['activeShipments'] = Shipment::query()
                    ->whereIn('status', ['ready_to_ship', 'in_transit'])
                    ->with(['order.user', 'latestUpdate'])
                    ->latest()
                    ->take(5)
                    ->get();
                break;
        }

        return view('sales.monitoring', $data);
    }

    private function metrics(): array
    {
        return [
            ['label' => 'RFQ Perlu Follow-Up', 'value' => Quotation::query()->whereIn('status', ['submitted', 'under_review'])->count()],
            ['label' => 'Negosiasi Aktif', 'value' => Quotation::query()->whereIn('status', ['quoted', 'under_review'])->count()],
            ['label' => 'Pesanan Aktif', 'value' => Order::query()->whereIn('status', ['awaiting_payment', 'processing', 'shipped'])->count()],
            ['label' => 'Pengiriman Dalam Perjalanan', 'value' => Shipment::query()->whereIn('status', ['ready_to_ship', 'in_transit'])->count()],
        ];
    }
}
