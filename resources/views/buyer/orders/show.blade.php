<<<<<<< HEAD
@extends('layouts.dashboard', ['title' => $order->order_number, 'breadcrumb' => 'Buyer / Orders / ' . $order->order_number])
=======
@extends('layouts.dashboard', ['title' => $order->order_number, 'breadcrumb' => __('common.role_buyer').' / '.__('nav.my_orders').' / '.$order->order_number])
>>>>>>> e97a005 (update penampilan)

@section('content')
    <div class="page-header">
        <div>
<<<<<<< HEAD
            <h1 class="page-title">Order {{ $order->order_number }}</h1>
            <p class="page-subtitle">Invoice: {{ $order->invoice_number }} · Eksportir: {{ $order->exporter->business_name }}</p>
        </div>
        <div style="display:flex;gap:8px;align-items:center;">
            <x-status-badge :status="$order->status" />
            <a href="{{ route('buyer.orders.invoice', $order) }}" class="btn btn-secondary btn-sm">Lihat Invoice ↗</a>
            <a href="{{ route('buyer.orders.index') }}" class="btn btn-secondary btn-sm">← Kembali</a>
        </div>
    </div>

    <div class="grid-4" style="margin-bottom:22px;">
        <div class="stat-card"><div class="lbl">Produk</div><div style="font-weight:700;color:var(--forest);margin-top:6px;">{{ $order->product->name }}</div></div>
        <div class="stat-card"><div class="lbl">Kuantitas</div><div style="font-weight:700;color:var(--forest);margin-top:6px;">{{ number_format((float)$order->quantity, 2) }} {{ $order->unit }}</div></div>
        <div class="stat-card"><div class="lbl">Harga Final Disepakati</div><div style="font-weight:700;color:var(--forest);margin-top:6px;">{{ $order->currency }} {{ number_format((float)$order->agreed_price, 2) }}/{{ $order->unit }}</div></div>
        <div class="stat-card"><div class="lbl">Total Tagihan</div><div style="font-weight:700;color:var(--forest);margin-top:6px;">{{ $order->currency }} {{ number_format((float)$order->total_price, 2) }}</div></div>
=======
            <h1 class="page-title">{{ __('order.number') }}: {{ $order->order_number }}</h1>
            <p class="page-subtitle">{{ __('order.invoice_number') }}: <span class="font-mono-num">{{ $order->invoice_number }}</span> · {{ __('nav.exporters') }}: {{ $order->exporter->business_name }}</p>
        </div>
        <div class="flex gap-2 items-center">
            <x-status-badge :status="$order->status" />
            <a href="{{ route('buyer.orders.invoice', $order) }}" class="btn btn-secondary btn-sm">{{ __('order.view_invoice') }}</a>
            <a href="{{ route('buyer.orders.index') }}" class="btn btn-secondary btn-sm">{{ __('common.back') }}</a>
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
                <div class="card-header"><h2 class="card-title">Rekening Tujuan Pembayaran Resmi (Transfer Bank Manual)</h2></div>
                <div class="card-body">
                    @forelse($bankAccounts as $bank)
                        <div style="border:1px solid var(--line);border-radius:6px;padding:14px;margin-bottom:10px;background:#fafaf7;">
                            <div style="display:flex;justify-content:space-between;">
                                <strong style="color:var(--forest);">{{ $bank->bank_name }} ({{ $bank->currency }})</strong>
                                @if($bank->swift_code)<span style="font-size:11px;color:var(--muted);">SWIFT: {{ $bank->swift_code }}</span>@endif
                            </div>
                            <div style="font-size:14px;font-weight:800;margin:4px 0;">No. Rek: {{ $bank->account_number }}</div>
                            <div style="font-size:12px;color:var(--muted);">a.n. {{ $bank->account_holder }} {{ $bank->branch ? '· '.$bank->branch : '' }}</div>
                            @if($bank->instructions)<div style="font-size:11px;color:var(--muted);margin-top:4px;">{{ $bank->instructions }}</div>@endif
                        </div>
                    @empty
                        <p style="font-size:13px;color:var(--muted);">Belum ada rekening tujuan pembayaran aktif yang diatur Admin.</p>
=======
                <div class="card-header"><h2 class="card-title">{{ __('buyer.official_banks') }}</h2></div>
                <div class="card-body space-y-3">
                    @forelse($bankAccounts as $bank)
                        <div class="border border-border rounded-[8px] p-3.5 bg-surface-subtle">
                            <div class="flex justify-between">
                                <strong class="text-ink">{{ $bank->bank_name }} ({{ $bank->currency }})</strong>
                                @if($bank->swift_code)<span class="font-mono-num text-[11px] text-muted">SWIFT: {{ $bank->swift_code }}</span>@endif
                            </div>
                            <div class="font-mono-num text-[14px] font-bold my-1">{{ $bank->account_number }}</div>
                            <div class="text-[12px] text-muted">{{ $bank->account_holder }} {{ $bank->branch ? '· '.$bank->branch : '' }}</div>
                            @if($bank->instructions)<div class="text-[11px] text-muted mt-1">{{ $bank->instructions }}</div>@endif
                        </div>
                    @empty
                        <p class="text-[13px] text-muted">{{ __('buyer.no_active_banks') }}</p>
>>>>>>> e97a005 (update penampilan)
                    @endforelse
                </div>
            </div>

            @if($order->canUploadPayment())
                <div class="card">
<<<<<<< HEAD
                    <div class="card-header"><h2 class="card-title">Unggah Bukti Transfer Manual</h2></div>
=======
                    <div class="card-header"><h2 class="card-title">{{ __('buyer.upload_payment_card') }}</h2></div>
>>>>>>> e97a005 (update penampilan)
                    <div class="card-body">
                        <form method="POST" action="{{ route('buyer.orders.payment', $order) }}" enctype="multipart/form-data">
                            @csrf
                            <div class="form-group">
<<<<<<< HEAD
                                <label class="form-label">Pilih Rekening Tujuan *</label>
=======
                                <label class="form-label">{{ __('buyer.select_bank') }} *</label>
>>>>>>> e97a005 (update penampilan)
                                <select class="form-select" name="bank_account_id" required>
                                    @foreach($bankAccounts as $bank)
                                        <option value="{{ $bank->id }}">{{ $bank->bank_name }} — {{ $bank->account_number }} ({{ $bank->currency }})</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="grid-2">
                                <div class="form-group">
<<<<<<< HEAD
                                    <label class="form-label">Bank Pengirim *</label>
                                    <input class="form-input" name="bank_name" required placeholder="DBS Bank / Mandiri / HSBC">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Nama Pemilik Rekening Pengirim *</label>
=======
                                    <label class="form-label">{{ __('payment.sender_bank') }} *</label>
                                    <input class="form-input" name="bank_name" required placeholder="DBS Bank / Mandiri / HSBC">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">{{ __('payment.sender_name') }} *</label>
>>>>>>> e97a005 (update penampilan)
                                    <input class="form-input" name="account_name" required placeholder="Global Oils Pte Ltd">
                                </div>
                            </div>
                            <div class="grid-3">
                                <div class="form-group">
<<<<<<< HEAD
                                    <label class="form-label">Jumlah Transfer ({{ $order->currency }}) *</label>
                                    <input class="form-input" type="number" step="0.01" name="amount" value="{{ old('amount', $order->total_price) }}" required>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Tanggal Transfer *</label>
                                    <input class="form-input" type="date" name="payment_date" value="{{ old('payment_date', now()->format('Y-m-d')) }}" required>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">No. Referensi / SWIFT</label>
=======
                                    <label class="form-label">{{ __('payment.amount') }} ({{ $order->currency }}) *</label>
                                    <input class="form-input" type="number" step="0.01" name="amount" value="{{ old('amount', $order->total_price) }}" required>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">{{ __('payment.payment_date') }} *</label>
                                    <input class="form-input" type="date" name="payment_date" value="{{ old('payment_date', now()->format('Y-m-d')) }}" required>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">{{ __('payment.reference_no') }}</label>
>>>>>>> e97a005 (update penampilan)
                                    <input class="form-input" name="reference_number" placeholder="SWIFT-MT103-...">
                                </div>
                            </div>
                            <div class="form-group">
<<<<<<< HEAD
                                <label class="form-label">Bukti Transfer (JPG, PNG, PDF · Maks 5MB) *</label>
                                <input class="form-input" type="file" name="payment_proof" accept=".jpg,.jpeg,.png,.pdf" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Catatan (Opsional)</label>
                                <textarea class="form-textarea" name="notes" style="min-height:66px;"></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary" style="width:100%;">Kirim Bukti Pembayaran</button>
=======
                                <label class="form-label">{{ __('payment.proof') }} (JPG, PNG, PDF) *</label>
                                <input class="form-input py-2" type="file" name="payment_proof" accept=".jpg,.jpeg,.png,.pdf" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">{{ __('common.notes') }} ({{ __('common.optional') }})</label>
                                <textarea class="form-textarea" name="notes"></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary w-full">{{ __('payment.submit_proof') }}</button>
>>>>>>> e97a005 (update penampilan)
                        </form>
                    </div>
                </div>
            @endif

            <div class="card">
<<<<<<< HEAD
                <div class="card-header"><h2 class="card-title">Riwayat Pembayaran Order</h2></div>
                <div class="card-body">
                    @forelse($order->payments as $pay)
                        <div style="border:1px solid var(--line);border-radius:6px;padding:14px;margin-bottom:10px;">
                            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:6px;">
                                <strong>{{ $pay->payment_number }}</strong>
                                <x-status-badge :status="$pay->payment_status" />
                            </div>
                            <div style="font-size:12px;color:var(--muted);">
                                {{ $pay->currency }} {{ number_format((float)$pay->amount, 2) }} · {{ $pay->bank_name }} ({{ $pay->account_name }}) · {{ $pay->payment_date->format('d M Y') }}
                            </div>
                            @if($pay->rejection_reason)
                                <div style="font-size:12px;color:#c62828;margin-top:6px;"><strong>Ditolak Admin:</strong> {{ $pay->rejection_reason }}. Silakan unggah ulang bukti pembayaran yang benar.</div>
                            @endif
                            <div style="margin-top:8px;">
                                <a href="{{ route('buyer.payments.proof', $pay) }}" class="btn btn-secondary btn-sm">Unduh Bukti Transfer</a>
                            </div>
                        </div>
                    @empty
                        <p style="font-size:13px;color:var(--muted);">Belum ada bukti transfer yang diunggah.</p>
=======
                <div class="card-header"><h2 class="card-title">{{ __('buyer.payment_history') }}</h2></div>
                <div class="card-body space-y-3">
                    @forelse($order->payments as $pay)
                        <div class="border border-border rounded-[8px] p-3.5">
                            <div class="flex justify-between items-center mb-1.5">
                                <strong class="font-mono-num">{{ $pay->payment_number }}</strong>
                                <x-status-badge :status="$pay->payment_status" />
                            </div>
                            <div class="text-[13px] text-muted">
                                <span class="font-mono-num font-semibold text-ink">{{ pt_money($pay->amount, $pay->currency) }}</span> ·
                                {{ $pay->bank_name }} ({{ $pay->account_name }}) ·
                                <span class="font-mono-num">{{ pt_date($pay->payment_date) }}</span>
                            </div>
                            @if($pay->rejection_reason)
                                <div class="text-[12px] text-status-danger mt-2">
                                    <strong>{{ __('buyer.rejected_by_admin') }}:</strong> {{ $pay->rejection_reason }}. {{ __('buyer.reupload_note') }}
                                </div>
                            @endif
                            <div class="mt-2.5">
                                <a href="{{ route('buyer.payments.proof', $pay) }}" class="btn btn-secondary btn-sm">{{ __('buyer.download_proof') }}</a>
                            </div>
                        </div>
                    @empty
                        <p class="text-[13px] text-muted">{{ __('buyer.no_payment_proofs') }}</p>
>>>>>>> e97a005 (update penampilan)
                    @endforelse
                </div>
            </div>
        </div>

        <div>
            <div class="card">
<<<<<<< HEAD
                <div class="card-header"><h2 class="card-title">Dokumen Ekspor</h2></div>
                <div class="card-body">
                    @forelse($order->documents as $doc)
                        <div style="display:flex;justify-content:space-between;align-items:center;padding:10px 12px;border:1px solid var(--line);border-radius:4px;margin-bottom:8px;">
                            <div>
                                <strong>{{ $doc->title }}</strong>
                                <div style="font-size:11px;color:var(--muted);">{{ $doc->document_type }}</div>
                            </div>
                            <a href="{{ route('buyer.orders.documents.download', $doc) }}" class="btn btn-secondary btn-sm">Unduh</a>
                        </div>
                    @empty
                        <p style="font-size:12px;color:var(--muted);">Dokumen ekspor (B/L, Packing List, COO) akan diunggah oleh Eksportir setelah pembayaran diverifikasi.</p>
=======
                <div class="card-header"><h2 class="card-title">{{ __('order.export_docs') }}</h2></div>
                <div class="card-body space-y-2.5">
                    @forelse($order->documents as $doc)
                        <div class="flex justify-between items-center p-3 border border-border rounded-[8px]">
                            <div>
                                <strong class="text-[14px]">{{ $doc->title }}</strong>
                                <div class="text-[12px] text-muted">{{ $doc->document_type }}</div>
                            </div>
                            <a href="{{ route('buyer.orders.documents.download', $doc) }}" class="btn btn-secondary btn-sm">{{ __('common.download') }}</a>
                        </div>
                    @empty
                        <p class="text-[13px] text-muted">{{ __('buyer.docs_after_verify') }}</p>
>>>>>>> e97a005 (update penampilan)
                    @endforelse
                </div>
            </div>

            <div class="card">
<<<<<<< HEAD
                <div class="card-header"><h2 class="card-title">Pelacakan Pengiriman Ekspor</h2></div>
                <div class="card-body">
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
                            <p style="font-size:12px;margin-top:4px;">{{ $trk->description }}</p>
                        </div>
                    @empty
                        <p style="font-size:12px;color:var(--muted);">Belum ada update pengiriman.</p>
=======
                <div class="card-header"><h2 class="card-title">{{ __('tracking.title') }}</h2></div>
                <div class="card-body space-y-4">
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
                            <p class="text-[13px] text-muted mt-1">{{ $trk->description }}</p>
                        </div>
                    @empty
                        <p class="text-[13px] text-muted">{{ __('buyer.no_tracking_updates') }}</p>
>>>>>>> e97a005 (update penampilan)
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
