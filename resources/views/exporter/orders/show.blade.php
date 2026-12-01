@extends('layouts.dashboard', ['title' => $order->order_number, 'breadcrumb' => 'Exporter / Orders / ' . $order->order_number])

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Order {{ $order->order_number }}</h1>
            <p class="page-subtitle">Invoice: {{ $order->invoice_number }} · Buyer: {{ $order->buyer->company_name ?? $order->buyer->name }} ({{ $order->destination_country }})</p>
        </div>
        <div style="display:flex;gap:8px;align-items:center;">
            <x-status-badge :status="$order->status" />
            <a href="{{ route('exporter.orders.index') }}" class="btn btn-secondary btn-sm">← Kembali</a>
        </div>
    </div>

    <div class="grid-4" style="margin-bottom:22px;">
        <div class="stat-card"><div class="lbl">Produk</div><div style="font-weight:700;color:var(--forest);margin-top:6px;">{{ $order->product->name }}</div></div>
        <div class="stat-card"><div class="lbl">Volume</div><div style="font-weight:700;color:var(--forest);margin-top:6px;">{{ number_format((float)$order->quantity, 2) }} {{ $order->unit }}</div></div>
        <div class="stat-card"><div class="lbl">Harga Final Disepakati</div><div style="font-weight:700;color:var(--forest);margin-top:6px;">{{ $order->currency }} {{ number_format((float)$order->agreed_price, 2) }}/{{ $order->unit }}</div></div>
        <div class="stat-card"><div class="lbl">Total Kontrak</div><div style="font-weight:700;color:var(--forest);margin-top:6px;">{{ $order->currency }} {{ number_format((float)$order->total_price, 2) }}</div></div>
    </div>

    <div class="grid-2">
        <div>
            <div class="card">
                <div class="card-header"><h2 class="card-title">Status Pembayaran (Read-Only · Verifikasi oleh Admin)</h2></div>
                <div class="card-body">
                    @forelse($order->payments as $pay)
                        <div style="border:1px solid var(--line);border-radius:6px;padding:14px;margin-bottom:10px;">
                            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:6px;">
                                <strong>{{ $pay->payment_number }}</strong>
                                <x-status-badge :status="$pay->payment_status" />
                            </div>
                            <div style="font-size:12px;color:var(--muted);">
                                Nominal: <strong>{{ $pay->currency }} {{ number_format((float)$pay->amount, 2) }}</strong> · Bank: {{ $pay->bank_name }} · Tgl: {{ $pay->payment_date->format('d M Y') }}
                            </div>
                            @if($pay->rejection_reason)
                                <div style="font-size:12px;color:#c62828;margin-top:6px;">Alasan ditolak Admin: {{ $pay->rejection_reason }}</div>
                            @endif
                        </div>
                    @empty
                        <p style="font-size:13px;color:var(--muted);">Buyer belum mengunggah bukti transfer. Pemrosesan ekspor baru dapat dilakukan setelah pembayaran diverifikasi Admin.</p>
                    @endforelse
                </div>
            </div>

            <div class="card">
                <div class="card-header"><h2 class="card-title">Dokumen Ekspor (B/L, Packing List, COO, PEB)</h2></div>
                <div class="card-body">
                    @if($order->canBeProcessedByExporter() || $order->status === 'completed')
                        @if($order->status !== 'completed')
                            <form method="POST" action="{{ route('exporter.orders.documents.store', $order) }}" enctype="multipart/form-data" style="margin-bottom:18px;padding-bottom:16px;border-bottom:1px solid var(--line);">
                                @csrf
                                <div class="grid-2">
                                    <div class="form-group">
                                        <label class="form-label">Jenis Dokumen *</label>
                                        <select class="form-select" name="document_type" required>
                                            <option value="Bill of Lading">Bill of Lading (B/L)</option>
                                            <option value="Commercial Invoice">Commercial Invoice</option>
                                            <option value="Packing List">Packing List</option>
                                            <option value="Certificate of Origin">Certificate of Origin (COO)</option>
                                            <option value="Surveyor Report">Surveyor Report (SGS/Sucofindo)</option>
                                            <option value="PEB">PEB Bea Cukai</option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label">Judul Dokumen *</label>
                                        <input class="form-input" name="title" required placeholder="B/L Vessel No. 2026">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Unggah Berkas (PDF, JPG, PNG) *</label>
                                    <input class="form-input" type="file" name="document_file" accept=".pdf,.jpg,.jpeg,.png" required>
                                </div>
                                <button type="submit" class="btn btn-primary btn-sm">Unggah Dokumen Ekspor</button>
                            </form>
                        @endif
                    @else
                        <p style="font-size:12px;color:var(--muted);margin-bottom:12px;">Upload dokumen ekspor terkunci hingga pembayaran diverifikasi Admin.</p>
                    @endif

                    @forelse($order->documents as $doc)
                        <div style="display:flex;justify-content:space-between;align-items:center;padding:10px 12px;border:1px solid var(--line);border-radius:4px;margin-bottom:8px;">
                            <div>
                                <strong style="font-size:13px;">{{ $doc->title }}</strong>
                                <div style="font-size:11px;color:var(--muted);">{{ $doc->document_type }}</div>
                            </div>
                            <a href="{{ route('exporter.orders.documents.download', $doc) }}" class="btn btn-secondary btn-sm">Unduh</a>
                        </div>
                    @empty
                        <p style="font-size:12px;color:var(--muted);">Belum ada dokumen ekspor diunggah.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <div>
            <div class="card">
                <div class="card-header"><h2 class="card-title">Update Export Tracking &amp; Pengiriman</h2></div>
                <div class="card-body">
                    @if($order->canBeProcessedByExporter() && $order->status !== 'completed')
                        <form method="POST" action="{{ route('exporter.orders.trackings.store', $order) }}" style="margin-bottom:20px;padding-bottom:18px;border-bottom:1px solid var(--line);">
                            @csrf
                            <div class="grid-2">
                                <div class="form-group">
                                    <label class="form-label">Status Pengiriman *</label>
                                    <select class="form-select" name="status" required>
                                        <option value="processing">Processing / Stuffing</option>
                                        <option value="customs_clearance">Customs Clearance (PEB)</option>
                                        <option value="ready_to_ship">Ready to Ship at Port</option>
                                        <option value="shipped">Shipped (Vessel Departed)</option>
                                        <option value="in_transit">In Transit</option>
                                        <option value="arrived">Arrived at Destination Port</option>
                                        <option value="completed">Completed (Order Selesai)</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Lokasi Saat Ini *</label>
                                    <input class="form-input" name="location" required placeholder="Port of Belawan, Indonesia">
                                </div>
                            </div>
                            <div class="grid-2">
                                <div class="form-group">
                                    <label class="form-label">Nama Kapal / Carrier</label>
                                    <input class="form-input" name="carrier" placeholder="Maersk / Evergreen Marine">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">No. B/L / Tracking Ref</label>
                                    <input class="form-input" name="tracking_reference" placeholder="BL-2026-9901">
                                </div>
                            </div>
                            <div class="grid-2">
                                <div class="form-group">
                                    <label class="form-label">Estimasi Tiba (ETA)</label>
                                    <input class="form-input" type="date" name="estimated_arrival">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Tanggal Update</label>
                                    <input class="form-input" type="datetime-local" name="tracking_date" value="{{ now()->format('Y-m-d\TH:i') }}">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Deskripsi Progres *</label>
                                <textarea class="form-textarea" name="description" required placeholder="Kargo telah selesai inspeksi surveyor dan dimuat ke kapal..."></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary" style="width:100%;">Simpan Update Tracking</button>
                        </form>
                    @elseif($order->status !== 'completed')
                        <div class="alert alert-warning" style="margin-bottom:16px;">
                            <span>Tracking pengiriman baru aktif setelah pembayaran diverifikasi oleh Admin.</span>
                        </div>
                    @endif

                    <h3 style="font-size:13px;color:var(--forest);margin-bottom:12px;">Linimasa Pengiriman</h3>
                    @forelse($order->trackings as $trk)
                        <div style="border-left:2px solid var(--green);padding-left:14px;margin-bottom:14px;">
                            <div style="display:flex;justify-content:space-between;align-items:center;">
                                <x-status-badge :status="$trk->status" />
                                <small style="color:var(--muted);">{{ $trk->tracking_date->format('d M Y H:i') }}</small>
                            </div>
                            <strong style="display:block;margin-top:4px;font-size:13px;color:var(--forest);">{{ $trk->location }}</strong>
                            @if($trk->carrier || $trk->tracking_reference)
                                <div style="font-size:11px;color:var(--muted);">{{ $trk->carrier }} {{ $trk->tracking_reference ? '· Ref: '.$trk->tracking_reference : '' }}</div>
                            @endif
                            <p style="font-size:12px;color:var(--ink);margin-top:4px;">{{ $trk->description }}</p>
                        </div>
                    @empty
                        <p style="font-size:12px;color:var(--muted);">Belum ada catatan tracking pengiriman.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
