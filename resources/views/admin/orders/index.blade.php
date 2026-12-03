<<<<<<< HEAD
@extends('layouts.dashboard', ['title' => 'Order Management', 'breadcrumb' => 'Admin / Orders'])
=======
@extends('layouts.dashboard', ['title' => __('nav.order_management'), 'breadcrumb' => __('common.role_admin').' / '.__('nav.orders')])
>>>>>>> e97a005 (update penampilan)

@section('content')
    <div class="page-header">
        <div>
<<<<<<< HEAD
            <h1 class="page-title">Monitoring Seluruh Pesanan</h1>
            <p class="page-subtitle">Pantau transaksi antara Buyer dan Eksportir di seluruh platform PalmTrade.</p>
=======
            <h1 class="page-title">{{ __('nav.order_management') }}</h1>
            <p class="page-subtitle">{{ __('admin.dashboard_subtitle') }}</p>
>>>>>>> e97a005 (update penampilan)
        </div>
    </div>

    <div class="card">
        <div class="card-header">
<<<<<<< HEAD
            <form method="GET" style="display:flex;gap:8px;flex-wrap:wrap;width:100%;">
                <input class="form-input" style="max-width:260px;" type="search" name="q" value="{{ $search }}" placeholder="Cari Order, Invoice, Buyer, Eksportir...">
                <select class="form-select" style="max-width:200px;" name="status">
                    <option value="">Semua Status</option>
                    @foreach(['pending_payment', 'payment_review', 'processing', 'shipped', 'completed', 'cancelled'] as $st)
                        <option value="{{ $st }}" @selected($status === $st)>{{ \Illuminate\Support\Str::headline($st) }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-primary btn-sm">Filter</button>
=======
            <form method="GET" class="flex gap-2 flex-wrap w-full">
                <input class="form-input max-w-[260px]" type="search" name="q" value="{{ $search }}" placeholder="{{ __('common.search') }}...">
                <select class="form-select max-w-[200px]" name="status">
                    <option value="">{{ __('buyer.all_statuses') }}</option>
                    @foreach(['pending_payment', 'payment_review', 'processing', 'shipped', 'completed', 'cancelled'] as $st)
                        <option value="{{ $st }}" @selected($status === $st)>{{ pt_status($st) }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-primary btn-sm">{{ __('common.filter') }}</button>
>>>>>>> e97a005 (update penampilan)
            </form>
        </div>
        <div class="table-responsive">
            <table class="table">
<<<<<<< HEAD
                <thead><tr><th>Order / Invoice</th><th>Buyer</th><th>Eksportir</th><th>Produk</th><th>Total Nilai</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td><strong>{{ $order->order_number }}</strong><div style="font-size:11px;color:var(--muted);">{{ $order->invoice_number }}</div></td>
                            <td>{{ $order->buyer->company_name ?? $order->buyer->name }}</td>
                            <td>{{ $order->exporter->business_name }}</td>
                            <td>{{ $order->product->name }}</td>
                            <td><strong>{{ $order->currency }} {{ number_format((float)$order->total_price, 2) }}</strong></td>
                            <td><x-status-badge :status="$order->status" /></td>
                            <td><a href="{{ route('admin.orders.show', $order) }}" class="btn btn-secondary btn-sm">Detail</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" style="text-align:center;color:var(--muted);">Belum ada pesanan tercatat.</td></tr>
=======
                <thead><tr><th>{{ __('order.number') }}</th><th>{{ __('common.role_buyer') }}</th><th>{{ __('nav.exporters') }}</th><th>{{ __('rfq.product') }}</th><th>{{ __('order.total_price') }}</th><th>{{ __('common.status') }}</th><th>{{ __('common.actions') }}</th></tr></thead>
                <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td><strong class="font-mono-num">{{ $order->order_number }}</strong><div class="font-mono-num text-[11px] text-muted">{{ $order->invoice_number }}</div></td>
                            <td>{{ $order->buyer->company_name ?? $order->buyer->name }}</td>
                            <td>{{ $order->exporter->business_name }}</td>
                            <td>{{ $order->product->name }}</td>
                            <td class="font-mono-num font-bold">{{ pt_money($order->total_price, $order->currency) }}</td>
                            <td><x-status-badge :status="$order->status" /></td>
                            <td><a href="{{ route('admin.orders.show', $order) }}" class="btn btn-secondary btn-sm">{{ __('common.detail') }}</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted">{{ __('common.no_records') }}</td></tr>
>>>>>>> e97a005 (update penampilan)
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($orders->hasPages())
            <div class="pagination-wrap">{{ $orders->links() }}</div>
        @endif
    </div>
@endsection
