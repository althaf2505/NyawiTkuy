<<<<<<< HEAD
@extends('layouts.dashboard', ['title' => $inquiry->inquiry_number, 'breadcrumb' => 'Buyer / Inquiries / ' . $inquiry->inquiry_number])
=======
@extends('layouts.dashboard', ['title' => $inquiry->inquiry_number, 'breadcrumb' => __('common.role_buyer').' / '.__('nav.my_inquiries').' / '.$inquiry->inquiry_number])
>>>>>>> e97a005 (update penampilan)

@section('content')
    <div class="page-header">
        <div>
<<<<<<< HEAD
            <h1 class="page-title">Inquiry {{ $inquiry->inquiry_number }}</h1>
            <p class="page-subtitle">Eksportir: <strong>{{ $inquiry->exporter->business_name }}</strong> · Produk: {{ $inquiry->product->name }}</p>
        </div>
        <div style="display:flex;gap:8px;align-items:center;">
            <x-status-badge :status="$inquiry->status" />
            <a href="{{ route('buyer.inquiries.index') }}" class="btn btn-secondary btn-sm">← Kembali</a>
=======
            <h1 class="page-title">{{ __('rfq.number') }}: {{ $inquiry->inquiry_number }}</h1>
            <p class="page-subtitle">{{ __('nav.exporters') }}: <strong>{{ $inquiry->exporter->business_name }}</strong> · {{ __('rfq.product') }}: {{ $inquiry->product->name }}</p>
        </div>
        <div class="flex gap-2 items-center">
            <x-status-badge :status="$inquiry->status" />
            <a href="{{ route('buyer.inquiries.index') }}" class="btn btn-secondary btn-sm">{{ __('common.back') }}</a>
>>>>>>> e97a005 (update penampilan)
        </div>
    </div>

    <div class="card">
<<<<<<< HEAD
        <div class="card-header"><h2 class="card-title">Ringkasan Permintaan</h2></div>
        <div class="card-body">
            <div class="grid-4">
                <div><small style="color:var(--muted);display:block;">Eksportir</small><strong>{{ $inquiry->exporter->business_name }}</strong></div>
                <div><small style="color:var(--muted);display:block;">Kuantitas Awal</small><strong>{{ number_format((float)$inquiry->quantity, 2) }} {{ $inquiry->unit }}</strong></div>
                <div><small style="color:var(--muted);display:block;">Harga Indikatif Katalog</small><strong>{{ $inquiry->product->formatted_price }}/{{ $inquiry->unit }}</strong></div>
                <div><small style="color:var(--muted);display:block;">Tujuan Pengiriman</small><strong>{{ $inquiry->destination_country }} {{ $inquiry->destination_port ? '('.$inquiry->destination_port.')' : '' }}</strong></div>
=======
        <div class="card-header"><h2 class="card-title">{{ __('buyer.rfq_summary') }}</h2></div>
        <div class="card-body">
            <div class="grid-4">
                <div><small class="text-muted block">{{ __('nav.exporters') }}</small><strong>{{ $inquiry->exporter->business_name }}</strong></div>
                <div><small class="text-muted block">{{ __('buyer.initial_qty') }}</small><strong class="font-mono-num">{{ pt_number($inquiry->quantity) }} {{ $inquiry->unit }}</strong></div>
                <div><small class="text-muted block">{{ __('buyer.catalog_indicative') }}</small><strong class="font-mono-num">{{ pt_money($inquiry->product->price, $inquiry->product->currency, $inquiry->unit) }}</strong></div>
                <div><small class="text-muted block">{{ __('buyer.destination') }}</small><strong>{{ $inquiry->destination_country }} {{ $inquiry->destination_port ? '('.$inquiry->destination_port.')' : '' }}</strong></div>
>>>>>>> e97a005 (update penampilan)
            </div>
        </div>
    </div>

    @if($inquiry->order)
        <div class="alert alert-success">
<<<<<<< HEAD
            <span>Penawaran telah disepakati! Order <strong>{{ $inquiry->order->order_number }}</strong> (Invoice {{ $inquiry->order->invoice_number }}) telah diterbitkan.</span>
            <a href="{{ route('buyer.orders.show', $inquiry->order) }}" class="btn btn-primary btn-sm">Lihat Order &amp; Bayar →</a>
=======
            <span>{{ __('rfq.order_created_flash', ['order' => $inquiry->order->order_number, 'invoice' => $inquiry->order->invoice_number]) }}</span>
            <a href="{{ route('buyer.orders.show', $inquiry->order) }}" class="btn btn-primary btn-sm">{{ __('buyer.view_and_pay') }}</a>
>>>>>>> e97a005 (update penampilan)
        </div>
    @endif

    <div class="card">
<<<<<<< HEAD
        <div class="card-header"><h2 class="card-title">Quotation &amp; Riwayat Negosiasi Harga</h2></div>
        <div class="card-body">
            @forelse($inquiry->negotiations as $neg)
                <div style="border:1px solid var(--line);border-radius:6px;padding:18px;margin-bottom:16px;background:{{ $neg->sender_role === 'exporter' ? '#f8fbf8' : '#fffdf7' }};">
                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;">
                        <strong>Versi #{{ $neg->version }} — {{ $neg->sender_role === 'exporter' ? 'Quotation dari Eksportir' : 'Counter-Offer Anda' }}</strong>
                        <x-status-badge :status="$neg->status" />
                    </div>
                    <div class="grid-4" style="gap:10px;font-size:13px;margin-bottom:10px;">
                        <div>Harga/Unit: <strong>{{ $neg->currency }} {{ number_format((float)$neg->proposed_price, 2) }}</strong></div>
                        <div>Kuantitas: <strong>{{ number_format((float)$neg->proposed_quantity, 2) }} {{ $inquiry->unit }}</strong></div>
                        <div>Total Nilai: <strong>{{ $neg->currency }} {{ number_format((float)$neg->total_amount, 2) }}</strong></div>
                        <div>Berlaku s/d: <strong>{{ $neg->valid_until?->format('d M Y') ?? '-' }}</strong></div>
                    </div>
                    <div style="font-size:12px;color:var(--muted);margin-bottom:8px;">
                        Trade Terms: <strong>{{ $neg->trade_terms ?? '-' }}</strong> · Payment Terms: <strong>{{ $neg->payment_terms ?? '-' }}</strong>
                    </div>
                    @if($neg->message)
                        <p style="font-size:13px;margin:0 0 12px;">{{ $neg->message }}</p>
                    @endif

                    @if($neg->sender_role === 'exporter' && $neg->status === 'sent' && ! $inquiry->order)
                        <div style="border-top:1px solid var(--line);padding-top:14px;display:grid;gap:14px;">
                            <div style="display:flex;gap:10px;flex-wrap:wrap;">
=======
        <div class="card-header"><h2 class="card-title">{{ __('rfq.negotiation_history') }}</h2></div>
        <div class="card-body space-y-4">
            @forelse($inquiry->negotiations as $neg)
                <div class="border border-border rounded-[8px] p-4 {{ $neg->sender_role === 'exporter' ? 'bg-primary-100/40' : 'bg-surface-subtle' }}">
                    <div class="flex justify-between items-center mb-3">
                        <strong>
                            v{{ $neg->version }} — {{ $neg->sender_role === 'exporter' ? __('buyer.version_from_exporter') : __('buyer.version_from_buyer') }}
                        </strong>
                        <x-status-badge :status="$neg->status" />
                    </div>
                    <div class="grid-4 text-[13px] mb-3">
                        <div>{{ __('buyer.unit_price') }}: <strong class="font-mono-num">{{ pt_money($neg->proposed_price, $neg->currency) }}</strong></div>
                        <div>{{ __('rfq.quantity') }}: <strong class="font-mono-num">{{ pt_number($neg->proposed_quantity) }} {{ $inquiry->unit }}</strong></div>
                        <div>{{ __('buyer.total_value') }}: <strong class="font-mono-num">{{ pt_money($neg->total_amount, $neg->currency) }}</strong></div>
                        <div>{{ __('rfq.valid_until') }}: <strong class="font-mono-num">{{ $neg->valid_until ? pt_date($neg->valid_until) : '-' }}</strong></div>
                    </div>
                    <div class="text-[12px] text-muted mb-2">
                        {{ __('rfq.trade_terms') }}: <strong class="text-ink">{{ $neg->trade_terms ?? '-' }}</strong> ·
                        {{ __('rfq.payment_terms') }}: <strong class="text-ink">{{ $neg->payment_terms ?? '-' }}</strong>
                    </div>
                    @if($neg->message)
                        <p class="text-[14px] text-ink mb-3">{{ $neg->message }}</p>
                    @endif

                    @if($neg->sender_role === 'exporter' && $neg->status === 'sent' && ! $inquiry->order)
                        <div class="border-t border-border pt-4 space-y-4">
                            <div class="flex flex-wrap gap-2.5">
>>>>>>> e97a005 (update penampilan)
                                <form method="POST" action="{{ route('buyer.inquiries.respond', $inquiry) }}">
                                    @csrf
                                    <input type="hidden" name="negotiation_id" value="{{ $neg->id }}">
                                    <input type="hidden" name="action" value="accept">
<<<<<<< HEAD
                                    <button type="submit" class="btn btn-primary">Setujui Quotation &amp; Buat Order</button>
                                </form>
                                <form method="POST" action="{{ route('buyer.inquiries.respond', $inquiry) }}" onsubmit="return confirm('Tolak quotation ini?')">
                                    @csrf
                                    <input type="hidden" name="negotiation_id" value="{{ $neg->id }}">
                                    <input type="hidden" name="action" value="reject">
                                    <button type="submit" class="btn btn-danger">Tolak Quotation</button>
                                </form>
                            </div>

                            <form method="POST" action="{{ route('buyer.inquiries.respond', $inquiry) }}" style="background:white;border:1px solid var(--line);padding:16px;border-radius:6px;">
                                @csrf
                                <input type="hidden" name="negotiation_id" value="{{ $neg->id }}">
                                <input type="hidden" name="action" value="counter">
                                <strong style="display:block;font-size:13px;color:var(--forest);margin-bottom:10px;">Atau Ajukan Negosiasi Harga (Counter-Offer)</strong>
                                <div class="grid-3">
                                    <div class="form-group">
                                        <label class="form-label">Harga Usulan ({{ $neg->currency }}/{{ $inquiry->unit }}) *</label>
                                        <input class="form-input" type="number" step="0.01" name="proposed_price" value="{{ $neg->proposed_price }}" required>
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label">Kuantitas Usulan ({{ $inquiry->unit }}) *</label>
                                        <input class="form-input" type="number" step="0.01" name="proposed_quantity" value="{{ $neg->proposed_quantity }}" required>
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label">Catatan Negosiasi</label>
                                        <input class="form-input" name="message" placeholder="Alasan penyesuaian harga/volume...">
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-brass btn-sm">Kirim Counter-Offer</button>
=======
                                    <button type="submit" class="btn btn-primary">{{ __('rfq.accept_offer') }}</button>
                                </form>
                                <form method="POST" action="{{ route('buyer.inquiries.respond', $inquiry) }}" onsubmit="return confirm('{{ __('rfq.reject_offer') }}?')">
                                    @csrf
                                    <input type="hidden" name="negotiation_id" value="{{ $neg->id }}">
                                    <input type="hidden" name="action" value="reject">
                                    <button type="submit" class="btn btn-danger">{{ __('rfq.reject_offer') }}</button>
                                </form>
                            </div>

                            <form method="POST" action="{{ route('buyer.inquiries.respond', $inquiry) }}" class="bg-surface border border-border p-4 rounded-[8px]">
                                @csrf
                                <input type="hidden" name="negotiation_id" value="{{ $neg->id }}">
                                <input type="hidden" name="action" value="counter">
                                <strong class="block text-[14px] text-ink mb-3">{{ __('rfq.counter_offer') }}</strong>
                                <div class="grid-3">
                                    <div class="form-group">
                                        <label class="form-label">{{ __('rfq.proposed_price') }} *</label>
                                        <input class="form-input" type="number" step="0.01" name="proposed_price" value="{{ $neg->proposed_price }}" required>
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label">{{ __('rfq.proposed_qty') }} *</label>
                                        <input class="form-input" type="number" step="0.01" name="proposed_quantity" value="{{ $neg->proposed_quantity }}" required>
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label">{{ __('common.notes') }}</label>
                                        <input class="form-input" name="message" placeholder="{{ __('rfq.message') }}">
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-secondary btn-sm">{{ __('rfq.counter_offer') }}</button>
>>>>>>> e97a005 (update penampilan)
                            </form>
                        </div>
                    @endif
                </div>
            @empty
<<<<<<< HEAD
                <p style="color:var(--muted);">Menunggu eksportir ({{ $inquiry->exporter->business_name }}) mengirimkan quotation resmi pertama.</p>
=======
                <p class="text-muted">{{ __('buyer.waiting_first_quote', ['exporter' => $inquiry->exporter->business_name]) }}</p>
>>>>>>> e97a005 (update penampilan)
            @endforelse
        </div>
    </div>
@endsection
