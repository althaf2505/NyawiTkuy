<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Business;
use App\Models\Inquiry;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class WorkspaceController extends Controller
{
    public function exporterDashboard(Request $request): View
    {
        $user = $request->user();
        $business = $user->business;

        $stats = [
            'total_products' => 0,
            'active_products' => 0,
            'pending_products' => 0,
            'total_inquiries' => 0,
            'active_negotiations' => 0,
            'total_orders' => 0,
            'orders_awaiting_payment' => 0,
            'paid_orders' => 0,
            'shipping_orders' => 0,
        ];

        $recentInquiries = collect();
        $recentOrders = collect();

        if ($business) {
            $stats = [
                'total_products' => $business->products()->count(),
                'active_products' => $business->products()->where('verification_status', 'approved')->where('status', 'approved')->count(),
                'pending_products' => $business->products()->where('verification_status', 'pending')->count(),
                'total_inquiries' => $business->inquiries()->count(),
                'active_negotiations' => $business->inquiries()->whereIn('status', ['responded', 'negotiating'])->count(),
                'total_orders' => $business->orders()->count(),
                'orders_awaiting_payment' => $business->orders()->whereIn('status', ['pending_payment', 'payment_review'])->count(),
                'paid_orders' => $business->orders()->whereIn('status', ['processing', 'shipped', 'completed'])->count(),
                'shipping_orders' => $business->orders()->where('status', 'shipped')->count(),
            ];

            $recentInquiries = $business->inquiries()
                ->with(['buyer', 'product'])
                ->latest()
                ->take(5)
                ->get();

            $recentOrders = $business->orders()
                ->with(['buyer', 'product'])
                ->latest()
                ->take(5)
                ->get();
        }

        return view('exporter.dashboard', compact('business', 'stats', 'recentInquiries', 'recentOrders'));
    }

    public function buyerDashboard(Request $request): View
    {
        $user = $request->user();

        $stats = [
            'total_inquiries' => Inquiry::query()->where('buyer_id', $user->id)->count(),
            'active_negotiations' => Inquiry::query()->where('buyer_id', $user->id)->whereIn('status', ['responded', 'negotiating'])->count(),
            'total_orders' => Order::query()->where('buyer_id', $user->id)->count(),
            'pending_payments' => Order::query()->where('buyer_id', $user->id)->whereIn('status', ['pending_payment', 'payment_review'])->count(),
            'verified_payments' => Payment::query()->where('buyer_id', $user->id)->where('payment_status', 'verified')->count(),
            'active_shipments' => Order::query()->where('buyer_id', $user->id)->whereIn('status', ['processing', 'shipped'])->count(),
        ];

        $recentInquiries = Inquiry::query()
            ->where('buyer_id', $user->id)
            ->with(['exporter', 'product', 'latestNegotiation'])
            ->latest()
            ->take(5)
            ->get();

        $recentOrders = Order::query()
            ->where('buyer_id', $user->id)
            ->with(['exporter', 'product', 'latestTracking'])
            ->latest()
            ->take(5)
            ->get();

        return view('buyer.dashboard', compact('stats', 'recentInquiries', 'recentOrders'));
    }

    public function adminDashboard(): View
    {
        $stats = [
            'total_users' => User::query()->count(),
            'total_exporters' => User::query()->where('role', 'exporter')->count(),
            'total_buyers' => User::query()->where('role', 'buyer')->count(),
            'pending_exporters' => Business::query()->where('verification_status', 'pending')->count(),
            'pending_products' => Product::query()->where('verification_status', 'pending')->count(),
            'total_products' => Product::query()->count(),
            'total_inquiries' => Inquiry::query()->count(),
            'total_orders' => Order::query()->count(),
            'pending_payments' => Payment::query()->where('payment_status', 'waiting_verification')->count(),
            'verified_payments' => Payment::query()->where('payment_status', 'verified')->count(),
        ];

        $pendingBusinesses = Business::query()->with('user')->where('verification_status', 'pending')->latest()->take(5)->get();
        $pendingProductsList = Product::query()->with(['exporter', 'category'])->where('verification_status', 'pending')->latest()->take(5)->get();
        $pendingPaymentsList = Payment::query()->with(['order.exporter', 'buyer'])->where('payment_status', 'waiting_verification')->latest()->take(5)->get();
        $recentLogs = ActivityLog::query()->with('user')->latest('created_at')->take(8)->get();

        return view('admin.dashboard', compact('stats', 'pendingBusinesses', 'pendingProductsList', 'pendingPaymentsList', 'recentLogs'));
    }
}
