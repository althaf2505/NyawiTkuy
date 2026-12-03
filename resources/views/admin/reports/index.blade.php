@extends('layouts.dashboard', ['title' => 'Reports & Analytics', 'breadcrumb' => 'Admin / Reports'])

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Laporan Transaksi &amp; Pesan Kontak</h1>
<<<<<<< HEAD
            <p class="page-subtitle">Ringkasan volume perdagangan platform dan pesan masuk dari halaman Contact publik.</p>
=======
            <p class="page-subtitle">Ringkasan nilai transaksi per mata uang, performa eksportir, dan pesan masuk dari formulir publik.</p>
>>>>>>> 5b37df9 (Perbaikan)
        </div>
        <a href="{{ route('admin.reports.export') }}" class="btn btn-primary">Download Orders CSV ↓</a>
    </div>

    <div class="grid-2" style="margin-bottom:22px;">
<<<<<<< HEAD
        <div class="stat-card"><div class="lbl">Total Nilai Order (Non-Cancelled)</div><div class="val">USD {{ number_format((float)$totalOrderValue, 2) }}</div></div>
        <div class="stat-card"><div class="lbl">Total Pembayaran Terverifikasi</div><div class="val">USD {{ number_format((float)$verifiedPaymentValue, 2) }}</div></div>
    </div>

    <div class="grid-2">
        <div class="card">
            <div class="card-header"><h2 class="card-title">Rekap Order Berdasarkan Status</h2></div>
            <div class="table-responsive">
                <table class="table">
                    <thead><tr><th>Status</th><th>Jumlah Order</th><th>Total Nilai</th></tr></thead>
                    <tbody>
                        @foreach($ordersByStatus as $row)
                            <tr>
                                <td><x-status-badge :status="$row->status" /></td>
                                <td>{{ $row->count }}</td>
                                <td>USD {{ number_format((float)$row->total_amount, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><h2 class="card-title">Top Perusahaan Eksportir</h2></div>
            <div class="table-responsive">
                <table class="table">
                    <thead><tr><th>Perusahaan</th><th>Total Order</th><th>Total Nilai</th></tr></thead>
                    <tbody>
                        @foreach($topExporters as $exp)
                            <tr>
                                <td><strong>{{ $exp->exporter?->business_name ?? '-' }}</strong></td>
                                <td>{{ $exp->orders_count }}</td>
                                <td>USD {{ number_format((float)$exp->total_value, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

=======
        <div class="stat-card">
            <div class="lbl">Total Nilai Order Aktif (Non-Cancelled)</div>
            @forelse($orderTotalsByCurrency as $row)
                <div class="val" style="font-size:24px;">{{ $row->currency }} {{ number_format((float)$row->total_amount, 2) }} <span style="font-size:12px;color:var(--muted);font-family:var(--sans);">({{ $row->orders_count }} order)</span></div>
            @empty
                <div class="val" style="font-size:24px;">0</div>
            @endforelse
        </div>
        <div class="stat-card">
            <div class="lbl">Total Pembayaran Terverifikasi Admin</div>
            @forelse($verifiedPaymentsByCurrency as $row)
                <div class="val" style="font-size:24px;">{{ $row->currency }} {{ number_format((float)$row->total_amount, 2) }} <span style="font-size:12px;color:var(--muted);font-family:var(--sans);">({{ $row->payments_count }} payment)</span></div>
            @empty
                <div class="val" style="font-size:24px;">0</div>
            @endforelse
        </div>
    </div>

    <div class="grid-2">
        <div class="card">
            <div class="card-header"><h2 class="card-title">Rekap Order Berdasarkan Status</h2></div>
            <div class="table-responsive">
                <table class="table">
                    <thead><tr><th>Status</th><th>Jumlah Order</th><th>Total Nilai</th></tr></thead>
                    <tbody>
                        @foreach($ordersByStatus as $row)
                            <tr>
                                <td><a href="{{ route('admin.orders.index', ['status' => $row->status]) }}"><x-status-badge :status="$row->status" /></a></td>
                                <td>{{ $row->count }}</td>
                                <td>{{ $row->currency }} {{ number_format((float)$row->total_amount, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><h2 class="card-title">Top Perusahaan Eksportir</h2></div>
            <div class="table-responsive">
                <table class="table">
                    <thead><tr><th>Perusahaan</th><th>Total Order</th><th>Total Nilai</th></tr></thead>
                    <tbody>
                        @foreach($topExporters as $exp)
                            <tr>
                                <td>
                                    @if($exp->exporter)
                                        <a href="{{ route('admin.exporters.show', $exp->exporter) }}" style="color:var(--green);font-weight:700;">{{ $exp->exporter->business_name }}</a>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>{{ $exp->orders_count }}</td>
                                <td>{{ $exp->currency }} {{ number_format((float)$exp->total_value, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

>>>>>>> 5b37df9 (Perbaikan)
    <div class="card">
        <div class="card-header"><h2 class="card-title">Pesan Masuk dari Formulir Contact</h2></div>
        <div class="table-responsive">
            <table class="table">
<<<<<<< HEAD
                <thead><tr><th>Pengirim</th><th>Perusahaan &amp; Negara</th><th>Subjek &amp; Pesan</th><th>Tanggal</th></tr></thead>
                <tbody>
                    @forelse($contactMessages as $msg)
                        <tr>
                            <td><strong>{{ $msg->name }}</strong><div style="font-size:11px;color:var(--muted);">{{ $msg->email }}</div></td>
                            <td>{{ $msg->company_name ?? '-' }}<div style="font-size:11px;color:var(--muted);">{{ $msg->country }}</div></td>
                            <td><strong>{{ $msg->subject ?? 'Pertanyaan' }}</strong><div style="font-size:12px;color:var(--muted);">{{ $msg->message }}</div></td>
                            <td>{{ $msg->created_at->format('d M Y H:i') }}</td>
=======
                <thead><tr><th>Pengirim</th><th>Perusahaan &amp; Negara</th><th>Subjek &amp; Pesan</th><th>Status &amp; Tindak Lanjut</th></tr></thead>
                <tbody>
                    @forelse($contactMessages as $msg)
                        <tr>
                            <td><strong>{{ $msg->name }}</strong><div style="font-size:11px;color:var(--muted);">{{ $msg->email }}</div><div style="font-size:11px;color:var(--muted);">{{ $msg->created_at->format('d M Y H:i') }}</div></td>
                            <td>{{ $msg->company_name ?? '-' }}<div style="font-size:11px;color:var(--muted);">{{ $msg->country }}</div></td>
                            <td><strong>{{ $msg->subject ?? 'Pertanyaan' }}</strong><div style="font-size:12px;color:var(--muted);">{{ $msg->message }}</div></td>
                            <td>
                                <form method="POST" action="{{ route('admin.reports.contact-status', $msg) }}" style="display:flex;gap:6px;align-items:center;">
                                    @csrf
                                    @method('PATCH')
                                    <select class="form-select" name="status" style="padding:4px 8px;font-size:12px;width:auto;">
                                        @foreach(['new', 'reviewed', 'resolved'] as $st)
                                            <option value="{{ $st }}" @selected($msg->status === $st)>{{ ucfirst($st) }}</option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="btn btn-secondary btn-sm">Update</button>
                                </form>
                            </td>
>>>>>>> 5b37df9 (Perbaikan)
                        </tr>
                    @empty
                        <tr><td colspan="4" style="text-align:center;color:var(--muted);">Belum ada pesan kontak masuk.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
