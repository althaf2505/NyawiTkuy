@extends('layouts.dashboard', ['title' => 'Shipment Tracking', 'breadcrumb' => 'Buyer / Shipment Tracking'])

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Pelacakan Pengiriman Ekspor</h1>
<<<<<<< HEAD
            <p class="page-subtitle">Pantau posisi kapal dan perkembangan pengiriman seluruh pesanan ekspor Anda.</p>
=======
            <p class="page-subtitle">Pantau posisi kapal, nomor B/L, ETA, dan perkembangan pengiriman seluruh pesanan ekspor Anda.</p>
>>>>>>> 5b37df9 (Perbaikan)
        </div>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table">
<<<<<<< HEAD
                <thead><tr><th>Order</th><th>Eksportir</th><th>Produk &amp; Tujuan</th><th>Lokasi Terakhir</th><th>Status</th><th>Aksi</th></tr></thead>
=======
                <thead><tr><th>Order</th><th>Eksportir</th><th>Produk &amp; Tujuan</th><th>Carrier &amp; Ref</th><th>Lokasi Terakhir</th><th>Status</th><th>Aksi</th></tr></thead>
>>>>>>> 5b37df9 (Perbaikan)
                <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td><strong>{{ $order->order_number }}</strong></td>
                            <td>{{ $order->exporter->business_name }}</td>
                            <td>{{ $order->product->name }} → {{ $order->destination_country }}</td>
                            <td>
                                @if($order->latestTracking)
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
                                @endif
                            </td>
                            <td>
                                @if($order->latestTracking)
                                    <strong>{{ $order->latestTracking->location }}</strong>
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
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($orders->hasPages())
            <div class="pagination-wrap">{{ $orders->links() }}</div>
        @endif
    </div>
@endsection
