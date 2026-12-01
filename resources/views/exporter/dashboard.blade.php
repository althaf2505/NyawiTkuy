@extends('layouts.dashboard', ['title' => 'Exporter Dashboard', 'breadcrumb' => 'Exporter / Dashboard'])

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">{{ $business?->business_name ?? 'Exporter Workspace' }}</h1>
            <p class="page-subtitle">Ringkasan produk, permintaan penawaran (RFQ), pesanan, dan progres pengiriman ekspor perusahaan Anda.</p>
        </div>
        @if($business && $business->isApproved())
            <a href="{{ route('exporter.products.create') }}" class="btn btn-primary">+ Ajukan Produk Baru</a>
        @endif
    </div>

    @if($business && $business->verification_status === 'pending')
        <div class="alert alert-warning">
            <div>
                <strong>Status Verifikasi Perusahaan: Pending</strong><br>
                <span>Dokumen legalitas Anda sedang ditinjau Admin PalmTrade. Anda dapat melengkapi profil dan mengunggah dokumen pendukung, namun produk belum dapat dipublikasikan sebelum disetujui.</span>
            </div>
            <a href="{{ route('exporter.documents.index') }}" class="btn btn-secondary btn-sm">Kelola Dokumen</a>
        </div>
    @elseif($business && $business->verification_status === 'rejected')
        <div class="alert alert-danger">
            <div>
                <strong>Verifikasi Perusahaan Ditolak:</strong> {{ $business->rejection_reason ?? 'Silakan perbaiki profil dan unggah ulang dokumen legalitas.' }}
            </div>
            <a href="{{ route('exporter.profile') }}" class="btn btn-secondary btn-sm">Perbaiki &amp; Kirim Ulang</a>
        </div>
    @endif

    <div class="grid-3" style="margin-bottom:20px;">
        <div class="stat-card"><div class="lbl">Total Products</div><div class="val">{{ $stats['total_products'] }}</div></div>
        <div class="stat-card"><div class="lbl">Active Products</div><div class="val">{{ $stats['active_products'] }}</div></div>
        <div class="stat-card"><div class="lbl">Pending Products</div><div class="val">{{ $stats['pending_products'] }}</div></div>
        <div class="stat-card"><div class="lbl">Total Inquiries</div><div class="val">{{ $stats['total_inquiries'] }}</div></div>
        <div class="stat-card"><div class="lbl">Active Negotiations</div><div class="val">{{ $stats['active_negotiations'] }}</div></div>
        <div class="stat-card"><div class="lbl">Total Orders</div><div class="val">{{ $stats['total_orders'] }}</div></div>
        <div class="stat-card"><div class="lbl">Orders Awaiting Payment</div><div class="val">{{ $stats['orders_awaiting_payment'] }}</div></div>
        <div class="stat-card"><div class="lbl">Paid Orders</div><div class="val">{{ $stats['paid_orders'] }}</div></div>
        <div class="stat-card"><div class="lbl">Shipping Orders</div><div class="val">{{ $stats['shipping_orders'] }}</div></div>
    </div>

    <div class="grid-2">
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Inquiry Masuk Terbaru</h2>
                <a href="{{ route('exporter.inquiries.index') }}" class="btn btn-secondary btn-sm">Semua Inquiry</a>
            </div>
            <div class="table-responsive">
                <table class="table">
                    <thead><tr><th>No. Inquiry</th><th>Buyer</th><th>Produk</th><th>Status</th></tr></thead>
                    <tbody>
                        @forelse($recentInquiries as $inq)
                            <tr>
                                <td><a href="{{ route('exporter.inquiries.show', $inq) }}" style="color:var(--green);font-weight:700;">{{ $inq->inquiry_number }}</a></td>
                                <td>{{ $inq->buyer->company_name ?? $inq->buyer->name }}</td>
                                <td>{{ $inq->product->name }}</td>
                                <td><x-status-badge :status="$inq->status" /></td>
                            </tr>
                        @empty
                            <tr><td colspan="4" style="color:var(--muted);text-align:center;">Belum ada inquiry masuk.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Pesanan Ekspor Terbaru</h2>
                <a href="{{ route('exporter.orders.index') }}" class="btn btn-secondary btn-sm">Semua Order</a>
            </div>
            <div class="table-responsive">
                <table class="table">
                    <thead><tr><th>Order</th><th>Buyer</th><th>Total</th><th>Status</th></tr></thead>
                    <tbody>
                        @forelse($recentOrders as $ord)
                            <tr>
                                <td><a href="{{ route('exporter.orders.show', $ord) }}" style="color:var(--green);font-weight:700;">{{ $ord->order_number }}</a></td>
                                <td>{{ $ord->buyer->company_name ?? $ord->buyer->name }}</td>
                                <td>{{ $ord->currency }} {{ number_format((float)$ord->total_price, 2) }}</td>
                                <td><x-status-badge :status="$ord->status" /></td>
                            </tr>
                        @empty
                            <tr><td colspan="4" style="color:var(--muted);text-align:center;">Belum ada pesanan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
