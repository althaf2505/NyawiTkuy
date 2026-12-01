@extends('layouts.dashboard', ['title' => 'Shipment Tracking', 'breadcrumb' => 'Buyer / Shipment Tracking'])

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Pelacakan Pengiriman Ekspor</h1>
            <p class="page-subtitle">Pantau posisi kapal dan perkembangan pengiriman seluruh pesanan ekspor Anda.</p>
        </div>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table">
                <thead><tr><th>Order</th><th>Eksportir</th><th>Produk &amp; Tujuan</th><th>Lokasi Terakhir</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td><strong>{{ $order->order_number }}</strong></td>
                            <td>{{ $order->exporter->business_name }}</td>
                            <td>{{ $order->product->name }} → {{ $order->destination_country }}</td>
                            <td>
                                @if($order->latestTracking)
                                    <strong>{{ $order->latestTracking->location }}</strong>
                                    <div style="font-size:11px;color:var(--muted);">{{ $order->latestTracking->tracking_date->format('d M Y H:i') }}</div>
                                @else
                                    <span style="color:var(--muted);font-size:12px;">Menunggu proses</span>
                                @endif
                            </td>
                            <td><x-status-badge :status="$order->status" /></td>
                            <td><a href="{{ route('buyer.orders.show', $order) }}" class="btn btn-secondary btn-sm">Lihat Linimasa</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" style="text-align:center;color:var(--muted);">Belum ada pengiriman untuk dilacak.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($orders->hasPages())
            <div class="pagination-wrap">{{ $orders->links() }}</div>
        @endif
    </div>
@endsection
