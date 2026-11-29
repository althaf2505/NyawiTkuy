<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Quotation;
use App\Models\QuotationOffer;
use App\Models\Shipment;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class WorkspaceController extends Controller
{
    public function buyerDashboard(Request $request): View
    {
        $user = $request->user();

        return view('workspace.dashboard', [
            'workspace' => 'buyer',
            'title' => 'Buyer dashboard',
            'metrics' => [
                ['label' => 'Active RFQs', 'value' => Quotation::query()->where('user_id', $user->id)->whereIn('status', ['submitted', 'under_review', 'quoted'])->count()],
                ['label' => 'Orders in progress', 'value' => Order::query()->where('user_id', $user->id)->whereIn('status', ['awaiting_payment', 'processing', 'shipped'])->count()],
                ['label' => 'Shipments', 'value' => Shipment::query()->whereHas('order', fn ($query) => $query->where('user_id', $user->id))->count()],
            ],
            'items' => Quotation::query()->where('user_id', $user->id)->latest()->take(5)->get(),
        ]);
    }

    public function adminDashboard(): View
    {
        $totalProducts = Product::query()->count();
        $totalBuyers = User::query()->where('role', 'buyer')->count();
        $incomingRfqs = Quotation::query()->where('status', 'submitted')->count();
        $activeOffers = QuotationOffer::query()->whereIn('status', ['sent', 'countered'])->count();
        $totalOrders = Order::query()->count();
        $pendingPayments = Payment::query()->whereIn('status', ['submitted', 'pending'])->count();
        $activeShipments = Shipment::query()->whereIn('status', ['preparing', 'ready_to_ship', 'in_transit'])->count();
        $totalRevenue = (float) Order::query()->whereIn('status', ['processing', 'shipped', 'completed'])->sum('total_amount');
        $completedOrders = Order::query()->where('status', 'completed')->count();

        return view('workspace.dashboard', [
            'workspace' => 'admin',
            'title' => 'Dashboard Eksportir (Admin)',
            'metrics' => [
                ['label' => 'Total Produk', 'value' => $totalProducts],
                ['label' => 'Total Buyer', 'value' => $totalBuyers],
                ['label' => 'RFQ Masuk', 'value' => $incomingRfqs],
                ['label' => 'Penawaran Aktif', 'value' => $activeOffers],
                ['label' => 'Total Pesanan (Order)', 'value' => $totalOrders],
                ['label' => 'Menunggu Verifikasi Pembayaran', 'value' => $pendingPayments],
                ['label' => 'Pengiriman Berjalan', 'value' => $activeShipments],
                ['label' => 'Pesanan Selesai', 'value' => $completedOrders],
            ],
            'summary' => [
                'total_revenue' => $totalRevenue,
                'completed_orders' => $completedOrders,
                'pending_payments' => $pendingPayments,
            ],
            'items' => Quotation::query()->with(['user', 'items.product'])->latest()->take(6)->get(),
        ]);
    }
}
