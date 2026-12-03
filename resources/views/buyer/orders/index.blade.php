<<<<<<< HEAD
@extends('layouts.dashboard', ['title' => 'My Orders', 'breadcrumb' => 'Buyer / My Orders'])
=======
@extends('layouts.dashboard', ['title' => __('nav.my_orders'), 'breadcrumb' => __('common.role_buyer').' / '.__('nav.my_orders')])
>>>>>>> e97a005 (update penampilan)

@section('content')
    <div class="page-header">
        <div>
<<<<<<< HEAD
            <h1 class="page-title">Pesanan Saya (My Orders)</h1>
            <p class="page-subtitle">Lihat invoice, unggah bukti transfer manual, dan pantau progres pemenuhan ekspor.</p>
=======
            <h1 class="page-title">{{ __('nav.my_orders') }}</h1>
            <p class="page-subtitle">{{ __('buyer.orders_subtitle') }}</p>
>>>>>>> e97a005 (update penampilan)
        </div>
    </div>

    <div class="card">
        <div class="card-header">
<<<<<<< HEAD
            <form method="GET" style="display:flex;gap:8px;">
                <select class="form-select" name="status" style="max-width:220px;">
                    <option value="">Semua Status</option>
                    @foreach(['pending_payment', 'payment_review', 'processing', 'shipped', 'completed', 'cancelled'] as $st)
                        <option value="{{ $st }}" @selected($status === $st)>{{ \Illuminate\Support\Str::headline($st) }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-primary btn-sm">Filter</button>
=======
            <form method="GET" class="flex gap-2">
                <select class="form-select max-w-[220px]" name="status">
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
                <thead><tr><th>Order / Invoice</th><th>Eksportir</th><th>Produk</th><th>Total Tagihan</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td><strong>{{ $order->order_number }}</strong><div style="font-size:11px;color:var(--muted);">{{ $order->invoice_number }}</div></td>
                            <td>{{ $order->exporter->business_name }}</td>
                            <td>{{ $order->product->name }}<div style="font-size:11px;color:var(--muted);">{{ number_format((float)$order->quantity, 2) }} {{ $order->unit }}</div></td>
                            <td><strong>{{ $order->currency }} {{ number_format((float)$order->total_price, 2) }}</strong></td>
                            <td><x-status-badge :status="$order->status" /></td>
                            <td>
                                <div style="display:flex;gap:6px;">
                                    <a href="{{ route('buyer.orders.show', $order) }}" class="btn btn-primary btn-sm">Detail &amp; Bayar</a>
                                    <a href="{{ route('buyer.orders.invoice', $order) }}" class="btn btn-secondary btn-sm">Invoice</a>
=======
                <thead><tr><th>{{ __('order.number') }}</th><th>{{ __('nav.exporters') }}</th><th>{{ __('rfq.product') }}</th><th>{{ __('order.total_price') }}</th><th>{{ __('common.status') }}</th><th>{{ __('common.actions') }}</th></tr></thead>
                <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td><strong class="font-mono-num">{{ $order->order_number }}</strong><div class="text-[11px] font-mono-num text-muted">{{ $order->invoice_number }}</div></td>
                            <td>{{ $order->exporter->business_name }}</td>
                            <td>{{ $order->product->name }}<div class="text-[11px] font-mono-num text-muted">{{ pt_number($order->quantity) }} {{ $order->unit }}</div></td>
                            <td class="font-mono-num font-bold">{{ pt_money($order->total_price, $order->currency) }}</td>
                            <td><x-status-badge :status="$order->status" /></td>
                            <td>
                                <div class="flex gap-2">
                                    <a href="{{ route('buyer.orders.show', $order) }}" class="btn btn-primary btn-sm">{{ __('buyer.view_and_pay') }}</a>
                                    <a href="{{ route('buyer.orders.invoice', $order) }}" class="btn btn-secondary btn-sm">{{ __('order.invoice_number') }}</a>
>>>>>>> e97a005 (update penampilan)
                                </div>
                            </td>
                        </tr>
                    @empty
<<<<<<< HEAD
                        <tr><td colspan="6" style="text-align:center;color:var(--muted);">Belum ada pesanan.</td></tr>
=======
                        <tr><td colspan="6" class="text-center text-muted">{{ __('common.no_records') }}</td></tr>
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
