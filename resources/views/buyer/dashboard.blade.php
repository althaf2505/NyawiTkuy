<<<<<<< HEAD
@extends('layouts.dashboard', ['title' => 'Buyer Dashboard', 'breadcrumb' => 'Buyer / Dashboard'])
=======
@extends('layouts.dashboard', ['title' => __('buyer.dashboard_title'), 'breadcrumb' => __('common.role_buyer').' / '.__('nav.dashboard')])
>>>>>>> e97a005 (update penampilan)

@section('content')
    <div class="page-header">
        <div>
<<<<<<< HEAD
            <h1 class="page-title">Buyer Workspace — {{ auth()->user()->company_name ?? auth()->user()->name }}</h1>
            <p class="page-subtitle">Pantau pengajuan RFQ, negosiasi quotation, tagihan pembayaran, dan progres pengapalan kargo Anda.</p>
        </div>
        <a href="{{ route('products.index') }}" class="btn btn-primary">Jelajahi Produk Sawit ↗</a>
    </div>

    <div class="grid-3" style="margin-bottom:22px;">
        <div class="stat-card"><div class="lbl">Total Inquiry</div><div class="val">{{ $stats['total_inquiries'] }}</div></div>
        <div class="stat-card"><div class="lbl">Active Negotiations</div><div class="val">{{ $stats['active_negotiations'] }}</div></div>
        <div class="stat-card"><div class="lbl">Total Orders</div><div class="val">{{ $stats['total_orders'] }}</div></div>
        <div class="stat-card"><div class="lbl">Pending Payments</div><div class="val">{{ $stats['pending_payments'] }}</div></div>
        <div class="stat-card"><div class="lbl">Verified Payments</div><div class="val">{{ $stats['verified_payments'] }}</div></div>
        <div class="stat-card"><div class="lbl">Active Shipments</div><div class="val">{{ $stats['active_shipments'] }}</div></div>
=======
            <h1 class="page-title">{{ __('buyer.dashboard_title') }} — {{ auth()->user()->company_name ?? auth()->user()->name }}</h1>
            <p class="page-subtitle">{{ __('buyer.dashboard_subtitle') }}</p>
        </div>
        <a href="{{ route('products.index') }}" class="btn btn-primary">{{ __('buyer.browse_products') }}</a>
    </div>

    <div class="grid-3 mb-6">
        <div class="stat-card"><div class="lbl">{{ __('buyer.stat_inquiries') }}</div><div class="val">{{ pt_number($stats['total_inquiries']) }}</div></div>
        <div class="stat-card"><div class="lbl">{{ __('buyer.stat_negotiations') }}</div><div class="val">{{ pt_number($stats['active_negotiations']) }}</div></div>
        <div class="stat-card"><div class="lbl">{{ __('buyer.stat_orders') }}</div><div class="val">{{ pt_number($stats['total_orders']) }}</div></div>
        <div class="stat-card"><div class="lbl">{{ __('buyer.stat_pending_pay') }}</div><div class="val">{{ pt_number($stats['pending_payments']) }}</div></div>
        <div class="stat-card"><div class="lbl">{{ __('buyer.stat_verified_pay') }}</div><div class="val">{{ pt_number($stats['verified_payments']) }}</div></div>
        <div class="stat-card"><div class="lbl">{{ __('buyer.stat_shipments') }}</div><div class="val">{{ pt_number($stats['active_shipments']) }}</div></div>
>>>>>>> e97a005 (update penampilan)
    </div>

    <div class="grid-2">
        <div class="card">
            <div class="card-header">
<<<<<<< HEAD
                <h2 class="card-title">Inquiry Terbaru</h2>
                <a href="{{ route('buyer.inquiries.index') }}" class="btn btn-secondary btn-sm">Semua Inquiry</a>
            </div>
            <div class="table-responsive">
                <table class="table">
                    <thead><tr><th>No. Inquiry</th><th>Eksportir</th><th>Produk</th><th>Status</th></tr></thead>
                    <tbody>
                        @forelse($recentInquiries as $inq)
                            <tr>
                                <td><a href="{{ route('buyer.inquiries.show', $inq) }}" style="color:var(--green);font-weight:700;">{{ $inq->inquiry_number }}</a></td>
=======
                <h2 class="card-title">{{ __('buyer.recent_inquiries') }}</h2>
                <a href="{{ route('buyer.inquiries.index') }}" class="btn btn-secondary btn-sm">{{ __('buyer.all_inquiries') }}</a>
            </div>
            <div class="table-responsive">
                <table class="table">
                    <thead><tr><th>{{ __('rfq.number') }}</th><th>{{ __('nav.exporters') }}</th><th>{{ __('rfq.product') }}</th><th>{{ __('common.status') }}</th></tr></thead>
                    <tbody>
                        @forelse($recentInquiries as $inq)
                            <tr>
                                <td><a href="{{ route('buyer.inquiries.show', $inq) }}" class="font-mono-num font-bold text-primary-700 hover:underline">{{ $inq->inquiry_number }}</a></td>
>>>>>>> e97a005 (update penampilan)
                                <td>{{ $inq->exporter->business_name }}</td>
                                <td>{{ $inq->product->name }}</td>
                                <td><x-status-badge :status="$inq->status" /></td>
                            </tr>
                        @empty
<<<<<<< HEAD
                            <tr><td colspan="4" style="text-align:center;color:var(--muted);">Belum ada inquiry.</td></tr>
=======
                            <tr><td colspan="4" class="text-center text-muted">{{ __('common.no_records') }}</td></tr>
>>>>>>> e97a005 (update penampilan)
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
<<<<<<< HEAD
                <h2 class="card-title">Pesanan Saya Terbaru</h2>
                <a href="{{ route('buyer.orders.index') }}" class="btn btn-secondary btn-sm">Semua Order</a>
            </div>
            <div class="table-responsive">
                <table class="table">
                    <thead><tr><th>Order</th><th>Eksportir</th><th>Total</th><th>Status</th></tr></thead>
                    <tbody>
                        @forelse($recentOrders as $ord)
                            <tr>
                                <td><a href="{{ route('buyer.orders.show', $ord) }}" style="color:var(--green);font-weight:700;">{{ $ord->order_number }}</a></td>
                                <td>{{ $ord->exporter->business_name }}</td>
                                <td>{{ $ord->currency }} {{ number_format((float)$ord->total_price, 2) }}</td>
                                <td><x-status-badge :status="$ord->status" /></td>
                            </tr>
                        @empty
                            <tr><td colspan="4" style="text-align:center;color:var(--muted);">Belum ada pesanan.</td></tr>
=======
                <h2 class="card-title">{{ __('buyer.recent_orders') }}</h2>
                <a href="{{ route('buyer.orders.index') }}" class="btn btn-secondary btn-sm">{{ __('buyer.all_orders') }}</a>
            </div>
            <div class="table-responsive">
                <table class="table">
                    <thead><tr><th>{{ __('order.number') }}</th><th>{{ __('nav.exporters') }}</th><th>{{ __('order.total_price') }}</th><th>{{ __('common.status') }}</th></tr></thead>
                    <tbody>
                        @forelse($recentOrders as $ord)
                            <tr>
                                <td><a href="{{ route('buyer.orders.show', $ord) }}" class="font-mono-num font-bold text-primary-700 hover:underline">{{ $ord->order_number }}</a></td>
                                <td>{{ $ord->exporter->business_name }}</td>
                                <td class="font-mono-num font-semibold">{{ pt_money($ord->total_price, $ord->currency) }}</td>
                                <td><x-status-badge :status="$ord->status" /></td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted">{{ __('common.no_records') }}</td></tr>
>>>>>>> e97a005 (update penampilan)
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
