<<<<<<< HEAD
@extends('layouts.dashboard', ['title' => $order->order_number, 'breadcrumb' => 'Admin / Orders / ' . $order->order_number])
=======
@extends('layouts.dashboard', ['title' => $order->order_number, 'breadcrumb' => __('common.role_admin').' / '.__('nav.orders').' / '.$order->order_number])
>>>>>>> e97a005 (update penampilan)

@section('content')
    <div class="page-header">
        <div>
<<<<<<< HEAD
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
=======
            <h1 class="page-title">{{ __('order.number') }}: {{ $order->order_number }}</h1>
            <p class="page-subtitle">
                {{ __('order.invoice_number') }}: <span class="font-mono-num">{{ $order->invoice_number }}</span> ·
                <a href="{{ route('admin.orders.index', ['buyer_id' => $order->buyer_id]) }}" class="text-primary-700 font-semibold hover:underline">{{ $order->buyer->company_name ?? $order->buyer->name }}</a> ·
                <a href="{{ route('admin.exporters.show', $order->exporter) }}" class="text-primary-700 font-semibold hover:underline">{{ $order->exporter->business_name }}</a>
            </p>
        </div>
        <div class="flex gap-2 items-center">
            <x-status-badge :status="$order->status" />
            <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary btn-sm">{{ __('common.back') }}</a>
        </div>
    </div>

    <div class="grid-4 mb-6">
        <div class="stat-card"><div class="lbl">{{ __('rfq.product') }}</div><div class="font-bold mt-1.5"><a href="{{ route('admin.products.show', $order->product) }}" class="text-primary-700 hover:underline">{{ $order->product->name }}</a></div></div>
        <div class="stat-card"><div class="lbl">{{ __('rfq.quantity') }}</div><div class="font-mono-num font-bold mt-1.5">{{ pt_number($order->quantity) }} {{ $order->unit }}</div></div>
        <div class="stat-card"><div class="lbl">{{ __('order.agreed_price') }}</div><div class="font-mono-num font-bold mt-1.5">{{ pt_money($order->agreed_price, $order->currency) }}</div></div>
        <div class="stat-card"><div class="lbl">{{ __('order.total_price') }}</div><div class="font-mono-num font-bold text-primary-900 mt-1.5">{{ pt_money($order->total_price, $order->currency) }}</div></div>
>>>>>>> e97a005 (update penampilan)
    </div>

    <div class="grid-2">
        <div>
            <div class="card">
<<<<<<< HEAD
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
=======
                <div class="card-header"><h2 class="card-title">{{ __('buyer.payment_history') }}</h2></div>
                <div class="card-body space-y-3">
                    @forelse($order->payments as $pay)
                        <div class="border border-border p-3 rounded-[8px]">
                            <div class="flex justify-between items-center">
                                <strong class="font-mono-num">{{ $pay->payment_number }}</strong>
                                <x-status-badge :status="$pay->payment_status" />
                            </div>
                            <div class="text-[12px] text-muted mt-1"><span class="font-mono-num">{{ pt_money($pay->amount, $pay->currency) }}</span> · {{ $pay->bank_name }}</div>
                            @if($pay->rejection_reason)<div class="text-[12px] text-status-danger mt-1">{{ $pay->rejection_reason }}</div>@endif
                            <div class="mt-2.5"><a href="{{ route('admin.payments.show', $pay) }}" class="btn btn-primary btn-sm">{{ __('common.verify') }}</a></div>
                        </div>
                    @empty
                        <p class="text-[13px] text-muted">{{ __('buyer.no_payment_proofs') }}</p>
>>>>>>> e97a005 (update penampilan)
                    @endforelse
                </div>
            </div>

            <div class="card">
<<<<<<< HEAD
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
=======
                <div class="card-header"><h2 class="card-title">{{ __('rfq.negotiation_history') }} ({{ $order->inquiry?->inquiry_number }})</h2></div>
                <div class="card-body">
                    @if($order->inquiry)
                        @foreach($order->inquiry->negotiations as $neg)
                            <div class="border-b border-border py-2 text-[13px]">
                                <div class="flex justify-between items-center">
                                    <strong class="font-mono-num">v{{ $neg->version }} ({{ $neg->sender_role === 'exporter' ? __('common.role_exporter') : __('common.role_buyer') }}) — {{ pt_money($neg->proposed_price, $neg->currency) }} × {{ pt_number($neg->proposed_quantity) }}</strong>
                                    <x-status-badge :status="$neg->status" />
                                </div>
                                @if($neg->message)<div class="text-muted mt-1">{{ $neg->message }}</div>@endif
>>>>>>> e97a005 (update penampilan)
                            </div>
                        @endforeach
                    @endif
                </div>
<<<<<<< HEAD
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
=======
            </div>
        </div>

        <div>
            <div class="card">
                <div class="card-header"><h2 class="card-title">{{ __('order.export_docs') }} &amp; {{ __('tracking.title') }}</h2></div>
                <div class="card-body">
                    <h3 class="text-[13px] font-bold text-ink mb-2">{{ __('order.export_docs') }}</h3>
                    @forelse($order->documents as $doc)
                        <div class="flex justify-between items-center p-2.5 border border-border rounded-[8px] mb-2">
                            <span class="text-[13px]"><strong>{{ $doc->title }}</strong> ({{ $doc->document_type }})</span>
                            <a href="{{ route('admin.orders.documents.download', $doc) }}" class="btn btn-secondary btn-sm">{{ __('common.download') }}</a>
                        </div>
                    @empty
                        <p class="text-[13px] text-muted mb-4">{{ __('common.no_records') }}</p>
                    @endforelse

                    <h3 class="text-[13px] font-bold text-ink mt-4 mb-2">{{ __('tracking.title') }}</h3>
                    @forelse($order->trackings as $trk)
                        <div class="border-l-2 border-primary-700 pl-3 mb-3 text-[13px]">
                            <x-status-badge :status="$trk->status" /> · <strong>{{ $trk->location }}</strong> (<span class="font-mono-num">{{ pt_date($trk->tracking_date) }}</span>)
                            <div class="text-muted mt-1">{{ $trk->description }}</div>
                        </div>
                    @empty
                        <p class="text-[13px] text-muted">{{ __('buyer.no_tracking_updates') }}</p>
                    @endforelse
                </div>
            </div>

            @if(in_array($order->status, ['pending_payment', 'payment_review'], true))
                <div class="card">
                    <div class="card-header"><h2 class="card-title">{{ __('order.cancel_order') }}</h2></div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('admin.orders.cancel', $order) }}" onsubmit="return confirm('{{ __('order.cancel_order') }}?')">
                            @csrf
                            <div class="form-group">
                                <label class="form-label">{{ __('payment.rejection_reason') }} *</label>
                                <input class="form-input" name="reason" required>
                            </div>
                            <button type="submit" class="btn btn-danger btn-sm">{{ __('order.cancel_order') }}</button>
                        </form>
                    </div>
                </div>
            @endif
>>>>>>> e97a005 (update penampilan)
        </div>
    </div>
@endsection
