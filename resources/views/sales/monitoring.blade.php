@extends('layouts.dashboard', ['breadcrumb' => 'Monitoring', 'title' => $title])

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">{{ $title }}</h1>
        <p class="page-subtitle">Portal koordinasi pemantauan transaksi komoditas ekspor.</p>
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

@if($area === 'follow-ups')
    <!-- Follow-up Activity Dashboard -->
    <div class="grid-3" style="margin-bottom:24px;">
        <!-- Pending RFQs to follow up -->
        <div class="card">
            <div class="card-header">
                <span class="card-title">1. RFQ Perlu Tanggapan</span>
            </div>
            <div class="card-body" style="padding:16px;">
                @forelse($pendingRfqs as $rfq)
                    <div style="padding:12px; border-bottom:1px solid var(--line);">
                        <strong>{{ $rfq->quotation_number }}</strong>
                        <div style="font-size:12px; color:var(--forest)">{{ $rfq->user ? $rfq->user->company_name : '-' }} ({{ $rfq->destination_country }})</div>
                        <div style="font-size:11px; color:var(--muted); margin-top:4px;">Diajukan: {{ $rfq->created_at->diffForHumans() }}</div>
                        <span class="badge badge-submitted" style="margin-top:6px;">{{ $rfq->status }}</span>
                    </div>
                @empty
                    <div style="color:var(--muted); font-size:13px; padding:12px;">Tidak ada RFQ menunggu.</div>
                @endforelse
            </div>
        </div>

        <!-- Orders Awaiting Payment -->
        <div class="card">
            <div class="card-header">
                <span class="card-title">2. Follow-Up Pembayaran</span>
            </div>
            <div class="card-body" style="padding:16px;">
                @forelse($awaitingPayments as $ord)
                    <div style="padding:12px; border-bottom:1px solid var(--line);">
                        <strong>{{ $ord->order_number }}</strong>
                        <div style="font-size:12px; color:var(--forest)">{{ $ord->user ? $ord->user->company_name : '-' }}</div>
                        <div style="font-size:11px; color:var(--muted); margin-top:4px;">Incoterm: {{ $ord->trade_terms }}</div>
                        <span class="badge badge-awaiting_payment" style="margin-top:6px;">Menunggu Bukti Transfer</span>
                    </div>
                @empty
                    <div style="color:var(--muted); font-size:13px; padding:12px;">Semua pembayaran telah tertangani.</div>
                @endforelse
            </div>
        </div>

        <!-- Shipments in transit -->
        <div class="card">
            <div class="card-header">
                <span class="card-title">3. Pantau Pengiriman Kapal</span>
            </div>
            <div class="card-body" style="padding:16px;">
                @forelse($activeShipments as $shp)
                    <div style="padding:12px; border-bottom:1px solid var(--line);">
                        <strong>{{ $shp->tracking_reference ?? 'No Ref' }}</strong>
                        <div style="font-size:12px; color:var(--forest)">{{ $shp->origin }} → {{ $shp->destination }}</div>
                        <div style="font-size:11px; color:var(--muted); margin-top:4px;">Carrier: {{ $shp->carrier ?? 'TBA' }}</div>
                        <span class="badge badge-in_transit" style="margin-top:6px;">{{ $shp->status }}</span>
                    </div>
                @empty
                    <div style="color:var(--muted); font-size:13px; padding:12px;">Tidak ada kapal dalam pelayaran.</div>
                @endforelse
            </div>
        </div>
    </div>

@elseif($area === 'rfqs')
    <div class="card">
        <div class="card-header">
            <span class="card-title">Daftar Permintaan Penawaran (RFQ)</span>
        </div>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Nomor RFQ</th>
                        <th>Perusahaan Buyer</th>
                        <th>Negara & Pelabuhan Tujuan</th>
                        <th>Komoditas Diminta</th>
                        <th>Status</th>
                        <th>Tanggal Pengajuan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($items as $item)
                        <tr>
                            <td><strong>{{ $item->quotation_number }}</strong></td>
                            <td>
                                <strong>{{ $item->user ? $item->user->name : '-' }}</strong>
                                <div style="font-size:11px; color:var(--muted)">{{ $item->user ? $item->user->company_name : '-' }}</div>
                            </td>
                            <td>{{ $item->destination_country }} {{ $item->destination_port ? '('.$item->destination_port.')' : '' }}</td>
                            <td>
                                @foreach($item->items as $qItem)
                                    <div>{{ $qItem->product ? $qItem->product->name : 'Palm Oil' }} ({{ $qItem->quantity }} {{ $qItem->unit }})</div>
                                @endforeach
                            </td>
                            <td>
                                <span class="badge badge-{{ $item->status }}">{{ str_replace('_', ' ', $item->status) }}</span>
                            </td>
                            <td>{{ $item->created_at->format('d M Y') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align:center; padding:40px; color:var(--muted);">Tidak ada RFQ ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if(method_exists($items, 'links'))
            <div style="padding:16px;">{{ $items->links() }}</div>
        @endif
    </div>

@elseif($area === 'negotiations')
    <div class="card">
        <div class="card-header">
            <span class="card-title">Daftar Proses Negosiasi & Penawaran Berjalan</span>
        </div>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Nomor RFQ</th>
                        <th>Perusahaan Buyer</th>
                        <th>Negara Tujuan</th>
                        <th>Riwayat Versi Penawaran</th>
                        <th>Status Negosiasi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($items as $item)
                        <tr>
                            <td><strong>{{ $item->quotation_number }}</strong></td>
                            <td>
                                <strong>{{ $item->user ? $item->user->name : '-' }}</strong>
                                <div style="font-size:11px; color:var(--muted)">{{ $item->user ? $item->user->company_name : '-' }}</div>
                            </td>
                            <td>{{ $item->destination_country }}</td>
                            <td>
                                <div>Total Versi Penawaran: <strong>{{ $item->offers->count() }}</strong></div>
                                @if($latest = $item->offers->first())
                                    <div style="font-size:11px; color:var(--muted)">Penawaran terakhir oleh: <strong>{{ $latest->offered_by === 'admin' ? 'Eksportir (Seller)' : 'Pembeli (Buyer)' }}</strong></div>
                                @endif
                            </td>
                            <td>
                                <span class="badge badge-{{ $item->status }}">{{ str_replace('_', ' ', $item->status) }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align:center; padding:40px; color:var(--muted);">Tidak ada negosiasi aktif.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if(method_exists($items, 'links'))
            <div style="padding:16px;">{{ $items->links() }}</div>
        @endif
    </div>

@elseif($area === 'orders')
    <div class="card">
        <div class="card-header">
            <span class="card-title">Daftar Pesanan Komoditas (Orders)</span>
        </div>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Nomor Pesanan</th>
                        <th>Perusahaan Buyer</th>
                        <th>Incoterms & Syarat</th>
                        <th>Status Order</th>
                        <th>Status Pengiriman</th>
                        <th>Tanggal Dibuat</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($items as $item)
                        <tr>
                            <td><strong>{{ $item->order_number }}</strong></td>
                            <td>
                                <strong>{{ $item->user ? $item->user->name : '-' }}</strong>
                                <div style="font-size:11px; color:var(--muted)">{{ $item->user ? $item->user->company_name : '-' }}</div>
                            </td>
                            <td>{{ $item->trade_terms }} ({{ $item->payment_terms }})</td>
                            <td>
                                <span class="badge badge-{{ $item->status }}">{{ str_replace('_', ' ', $item->status) }}</span>
                            </td>
                            <td>
                                @if($item->latestShipment)
                                    <span class="badge badge-{{ $item->latestShipment->status }}">{{ $item->latestShipment->status }}</span>
                                @else
                                    <span style="font-size:11px; color:var(--muted)">Belum dijadwalkan</span>
                                @endif
                            </td>
                            <td>{{ $item->created_at->format('d M Y') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align:center; padding:40px; color:var(--muted);">Tidak ada pesanan ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if(method_exists($items, 'links'))
            <div style="padding:16px;">{{ $items->links() }}</div>
        @endif
    </div>

@elseif($area === 'shipments')
    <div class="card">
        <div class="card-header">
            <span class="card-title">Daftar Pengiriman & Pelayaran Kapal</span>
        </div>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Ref Pelayaran</th>
                        <th>Pesanan Terkait</th>
                        <th>Rute Pengapalan</th>
                        <th>Carrier / Kapal</th>
                        <th>Perkiraan Tiba (ETA)</th>
                        <th>Status Milestone</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($items as $item)
                        <tr>
                            <td><strong>{{ $item->tracking_reference ?? 'No Ref' }}</strong></td>
                            <td>{{ $item->order ? $item->order->order_number : '-' }}</td>
                            <td>{{ $item->origin }} → {{ $item->destination }}</td>
                            <td>{{ $item->carrier ?? 'TBA' }}</td>
                            <td>{{ $item->estimated_arrival ? $item->estimated_arrival->format('d M Y') : '-' }}</td>
                            <td>
                                <span class="badge badge-{{ $item->status }}">{{ $item->status }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align:center; padding:40px; color:var(--muted);">Tidak ada pengiriman tercatat.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if(method_exists($items, 'links'))
            <div style="padding:16px;">{{ $items->links() }}</div>
        @endif
    </div>
@endif
@endsection
