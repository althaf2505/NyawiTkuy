<<<<<<< HEAD
@extends('layouts.dashboard', ['title' => 'Shipment Tracking', 'breadcrumb' => 'Buyer / Shipment Tracking'])
=======
@extends('layouts.dashboard', ['title' => __('nav.shipment_tracking'), 'breadcrumb' => __('common.role_buyer').' / '.__('nav.shipment_tracking')])
>>>>>>> e97a005 (update penampilan)

@section('content')
    <div class="page-header">
        <div>
<<<<<<< HEAD
            <h1 class="page-title">Pelacakan Pengiriman Ekspor</h1>
<<<<<<< HEAD
            <p class="page-subtitle">Pantau posisi kapal dan perkembangan pengiriman seluruh pesanan ekspor Anda.</p>
=======
            <p class="page-subtitle">Pantau posisi kapal, nomor B/L, ETA, dan perkembangan pengiriman seluruh pesanan ekspor Anda.</p>
>>>>>>> 5b37df9 (Perbaikan)
=======
            <h1 class="page-title">{{ __('tracking.title') }}</h1>
            <p class="page-subtitle">{{ __('buyer.tracking_subtitle') }}</p>
>>>>>>> e97a005 (update penampilan)
        </div>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table">
<<<<<<< HEAD
<<<<<<< HEAD
                <thead><tr><th>Order</th><th>Eksportir</th><th>Produk &amp; Tujuan</th><th>Lokasi Terakhir</th><th>Status</th><th>Aksi</th></tr></thead>
=======
                <thead><tr><th>Order</th><th>Eksportir</th><th>Produk &amp; Tujuan</th><th>Carrier &amp; Ref</th><th>Lokasi Terakhir</th><th>Status</th><th>Aksi</th></tr></thead>
>>>>>>> 5b37df9 (Perbaikan)
                <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td><strong>{{ $order->order_number }}</strong></td>
=======
                <thead><tr><th>{{ __('order.number') }}</th><th>{{ __('nav.exporters') }}</th><th>{{ __('rfq.product') }}</th><th>{{ __('tracking.carrier') }}</th><th>{{ __('tracking.location') }}</th><th>{{ __('common.status') }}</th><th>{{ __('common.actions') }}</th></tr></thead>
                <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td><strong class="font-mono-num">{{ $order->order_number }}</strong></td>
>>>>>>> e97a005 (update penampilan)
                            <td>{{ $order->exporter->business_name }}</td>
                            <td>{{ $order->product->name }} → {{ $order->destination_country }}</td>
                            <td>
                                @if($order->latestTracking)
<<<<<<< HEAD
<<<<<<< HEAD
                                    <strong>{{ $order->latestTracking->location }}</strong>
                                    <div style="font-size:11px;color:var(--muted);">{{ $order->latestTracking->tracking_date->format('d M Y H:i') }}</div>
                                @else
                                    <span style="color:var(--muted);font-size:12px;">Menunggu proses</span>
=======
                                    <div>{{ $order->latestTracking->carrier ?? '-' }}</div>
                                    <div style="font-size:11px;color:var(--muted);">{{ $order->latestTracking->tracking_reference ?? '' }}</div>
                                @else
                                    <span style="color:var(--muted);font-size:12px;">-</span>
=======
                                    <div>{{ $order->latestTracking->carrier ?? '-' }}</div>
                                    <div class="font-mono-num text-[11px] text-muted">{{ $order->latestTracking->tracking_reference ?? '' }}</div>
                                @else
                                    <span class="text-muted text-[12px]">-</span>
>>>>>>> e97a005 (update penampilan)
                                @endif
                            </td>
                            <td>
                                @if($order->latestTracking)
                                    <strong>{{ $order->latestTracking->location }}</strong>
<<<<<<< HEAD
                                    <div style="font-size:11px;color:var(--muted);">{{ $order->latestTracking->tracking_date->format('d M Y H:i') }}</div>
                                @else
                                    <span style="color:var(--muted);font-size:12px;">Menunggu verifikasi/proses</span>
>>>>>>> 5b37df9 (Perbaikan)
                                @endif
                            </td>
                            <td><x-status-badge :status="$order->status" /></td>
                            <td><a href="{{ route('buyer.orders.show', $order) }}" class="btn btn-secondary btn-sm">Lihat Linimasa</a></td>
                        </tr>
                    @empty
<<<<<<< HEAD
                        <tr><td colspan="6" style="text-align:center;color:var(--muted);">Belum ada pengiriman untuk dilacak.</td></tr>
=======
                        <tr><td colspan="7" style="text-align:center;color:var(--muted);">Belum ada pengiriman untuk dilacak.</td></tr>
>>>>>>> 5b37df9 (Perbaikan)
=======
                                    <div class="font-mono-num text-[11px] text-muted">{{ pt_datetime($order->latestTracking->tracking_date) }}</div>
                                @else
                                    <span class="text-muted text-[12px]">{{ __('buyer.awaiting_process') }}</span>
                                @endif
                            </td>
                            <td><x-status-badge :status="$order->status" /></td>
                            <td><a href="{{ route('buyer.orders.show', $order) }}" class="btn btn-secondary btn-sm">{{ __('buyer.view_timeline') }}</a></td>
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
