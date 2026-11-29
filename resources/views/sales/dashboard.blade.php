@extends('layouts.dashboard', ['breadcrumb' => 'Dashboard Sales', 'title' => $title])

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Koordinasi & Monitoring Penjualan</h1>
        <p class="page-subtitle">Portal Sales Representative untuk pemantauan alur transaksi dan tindak lanjut permintaan buyer.</p>
    </div>
</div>

<div class="grid-4" style="margin-bottom: 28px;">
    @foreach($metrics as $metric)
        <div class="stat-card">
            <div class="lbl">{{ $metric['label'] }}</div>
            <div class="val">{{ $metric['value'] }}</div>
        </div>
    @endforeach
</div>

<div class="card" style="margin-bottom: 28px; background: linear-gradient(135deg, rgba(29, 91, 67, 0.06) 0%, rgba(18, 60, 46, 0.03) 100%); border-left: 4px solid var(--brass);">
    <div class="card-body">
        <h3 style="font-size: 14px; font-weight: 700; color: var(--forest); margin-bottom: 6px;">Batasan & Kewenangan Sales Representative</h3>
        <p style="font-size: 13px; color: var(--muted); line-height: 1.6;">
            Sebagai koordinator penjualan PalmTrade, Anda berwenang memantau perkembangan RFQ, alur negosiasi, status order, dan pengiriman kapal.
            Sesuai tata kelola ekspor komoditas internasional, penetapan harga akhir dan verifikasi pembayaran dilakukan langsung oleh Manajemen Eksportir (Admin).
        </p>
    </div>
</div>

<div class="grid-2">
    <!-- Recent RFQs -->
    <div class="card">
        <div class="card-header">
            <span class="card-title">Permintaan RFQ Terkini</span>
            <a href="{{ route('sales.monitoring', 'rfqs') }}" class="btn btn-secondary btn-sm">Lihat Semua →</a>
        </div>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Nomor RFQ</th>
                        <th>Perusahaan / Negara</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentRfqs as $rfq)
                        <tr>
                            <td>
                                <strong>{{ $rfq->quotation_number }}</strong>
                                <div style="font-size:11px; color:var(--muted)">{{ $rfq->created_at->format('d M Y') }}</div>
                            </td>
                            <td>
                                <strong>{{ $rfq->user ? $rfq->user->company_name : '-' }}</strong>
                                <div style="font-size:11px; color:var(--muted)">{{ $rfq->destination_country }}</div>
                            </td>
                            <td>
                                @php
                                    $statusIndo = match($rfq->status) {
                                        'submitted' => 'Diajukan',
                                        'under_review' => 'Peninjauan',
                                        'quoted' => 'Penawaran Diberikan',
                                        'accepted' => 'Disetujui',
                                        'rejected' => 'Ditolak',
                                        default => str_replace('_', ' ', $rfq->status),
                                    };
                                @endphp
                                <span class="badge badge-{{ $rfq->status }}">{{ $statusIndo }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" style="text-align:center; padding:30px; color:var(--muted);">Belum ada RFQ masuk.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Recent Orders -->
    <div class="card">
        <div class="card-header">
            <span class="card-title">Pesanan Perdagangan Terkini</span>
            <a href="{{ route('sales.monitoring', 'orders') }}" class="btn btn-secondary btn-sm">Lihat Semua →</a>
        </div>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Nomor Pesanan</th>
                        <th>Perusahaan Pembeli</th>
                        <th>Status Transaksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentOrders as $order)
                        <tr>
                            <td>
                                <strong>{{ $order->order_number }}</strong>
                                <div style="font-size:11px; color:var(--muted)">{{ $order->created_at->format('d M Y') }}</div>
                            </td>
                            <td>
                                <strong>{{ $order->user ? $order->user->company_name : '-' }}</strong>
                                <div style="font-size:11px; color:var(--muted)">{{ $order->user ? $order->user->country : '-' }}</div>
                            </td>
                            <td>
                                @php
                                    $statusIndo = match($order->status) {
                                        'awaiting_payment' => 'Menunggu Pembayaran',
                                        'processing' => 'Diproses',
                                        'shipped' => 'Dalam Pengiriman',
                                        'completed' => 'Selesai',
                                        default => str_replace('_', ' ', $order->status),
                                    };
                                @endphp
                                <span class="badge badge-{{ $order->status }}">{{ $statusIndo }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" style="text-align:center; padding:30px; color:var(--muted);">Belum ada pesanan aktif.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
