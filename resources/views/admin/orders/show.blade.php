@extends('layouts.dashboard', ['title' => $order->order_number, 'breadcrumb' => 'Admin / Orders / ' . $order->order_number])

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Order {{ $order->order_number }}</h1>
            <p class="page-subtitle">Invoice: {{ $order->invoice_number }} · Buyer: {{ $order->buyer->company_name }} · Eksportir: {{ $order->exporter->business_name }}</p>
        </div>
        <div style="display:flex;gap:8px;align-items:center;">
            <x-status-badge :status="$order->status" />
            <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary btn-sm">← Kembali</a>
        </div>
    </div>

    <div class="grid-4" style="margin-bottom:22px;">
        <div class="stat-card"><div class="lbl">Produk</div><div style="font-weight:700;margin-top:6px;">{{ $order->product->name }}</div></div>
        <div class="stat-card"><div class="lbl">Kuantitas</div><div style="font-weight:700;margin-top:6px;">{{ number_format((float)$order->quantity, 2) }} {{ $order->unit }}</div></div>
        <div class="stat-card"><div class="lbl">Harga Final</div><div style="font-weight:700;margin-top:6px;">{{ $order->currency }} {{ number_format((float)$order->agreed_price, 2) }}</div></div>
        <div class="stat-card"><div class="lbl">Total Nilai</div><div style="font-weight:700;margin-top:6px;">{{ $order->currency }} {{ number_format((float)$order->total_price, 2) }}</div></div>
    </div>

    <div class="grid-2">
        <div class="card">
            <div class="card-header"><h2 class="card-title">Riwayat Pembayaran</h2></div>
            <div class="card-body">
                @forelse($order->payments as $pay)
                    <div style="border:1px solid var(--line);padding:12px;border-radius:6px;margin-bottom:10px;">
                        <div style="display:flex;justify-content:space-between;align-items:center;">
                            <strong>{{ $pay->payment_number }}</strong>
                            <x-status-badge :status="$pay->payment_status" />
                        </div>
                        <div style="font-size:12px;color:var(--muted);margin-top:4px;">{{ $pay->currency }} {{ number_format((float)$pay->amount, 2) }} · {{ $pay->bank_name }}</div>
                        <div style="margin-top:8px;"><a href="{{ route('admin.payments.show', $pay) }}" class="btn btn-primary btn-sm">Tinjau Pembayaran</a></div>
                    </div>
                @empty
                    <p style="font-size:13px;color:var(--muted);">Belum ada pembayaran diunggah.</p>
                @endforelse
            </div>
        </div>

        <div class="card">
            <div class="card-header"><h2 class="card-title">Dokumen &amp; Pelacakan Pengiriman</h2></div>
            <div class="card-body">
                <h3 style="font-size:13px;color:var(--forest);margin-bottom:8px;">Dokumen Ekspor</h3>
                @forelse($order->documents as $doc)
                    <div style="display:flex;justify-content:space-between;align-items:center;padding:8px 10px;border:1px solid var(--line);border-radius:4px;margin-bottom:6px;">
                        <span style="font-size:12px;"><strong>{{ $doc->title }}</strong> ({{ $doc->document_type }})</span>
                        <a href="{{ route('admin.orders.documents.download', $doc) }}" class="btn btn-secondary btn-sm">Unduh</a>
                    </div>
                @empty
                    <p style="font-size:12px;color:var(--muted);margin-bottom:14px;">Belum ada dokumen ekspor.</p>
                @endforelse

                <h3 style="font-size:13px;color:var(--forest);margin:14px 0 8px;">Linimasa Pengiriman</h3>
                @forelse($order->trackings as $trk)
                    <div style="border-left:2px solid var(--green);padding-left:12px;margin-bottom:10px;font-size:12px;">
                        <x-status-badge :status="$trk->status" /> · <strong>{{ $trk->location }}</strong> ({{ $trk->tracking_date->format('d M Y') }})
                        <div style="color:var(--muted);margin-top:2px;">{{ $trk->description }}</div>
                    </div>
                @empty
                    <p style="font-size:12px;color:var(--muted);">Belum ada catatan pengiriman.</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection
