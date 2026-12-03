@extends('layouts.dashboard', ['title' => __('exporter.dashboard_title'), 'breadcrumb' => __('common.role_exporter').' / '.__('nav.dashboard')])

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">{{ $business?->business_name ?? __('nav.exporter_workspace') }}</h1>
            <p class="page-subtitle">{{ __('exporter.dashboard_subtitle') }}</p>
        </div>
        @if($business && $business->isApproved())
            <a href="{{ route('exporter.products.create') }}" class="btn btn-primary">{{ __('product.add_title') }}</a>
        @endif
    </div>

    @if($business && $business->verification_status === 'pending')
        <div class="alert alert-warning">
            <div>
                <strong>{{ __('exporter.verification_status') }}: {{ pt_status($business->verification_status) }}</strong><br>
                <span>{{ __('exporter.pending_notice') }}</span>
            </div>
            <a href="{{ route('exporter.documents.index') }}" class="btn btn-secondary btn-sm">{{ __('nav.documents') }}</a>
        </div>
    @elseif($business && $business->verification_status === 'rejected')
        <div class="alert alert-danger">
            <div>
                <strong>{{ __('exporter.rejected_notice', ['reason' => $business->rejection_reason ?? '-']) }}</strong>
            </div>
            <a href="{{ route('exporter.settings') }}" class="btn btn-secondary btn-sm">{{ __('nav.settings') }}</a>
        </div>
    @endif

    <div class="grid-3 mb-6">
        <div class="stat-card"><div class="lbl">{{ __('exporter.stat_products') }}</div><div class="val">{{ pt_number($stats['total_products']) }}</div></div>
        <div class="stat-card"><div class="lbl">{{ __('exporter.stat_active_products') }}</div><div class="val">{{ pt_number($stats['active_products']) }}</div></div>
        <div class="stat-card"><div class="lbl">{{ __('admin.stat_pending_prod') }}</div><div class="val">{{ pt_number($stats['pending_products']) }}</div></div>
        <div class="stat-card"><div class="lbl">{{ __('exporter.stat_inquiries') }}</div><div class="val">{{ pt_number($stats['total_inquiries']) }}</div></div>
        <div class="stat-card"><div class="lbl">{{ __('exporter.stat_negotiations') }}</div><div class="val">{{ pt_number($stats['active_negotiations']) }}</div></div>
        <div class="stat-card"><div class="lbl">{{ __('exporter.stat_orders') }}</div><div class="val">{{ pt_number($stats['total_orders']) }}</div></div>
        <div class="stat-card"><div class="lbl">{{ __('buyer.stat_pending_pay') }}</div><div class="val">{{ pt_number($stats['orders_awaiting_payment']) }}</div></div>
        <div class="stat-card"><div class="lbl">{{ __('exporter.stat_paid_orders') }}</div><div class="val">{{ pt_number($stats['paid_orders']) }}</div></div>
        <div class="stat-card"><div class="lbl">{{ __('buyer.stat_shipments') }}</div><div class="val">{{ pt_number($stats['shipping_orders']) }}</div></div>
    </div>

    <div class="grid-2">
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">{{ __('nav.inquiries') }}</h2>
                <a href="{{ route('exporter.inquiries.index') }}" class="btn btn-secondary btn-sm">{{ __('common.all') }}</a>
            </div>
            <div class="table-responsive">
                <table class="table">
                    <thead><tr><th>{{ __('rfq.number') }}</th><th>{{ __('common.role_buyer') }}</th><th>{{ __('rfq.product') }}</th><th>{{ __('common.status') }}</th></tr></thead>
                    <tbody>
                        @forelse($recentInquiries as $inq)
                            <tr>
                                <td><a href="{{ route('exporter.inquiries.show', $inq) }}" class="font-mono-num font-bold text-primary-700 hover:underline">{{ $inq->inquiry_number }}</a></td>
                                <td>{{ $inq->buyer->company_name ?? $inq->buyer->name }}</td>
                                <td>{{ $inq->product->name }}</td>
                                <td><x-status-badge :status="$inq->status" /></td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-muted text-center">{{ __('common.no_records') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h2 class="card-title">{{ __('nav.orders') }}</h2>
                <a href="{{ route('exporter.orders.index') }}" class="btn btn-secondary btn-sm">{{ __('common.all') }}</a>
            </div>
            <div class="table-responsive">
                <table class="table">
                    <thead><tr><th>{{ __('order.number') }}</th><th>{{ __('common.role_buyer') }}</th><th>{{ __('order.total_price') }}</th><th>{{ __('common.status') }}</th></tr></thead>
                    <tbody>
                        @forelse($recentOrders as $ord)
                            <tr>
                                <td><a href="{{ route('exporter.orders.show', $ord) }}" class="font-mono-num font-bold text-primary-700 hover:underline">{{ $ord->order_number }}</a></td>
                                <td>{{ $ord->buyer->company_name ?? $ord->buyer->name }}</td>
                                <td class="font-mono-num font-semibold">{{ pt_money($ord->total_price, $ord->currency) }}</td>
                                <td><x-status-badge :status="$ord->status" /></td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-muted text-center">{{ __('common.no_records') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
