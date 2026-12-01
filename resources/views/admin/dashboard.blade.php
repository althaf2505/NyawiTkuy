@extends('layouts.dashboard', ['title' => 'Admin Dashboard', 'breadcrumb' => 'Admin / Dashboard'])

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">PalmTrade Platform Governance</h1>
            <p class="page-subtitle">Pusat kendali verifikasi eksportir, moderasi produk, validasi pembayaran manual, dan pengawasan transaksi.</p>
        </div>
        <a href="{{ route('admin.reports.export') }}" class="btn btn-secondary">Export Orders CSV ↓</a>
    </div>

    <div class="grid-4" style="margin-bottom:22px;">
        <div class="stat-card"><div class="lbl">Total Users</div><div class="val">{{ $stats['total_users'] }}</div></div>
        <div class="stat-card"><div class="lbl">Total Exporters</div><div class="val">{{ $stats['total_exporters'] }}</div></div>
        <div class="stat-card"><div class="lbl">Total Buyers</div><div class="val">{{ $stats['total_buyers'] }}</div></div>
        <div class="stat-card"><div class="lbl">Pending Exporter Verif.</div><div class="val">{{ $stats['pending_exporters'] }}</div></div>
        <div class="stat-card"><div class="lbl">Pending Product Approval</div><div class="val">{{ $stats['pending_products'] }}</div></div>
        <div class="stat-card"><div class="lbl">Total Products</div><div class="val">{{ $stats['total_products'] }}</div></div>
        <div class="stat-card"><div class="lbl">Total Inquiries</div><div class="val">{{ $stats['total_inquiries'] }}</div></div>
        <div class="stat-card"><div class="lbl">Total Orders</div><div class="val">{{ $stats['total_orders'] }}</div></div>
        <div class="stat-card"><div class="lbl">Pending Payment Verif.</div><div class="val">{{ $stats['pending_payments'] }}</div></div>
        <div class="stat-card"><div class="lbl">Verified Payments</div><div class="val">{{ $stats['verified_payments'] }}</div></div>
    </div>

    <div class="grid-2">
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Antrean Verifikasi Eksportir</h2>
                <a href="{{ route('admin.exporters.index', ['status' => 'pending']) }}" class="btn btn-secondary btn-sm">Lihat Semua</a>
            </div>
            <div class="table-responsive">
                <table class="table">
                    <thead><tr><th>Perusahaan</th><th>Legalitas</th><th>Status</th><th>Aksi</th></tr></thead>
                    <tbody>
                        @forelse($pendingBusinesses as $biz)
                            <tr>
                                <td><strong>{{ $biz->business_name }}</strong><div style="font-size:11px;color:var(--muted);">{{ $biz->country }}</div></td>
                                <td>{{ $biz->legal_number }}</td>
                                <td><x-status-badge :status="$biz->verification_status" /></td>
                                <td><a href="{{ route('admin.exporters.show', $biz) }}" class="btn btn-primary btn-sm">Periksa</a></td>
                            </tr>
                        @empty
                            <tr><td colspan="4" style="text-align:center;color:var(--muted);">Tidak ada eksportir menunggu verifikasi.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Antrean Verifikasi Pembayaran</h2>
                <a href="{{ route('admin.payments.index', ['status' => 'waiting_verification']) }}" class="btn btn-secondary btn-sm">Lihat Semua</a>
            </div>
            <div class="table-responsive">
                <table class="table">
                    <thead><tr><th>Payment</th><th>Order</th><th>Nominal</th><th>Aksi</th></tr></thead>
                    <tbody>
                        @forelse($pendingPaymentsList as $pay)
                            <tr>
                                <td><strong>{{ $pay->payment_number }}</strong><div style="font-size:11px;color:var(--muted);">{{ $pay->buyer->company_name ?? $pay->buyer->name }}</div></td>
                                <td>{{ $pay->order->order_number }}</td>
                                <td>{{ $pay->currency }} {{ number_format((float)$pay->amount, 2) }}</td>
                                <td><a href="{{ route('admin.payments.show', $pay) }}" class="btn btn-primary btn-sm">Verifikasi</a></td>
                            </tr>
                        @empty
                            <tr><td colspan="4" style="text-align:center;color:var(--muted);">Tidak ada pembayaran menunggu verifikasi.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="grid-2">
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Antrean Persetujuan Produk</h2>
                <a href="{{ route('admin.products.index', ['verification' => 'pending']) }}" class="btn btn-secondary btn-sm">Lihat Semua</a>
            </div>
            <div class="table-responsive">
                <table class="table">
                    <thead><tr><th>Produk</th><th>Eksportir</th><th>Harga Indikatif</th><th>Aksi</th></tr></thead>
                    <tbody>
                        @forelse($pendingProductsList as $prod)
                            <tr>
                                <td><strong>{{ $prod->name }}</strong><div style="font-size:11px;color:var(--muted);">{{ $prod->category?->name }}</div></td>
                                <td>{{ $prod->exporter->business_name }}</td>
                                <td>{{ $prod->formatted_price }}/{{ $prod->price_unit }}</td>
                                <td><a href="{{ route('admin.products.show', $prod) }}" class="btn btn-primary btn-sm">Tinjau</a></td>
                            </tr>
                        @empty
                            <tr><td colspan="4" style="text-align:center;color:var(--muted);">Tidak ada produk menunggu persetujuan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Aktivitas Platform Terkini</h2>
                <a href="{{ route('admin.logs.index') }}" class="btn btn-secondary btn-sm">Semua Log</a>
            </div>
            <div class="card-body">
                @forelse($recentLogs as $log)
                    <div style="padding:8px 0;border-bottom:1px solid var(--line);font-size:12px;">
                        <strong>{{ $log->action }}</strong> · {{ $log->description }}
                        <div style="font-size:11px;color:var(--muted);">{{ $log->created_at?->diffForHumans() }} {{ $log->user ? 'oleh '.$log->user->name : '' }}</div>
                    </div>
                @empty
                    <p style="color:var(--muted);font-size:12px;">Belum ada aktivitas tercatat.</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection
