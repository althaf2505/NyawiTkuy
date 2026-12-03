<?php

namespace App\Providers;

use App\Models\Business;
use App\Models\Document;
use App\Models\Inquiry;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View as ViewFacade;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\View;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        ViewFacade::composer('layouts.dashboard', function (View $view): void {
            $user = Auth::user();
            $badges = [];

            if ($user) {
                if ($user->isAdmin()) {
                    $badges = [
                        'pending_exporters' => Business::query()->where('verification_status', 'pending')->count(),
                        'pending_products' => Product::query()->where('verification_status', 'pending')->count(),
                        'pending_documents' => Document::query()
                            ->where('verification_status', 'pending')
                            ->where(fn ($q) => $q->whereHas('business')->orWhereHas('product'))
                            ->count(),
                        'pending_payments' => Payment::query()->where('payment_status', 'waiting_verification')->count(),
                    ];
                } elseif ($user->isExporter() && $user->business) {
                    $bizId = $user->business->id;
                    $badges = [
                        'pending_inquiries' => Inquiry::query()->where('exporter_id', $bizId)->where('status', 'pending')->count(),
                        'active_negotiations' => Inquiry::query()->where('exporter_id', $bizId)->whereIn('status', ['responded', 'negotiating'])->count(),
                        'active_orders' => Order::query()->where('exporter_id', $bizId)->whereIn('status', ['pending_payment', 'payment_review', 'processing', 'shipped'])->count(),
                    ];
                } elseif ($user->isBuyer()) {
                    $badges = [
                        'open_quotations' => Inquiry::query()->where('buyer_id', $user->id)->whereIn('status', ['responded', 'negotiating'])->count(),
                        'pending_payment_orders' => Order::query()->where('buyer_id', $user->id)->where('status', 'pending_payment')->count(),
                    ];
                }
            }

            $view->with('sidebarBadges', $badges);
        });
    }
}
