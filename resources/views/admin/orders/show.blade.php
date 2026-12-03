@extends('layouts.dashboard', ['title' => $order->order_number, 'breadcrumb' => 'Admin / Orders / ' . $order->order_number])

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Order {{ $order->order_number }}</h1>
<<<<<<< HEAD
            <p class="page-subtitle">Invoice: {{ $order->invoice_number }} · Buyer: {{ $order->buyer->company_name }} · Eksportir: {{ $order->exporter->business_name }}</p>
        </div>
        <div style="display:flex;gap:8px;align-items:center;">
            <x-status-badge :status="$order->status" />
            <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary btn-sm">← Kembali</a>
=======
            <p class="page-subtitle">
                Invoice: {{ $order->invoice_number }} ·
                Buyer: <a href="{{ route('admin.orders.index', ['buyer_id' => $order->buyer_id]) }}" style="color:var(--green);font-weight:700;">{{ $order->buyer->company_name ?? $order->buyer->name }}</a> ·
                Eksportir: <a href="{{ route('admin.exporters.show', $order->exporter) }}" style="color:var(--green);font-weight:700;">{{ $order->exporter->business_name }}</a>
            </p>
        </div>
        <div style="display:flex;gap:8px;align-items:center;">
            <x-status-badge :status="$order->status" />
            <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary btn-sm">← Kembali</a>
        </div>
    </div>

    <div class="grid-4" style="margin-bottom:22px;">
        <div class="stat-card"><div class="lbl">Produk</div><div style="font-weight:700;margin-top:6px;"><a href="{{ route('admin.products.show', $order->product) }}" style="color:var(--green);">{{ $order->product->name }}</a></div></div>
        <div class="stat-card"><div class="lbl">Kuantitas</div><div style="font-weight:700;margin-top:6px;">{{ number_format((float)$order->quantity, 2) }} {{ $order->unit }}</div></div>
        <div class="stat-card"><div class="lbl">Harga Final</div><div style="font-weight:700;margin-top:6px;">{{ $order->currency }} {{ number_format((float)$order->agreed_price, 2) }}</div></div>
        <div class="stat-card"><div class="lbl">Total Nilai</div><div style="font-weight:700;margin-top:6px;">{{ $order->currency }} {{ number_format((float)$order->total_price, 2) }}</div></div>
    </div>

    <div class="grid-2">
        <div>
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
                            @if($pay->rejection_reason)<div style="font-size:11px;color:#c62828;margin-top:4px;">Alasan: {{ $pay->rejection_reason }}</div>@endif
                            <div style="margin-top:8px;"><a href="{{ route('admin.payments.show', $pay) }}" class="btn btn-primary btn-sm">Tinjau Pembayaran</a></div>
                        </div>
                    @empty
                        <p style="font-size:13px;color:var(--muted);">Belum ada pembayaran diunggah.</p>
                    @endforelse
                </div>
            </div>

            <div class="card">
                <div class="card-header"><h2 class="card-title">Riwayat Inquiry &amp; Negosiasi ({{ $order->inquiry?->inquiry_number }})</h2></div>
                <div class="card-body">
                    @if($order->inquiry)
                        @foreach($order->inquiry->negotiations as $neg)
                            <div style="border-bottom:1px solid var(--line);padding:8px 0;font-size:12px;">
                                <div style="display:flex;justify-content:space-between;">
                                    <strong>v{{ $neg->version }} ({{ ucfirst($neg->sender_role) }}) — {{ $neg->currency }} {{ number_format((float)$neg->proposed_price, 2) }} × {{ number_format((float)$neg->proposed_quantity, 2) }}</strong>
                                    <x-status-badge :status="$neg->status" />
                                </div>
                                @if($neg->message)<div style="color:var(--muted);margin-top:2px;">{{ $neg->message }}</div>@endif
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>
>>>>>>> 5b37df9 (Perbaikan)
        </div>
    </div>

<<<<<<< HEAD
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
=======
        <div>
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

            @if(in_array($order->status, ['pending_payment', 'payment_review'], true))
                <div class="card">
                    <div class="card-header"><h2 class="card-title">Pembatalan Order (Admin)</h2></div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('admin.orders.cancel', $order) }}" onsubmit="return confirm('Batalkan order ini? Pembayaran yang menunggu verifikasi akan otomatis ditolak.')">
                            @csrf
                            <div class="form-group">
                                <label class="form-label">Alasan Pembatalan *</label>
                                <input class="form-input" name="reason" required placeholder="Alasan pembatalan order...">
                            </div>
                            <button type="submit" class="btn btn-danger btn-sm">Batalkan Order</button>
                        </form>
                    </div>
                </div>
            @endif
>>>>>>> 5b37df9 (Perbaikan)
        </div>
    </div>
@endsection
