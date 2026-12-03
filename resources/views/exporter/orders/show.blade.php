<<<<<<< HEAD
@extends('layouts.dashboard', ['title' => $order->order_number, 'breadcrumb' => 'Exporter / Orders / ' . $order->order_number])
=======
@extends('layouts.dashboard', ['title' => $order->order_number, 'breadcrumb' => __('common.role_exporter').' / '.__('nav.orders').' / '.$order->order_number])
>>>>>>> e97a005 (update penampilan)

@section('content')
    <div class="page-header">
        <div>
<<<<<<< HEAD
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
=======
            <h1 class="page-title">{{ __('order.number') }}: {{ $order->order_number }}</h1>
            <p class="page-subtitle">{{ __('order.invoice_number') }}: <span class="font-mono-num">{{ $order->invoice_number }}</span> · {{ $order->buyer->company_name ?? $order->buyer->name }} ({{ $order->destination_country }})</p>
        </div>
        <div class="flex gap-2 items-center">
            <x-status-badge :status="$order->status" />
            <a href="{{ route('exporter.orders.index') }}" class="btn btn-secondary btn-sm">{{ __('common.back') }}</a>
        </div>
    </div>

    <div class="grid-4 mb-6">
        <div class="stat-card"><div class="lbl">{{ __('rfq.product') }}</div><div class="font-bold text-ink mt-1.5">{{ $order->product->name }}</div></div>
        <div class="stat-card"><div class="lbl">{{ __('rfq.quantity') }}</div><div class="font-mono-num font-bold text-ink mt-1.5">{{ pt_number($order->quantity) }} {{ $order->unit }}</div></div>
        <div class="stat-card"><div class="lbl">{{ __('order.agreed_price') }}</div><div class="font-mono-num font-bold text-ink mt-1.5">{{ pt_money($order->agreed_price, $order->currency, $order->unit) }}</div></div>
        <div class="stat-card"><div class="lbl">{{ __('order.total_price') }}</div><div class="font-mono-num font-bold text-primary-900 mt-1.5">{{ pt_money($order->total_price, $order->currency) }}</div></div>
>>>>>>> e97a005 (update penampilan)
    </div>

    <div class="grid-2">
        <div>
            <div class="card">
<<<<<<< HEAD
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
=======
                <div class="card-header"><h2 class="card-title">{{ __('payment.title') }}</h2></div>
                <div class="card-body space-y-3">
                    @forelse($order->payments as $pay)
                        <div class="border border-border rounded-[8px] p-3.5">
                            <div class="flex justify-between items-center mb-1.5">
                                <strong class="font-mono-num">{{ $pay->payment_number }}</strong>
                                <x-status-badge :status="$pay->payment_status" />
                            </div>
                            <div class="text-[13px] text-muted">
                                <span class="font-mono-num font-semibold text-ink">{{ pt_money($pay->amount, $pay->currency) }}</span> ·
                                {{ $pay->bank_name }} · <span class="font-mono-num">{{ pt_date($pay->payment_date) }}</span>
                            </div>
                            @if($pay->rejection_reason)
                                <div class="text-[12px] text-status-danger mt-1.5">{{ __('payment.rejection_reason') }}: {{ $pay->rejection_reason }}</div>
                            @endif
                        </div>
                    @empty
                        <p class="text-[13px] text-muted">{{ __('buyer.no_payment_proofs') }}</p>
>>>>>>> e97a005 (update penampilan)
                    @endforelse
                </div>
            </div>

            <div class="card">
<<<<<<< HEAD
                <div class="card-header"><h2 class="card-title">Dokumen Ekspor (B/L, Packing List, COO, PEB)</h2></div>
                <div class="card-body">
                    @if($order->canBeProcessedByExporter() || $order->status === 'completed')
                        @if($order->status !== 'completed')
                            <form method="POST" action="{{ route('exporter.orders.documents.store', $order) }}" enctype="multipart/form-data" style="margin-bottom:18px;padding-bottom:16px;border-bottom:1px solid var(--line);">
                                @csrf
                                <div class="grid-2">
                                    <div class="form-group">
                                        <label class="form-label">Jenis Dokumen *</label>
=======
                <div class="card-header"><h2 class="card-title">{{ __('order.export_docs') }}</h2></div>
                <div class="card-body">
                    @if($order->canBeProcessedByExporter() || $order->status === 'completed')
                        @if($order->status !== 'completed')
                            <form method="POST" action="{{ route('exporter.orders.documents.store', $order) }}" enctype="multipart/form-data" class="mb-5 pb-4 border-b border-border">
                                @csrf
                                <div class="grid-2">
                                    <div class="form-group">
                                        <label class="form-label">{{ __('order.doc_type') }} *</label>
>>>>>>> e97a005 (update penampilan)
                                        <select class="form-select" name="document_type" required>
                                            <option value="Bill of Lading">Bill of Lading (B/L)</option>
                                            <option value="Commercial Invoice">Commercial Invoice</option>
                                            <option value="Packing List">Packing List</option>
                                            <option value="Certificate of Origin">Certificate of Origin (COO)</option>
                                            <option value="Surveyor Report">Surveyor Report (SGS/Sucofindo)</option>
<<<<<<< HEAD
                                            <option value="PEB">PEB Bea Cukai</option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label">Judul Dokumen *</label>
=======
                                            <option value="PEB">PEB</option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label">{{ __('order.doc_title') }} *</label>
>>>>>>> e97a005 (update penampilan)
                                        <input class="form-input" name="title" required placeholder="B/L Vessel No. 2026">
                                    </div>
                                </div>
                                <div class="form-group">
<<<<<<< HEAD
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
=======
                                    <label class="form-label">{{ __('order.doc_file') }} (PDF, JPG, PNG) *</label>
                                    <input class="form-input py-2" type="file" name="document_file" accept=".pdf,.jpg,.jpeg,.png" required>
                                </div>
                                <button type="submit" class="btn btn-primary btn-sm">{{ __('order.upload_doc') }}</button>
                            </form>
                        @endif
                    @else
                        <p class="text-[13px] text-muted mb-3">{{ __('exporter.docs_locked_until_paid') }}</p>
                    @endif

                    <div class="space-y-2.5">
                        @forelse($order->documents as $doc)
                            <div class="flex justify-between items-center p-3 border border-border rounded-[8px]">
                                <div>
                                    <strong class="text-[14px]">{{ $doc->title }}</strong>
                                    <div class="text-[12px] text-muted">{{ $doc->document_type }}</div>
                                </div>
                                <a href="{{ route('exporter.orders.documents.download', $doc) }}" class="btn btn-secondary btn-sm">{{ __('common.download') }}</a>
                            </div>
                        @empty
                            <p class="text-[13px] text-muted">{{ __('common.no_records') }}</p>
                        @endforelse
                    </div>
>>>>>>> e97a005 (update penampilan)
                </div>
            </div>
        </div>

        <div>
            <div class="card">
<<<<<<< HEAD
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
=======
                <div class="card-header"><h2 class="card-title">{{ __('tracking.title') }}</h2></div>
                <div class="card-body">
                    @if($order->canBeProcessedByExporter() && $order->status !== 'completed')
                        <form method="POST" action="{{ route('exporter.orders.trackings.store', $order) }}" class="mb-5 pb-4 border-b border-border">
                            @csrf
                            <div class="grid-2">
                                <div class="form-group">
                                    <label class="form-label">{{ __('common.status') }} *</label>
                                    <select class="form-select" name="status" required>
                                        <option value="processing">{{ pt_status('processing') }}</option>
                                        <option value="customs_clearance">{{ pt_status('customs_clearance') }}</option>
                                        <option value="ready_to_ship">{{ pt_status('ready_to_ship') }}</option>
                                        <option value="shipped">{{ pt_status('shipped') }}</option>
                                        <option value="in_transit">{{ pt_status('in_transit') }}</option>
                                        <option value="arrived">{{ pt_status('arrived') }}</option>
                                        <option value="completed">{{ pt_status('completed') }}</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">{{ __('tracking.location') }} *</label>
>>>>>>> e97a005 (update penampilan)
                                    <input class="form-input" name="location" required placeholder="Port of Belawan, Indonesia">
                                </div>
                            </div>
                            <div class="grid-2">
                                <div class="form-group">
<<<<<<< HEAD
                                    <label class="form-label">Nama Kapal / Carrier</label>
                                    <input class="form-input" name="carrier" placeholder="Maersk / Evergreen Marine">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">No. B/L / Tracking Ref</label>
                                    <input class="form-input" name="tracking_reference" placeholder="BL-2026-9901">
=======
                                    <label class="form-label">{{ __('tracking.carrier') }}</label>
                                    <input class="form-input" name="carrier" placeholder="Maersk / Evergreen Marine">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">{{ __('tracking.reference') }}</label>
                                    <input class="form-input font-mono-num" name="tracking_reference" placeholder="BL-2026-9901">
>>>>>>> e97a005 (update penampilan)
                                </div>
                            </div>
                            <div class="grid-2">
                                <div class="form-group">
<<<<<<< HEAD
                                    <label class="form-label">Estimasi Tiba (ETA)</label>
                                    <input class="form-input" type="date" name="estimated_arrival">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Tanggal Update</label>
=======
                                    <label class="form-label">ETA</label>
                                    <input class="form-input" type="date" name="estimated_arrival">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">{{ __('common.date') }}</label>
>>>>>>> e97a005 (update penampilan)
                                    <input class="form-input" type="datetime-local" name="tracking_date" value="{{ now()->format('Y-m-d\TH:i') }}">
                                </div>
                            </div>
                            <div class="form-group">
<<<<<<< HEAD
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
=======
                                <label class="form-label">{{ __('tracking.notes') }} *</label>
                                <textarea class="form-textarea" name="description" required></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary w-full">{{ __('tracking.add_update') }}</button>
                        </form>
                    @elseif($order->status !== 'completed')
                        <div class="alert alert-warning mb-4">
                            <span>{{ __('exporter.tracking_locked_until_paid') }}</span>
                        </div>
                    @endif

                    <div class="space-y-4">
                        @forelse($order->trackings as $trk)
                            <div class="border-l-2 border-primary-700 pl-3.5">
                                <div class="flex justify-between items-center gap-2">
                                    <x-status-badge :status="$trk->status" />
                                    <small class="font-mono-num text-muted">{{ pt_datetime($trk->tracking_date) }}</small>
                                </div>
                                <strong class="block mt-1 text-[14px] text-ink">{{ $trk->location }}</strong>
                                @if($trk->carrier || $trk->tracking_reference)
                                    <div class="font-mono-num text-[12px] text-muted">{{ $trk->carrier }} {{ $trk->tracking_reference ? '· '.$trk->tracking_reference : '' }}</div>
                                @endif
                                <p class="text-[13px] text-ink mt-1">{{ $trk->description }}</p>
                            </div>
                        @empty
                            <p class="text-[13px] text-muted">{{ __('buyer.no_tracking_updates') }}</p>
                        @endforelse
                    </div>
>>>>>>> e97a005 (update penampilan)
                </div>
            </div>
        </div>
    </div>
@endsection
