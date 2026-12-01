@extends('layouts.dashboard', ['title' => 'Export Tracking', 'breadcrumb' => 'Exporter / Export Tracking'])

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Pelacakan Pengiriman Ekspor</h1>
            <p class="page-subtitle">Kelola dokumen ekspor dan perbarui posisi kapal/kargo untuk pesanan yang pembayarannya sudah diverifikasi.</p>
        </div>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table">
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
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($orders->hasPages())
            <div class="pagination-wrap">{{ $orders->links() }}</div>
        @endif
    </div>
@endsection
