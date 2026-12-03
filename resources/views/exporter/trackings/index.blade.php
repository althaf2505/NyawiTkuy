<<<<<<< HEAD
@extends('layouts.dashboard', ['title' => 'Export Tracking', 'breadcrumb' => 'Exporter / Export Tracking'])
=======
@extends('layouts.dashboard', ['title' => __('nav.export_tracking'), 'breadcrumb' => __('common.role_exporter').' / '.__('nav.export_tracking')])
>>>>>>> e97a005 (update penampilan)

@section('content')
    <div class="page-header">
        <div>
<<<<<<< HEAD
            <h1 class="page-title">Pelacakan Pengiriman Ekspor</h1>
            <p class="page-subtitle">Kelola dokumen ekspor dan perbarui posisi kapal/kargo untuk pesanan yang pembayarannya sudah diverifikasi.</p>
=======
            <h1 class="page-title">{{ __('tracking.title') }}</h1>
            <p class="page-subtitle">{{ __('exporter.tracking_subtitle') }}</p>
>>>>>>> e97a005 (update penampilan)
        </div>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table">
<<<<<<< HEAD
                <thead><tr><th>Order</th><th>Buyer &amp; Tujuan</th><th>Produk</th><th>Update Terakhir</th><th>Status Order</th><th>Aksi</th></tr></thead>
                <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td><strong>{{ $order->order_number }}</strong></td>
                            <td>{{ $order->buyer->company_name ?? $order->buyer->name }} · {{ $order->destination_country }}</td>
                            <td>{{ $order->product->name }} ({{ number_format((float)$order->quantity, 2) }} {{ $order->unit }})</td>
                            <td>
                                @if($order->latestTracking)
                                    <strong>{{ $order->latestTracking->location }}</strong>
                                    <div style="font-size:11px;color:var(--muted);">{{ $order->latestTracking->tracking_date->format('d M Y H:i') }}</div>
                                @else
                                    <span style="color:var(--muted);font-size:12px;">Belum ada tracking</span>
                                @endif
                            </td>
                            <td><x-status-badge :status="$order->status" /></td>
                            <td><a href="{{ route('exporter.orders.show', $order) }}" class="btn btn-primary btn-sm">Update Tracking</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" style="text-align:center;color:var(--muted);">Belum ada pesanan dalam tahap pemrosesan/pengiriman.</td></tr>
=======
                <thead><tr><th>{{ __('order.number') }}</th><th>{{ __('common.role_buyer') }}</th><th>{{ __('rfq.product') }}</th><th>{{ __('tracking.location') }}</th><th>{{ __('common.status') }}</th><th>{{ __('common.actions') }}</th></tr></thead>
                <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td><strong class="font-mono-num">{{ $order->order_number }}</strong></td>
                            <td>{{ $order->buyer->company_name ?? $order->buyer->name }} · {{ $order->destination_country }}</td>
                            <td>{{ $order->product->name }} (<span class="font-mono-num">{{ pt_number($order->quantity) }} {{ $order->unit }}</span>)</td>
                            <td>
                                @if($order->latestTracking)
                                    <strong>{{ $order->latestTracking->location }}</strong>
                                    <div class="font-mono-num text-[11px] text-muted">{{ pt_datetime($order->latestTracking->tracking_date) }}</div>
                                @else
                                    <span class="text-muted text-[12px]">{{ __('buyer.no_tracking_updates') }}</span>
                                @endif
                            </td>
                            <td><x-status-badge :status="$order->status" /></td>
                            <td><a href="{{ route('exporter.orders.show', $order) }}" class="btn btn-primary btn-sm">{{ __('tracking.add_update') }}</a></td>
                        </tr>
                    @empty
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
