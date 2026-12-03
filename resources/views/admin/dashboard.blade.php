@extends('layouts.dashboard', ['title' => __('admin.dashboard_title'), 'breadcrumb' => __('common.role_admin').' / '.__('nav.dashboard')])

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">{{ __('admin.dashboard_title') }}</h1>
            <p class="page-subtitle">{{ __('admin.dashboard_subtitle') }}</p>
        </div>
        <a href="{{ route('admin.reports.export') }}" class="btn btn-secondary">{{ __('admin.export_csv') }}</a>
    </div>

    <div class="grid-4 mb-6">
        <div class="stat-card"><div class="lbl">{{ __('admin.stat_users') }}</div><div class="val">{{ pt_number($stats['total_users']) }}</div></div>
        <div class="stat-card"><div class="lbl">{{ __('admin.stat_exporters') }}</div><div class="val">{{ pt_number($stats['total_exporters']) }}</div></div>
        <div class="stat-card"><div class="lbl">{{ __('admin.stat_buyers') }}</div><div class="val">{{ pt_number($stats['total_buyers']) }}</div></div>
        <div class="stat-card"><div class="lbl">{{ __('admin.stat_pending_exp') }}</div><div class="val">{{ pt_number($stats['pending_exporters']) }}</div></div>
        <div class="stat-card"><div class="lbl">{{ __('admin.stat_pending_prod') }}</div><div class="val">{{ pt_number($stats['pending_products']) }}</div></div>
        <div class="stat-card"><div class="lbl">{{ __('exporter.stat_products') }}</div><div class="val">{{ pt_number($stats['total_products']) }}</div></div>
        <div class="stat-card"><div class="lbl">{{ __('buyer.stat_inquiries') }}</div><div class="val">{{ pt_number($stats['total_inquiries']) }}</div></div>
        <div class="stat-card"><div class="lbl">{{ __('admin.stat_orders') }}</div><div class="val">{{ pt_number($stats['total_orders']) }}</div></div>
        <div class="stat-card"><div class="lbl">{{ __('admin.stat_pending_pay') }}</div><div class="val">{{ pt_number($stats['pending_payments']) }}</div></div>
        <div class="stat-card"><div class="lbl">{{ __('admin.stat_verified_pay') }}</div><div class="val">{{ pt_number($stats['verified_payments']) }}</div></div>
    </div>

    <div class="grid-2">
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">{{ __('admin.pending_exporters') }}</h2>
                <a href="{{ route('admin.exporters.index', ['status' => 'pending']) }}" class="btn btn-secondary btn-sm">{{ __('common.all') }}</a>
            </div>
            <div class="table-responsive">
                <table class="table">
                    <thead><tr><th>{{ __('auth.company_name_req') }}</th><th>{{ __('exporter.legal_number') }}</th><th>{{ __('common.status') }}</th><th>{{ __('common.actions') }}</th></tr></thead>
                    <tbody>
                        @forelse($pendingBusinesses as $biz)
                            <tr>
                                <td><strong>{{ $biz->business_name }}</strong><div class="text-[11px] text-muted">{{ $biz->country }}</div></td>
                                <td class="font-mono-num">{{ $biz->legal_number }}</td>
                                <td><x-status-badge :status="$biz->verification_status" /></td>
                                <td><a href="{{ route('admin.exporters.show', $biz) }}" class="btn btn-primary btn-sm">{{ __('common.view') }}</a></td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted">{{ __('common.no_records') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h2 class="card-title">{{ __('admin.pending_payments') }}</h2>
                <a href="{{ route('admin.payments.index', ['status' => 'waiting_verification']) }}" class="btn btn-secondary btn-sm">{{ __('common.all') }}</a>
            </div>
            <div class="table-responsive">
                <table class="table">
                    <thead><tr><th>{{ __('payment.number') }}</th><th>{{ __('order.number') }}</th><th>{{ __('payment.amount') }}</th><th>{{ __('common.actions') }}</th></tr></thead>
                    <tbody>
                        @forelse($pendingPaymentsList as $pay)
                            <tr>
                                <td><strong class="font-mono-num">{{ $pay->payment_number }}</strong><div class="text-[11px] text-muted">{{ $pay->buyer->company_name ?? $pay->buyer->name }}</div></td>
                                <td class="font-mono-num">{{ $pay->order->order_number }}</td>
                                <td class="font-mono-num font-semibold">{{ pt_money($pay->amount, $pay->currency) }}</td>
                                <td><a href="{{ route('admin.payments.show', $pay) }}" class="btn btn-primary btn-sm">{{ __('common.verify') }}</a></td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted">{{ __('common.no_records') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="grid-2">
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">{{ __('admin.pending_products') }}</h2>
                <a href="{{ route('admin.products.index', ['verification' => 'pending']) }}" class="btn btn-secondary btn-sm">{{ __('common.all') }}</a>
            </div>
            <div class="table-responsive">
                <table class="table">
                    <thead><tr><th>{{ __('rfq.product') }}</th><th>{{ __('nav.exporters') }}</th><th>{{ __('product.indicative_price') }}</th><th>{{ __('common.actions') }}</th></tr></thead>
                    <tbody>
                        @forelse($pendingProductsList as $prod)
                            <tr>
                                <td><strong>{{ $prod->name }}</strong><div class="text-[11px] text-muted">{{ $prod->category?->name }}</div></td>
                                <td>{{ $prod->exporter->business_name }}</td>
                                <td class="font-mono-num">{{ pt_money($prod->price, $prod->currency, $prod->price_unit) }}</td>
                                <td><a href="{{ route('admin.products.show', $prod) }}" class="btn btn-primary btn-sm">{{ __('common.view') }}</a></td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted">{{ __('common.no_records') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h2 class="card-title">{{ __('admin.recent_logs') }}</h2>
                <a href="{{ route('admin.logs.index') }}" class="btn btn-secondary btn-sm">{{ __('common.all') }}</a>
            </div>
            <div class="card-body">
                @forelse($recentLogs as $log)
                    <div class="py-2 border-b border-border text-[13px]">
                        <strong class="font-mono-num text-[12px]">{{ $log->action }}</strong> · {{ $log->description }}
                        <div class="text-[11px] text-muted">{{ pt_datetime($log->created_at) }} {{ $log->user ? '· '.$log->user->name : '' }}</div>
                    </div>
                @empty
                    <p class="text-muted text-[13px]">{{ __('common.no_records') }}</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection
