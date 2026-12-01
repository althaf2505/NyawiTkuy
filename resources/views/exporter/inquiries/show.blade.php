@extends('layouts.dashboard', ['title' => $inquiry->inquiry_number, 'breadcrumb' => 'Exporter / Inquiries / ' . $inquiry->inquiry_number])

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Inquiry {{ $inquiry->inquiry_number }}</h1>
            <p class="page-subtitle">Dari {{ $inquiry->buyer->company_name ?? $inquiry->buyer->name }} ({{ $inquiry->buyer->country }}) · Produk: {{ $inquiry->product->name }}</p>
        </div>
        <div style="display:flex;gap:8px;align-items:center;">
            <x-status-badge :status="$inquiry->status" />
            <a href="{{ route('exporter.inquiries.index') }}" class="btn btn-secondary btn-sm">← Kembali</a>
        </div>
    </div>

    <div class="grid-2" style="grid-template-columns:1.1fr .9fr;">
        <div>
            <div class="card">
                <div class="card-header"><h2 class="card-title">Detail Permintaan Buyer</h2></div>
                <div class="card-body">
                    <div class="grid-2" style="gap:12px;margin-bottom:14px;">
                        <div><small style="color:var(--muted);display:block;">Produk</small><strong>{{ $inquiry->product->name }} ({{ $inquiry->product->sku }})</strong></div>
                        <div><small style="color:var(--muted);display:block;">Harga Indikatif Katalog</small><strong>{{ $inquiry->product->formatted_price }} / {{ $inquiry->unit }}</strong></div>
                        <div><small style="color:var(--muted);display:block;">Volume Diminta</small><strong>{{ number_format((float)$inquiry->quantity, 2) }} {{ $inquiry->unit }}</strong></div>
                        <div><small style="color:var(--muted);display:block;">Tujuan Pengiriman</small><strong>{{ $inquiry->destination_country }} {{ $inquiry->destination_port ? '('.$inquiry->destination_port.')' : '' }}</strong></div>
                    </div>
                    <div style="padding:12px;background:#fafaf7;border:1px solid var(--line);border-radius:4px;font-size:13px;">
                        <strong>Pesan Buyer:</strong><br>
                        {{ $inquiry->message ?: 'Tidak ada catatan tambahan.' }}
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header"><h2 class="card-title">Riwayat Quotation &amp; Negosiasi</h2></div>
                <div class="card-body">
                    @forelse($inquiry->negotiations as $neg)
                        <div style="border:1px solid var(--line);border-radius:6px;padding:16px;margin-bottom:14px;background:{{ $neg->sender_role === 'exporter' ? '#f8fbf8' : '#fffdf7' }};">
                            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;">
                                <strong>Versi #{{ $neg->version }} — {{ $neg->sender_role === 'exporter' ? 'Quotation Eksportir' : 'Counter-Offer Buyer' }}</strong>
                                <x-status-badge :status="$neg->status" />
                            </div>
                            <div class="grid-3" style="gap:10px;font-size:12px;margin-bottom:10px;">
                                <div>Harga/Unit: <strong>{{ $neg->currency }} {{ number_format((float)$neg->proposed_price, 2) }}</strong></div>
                                <div>Kuantitas: <strong>{{ number_format((float)$neg->proposed_quantity, 2) }} {{ $inquiry->unit }}</strong></div>
                                <div>Total: <strong>{{ $neg->currency }} {{ number_format((float)$neg->total_amount, 2) }}</strong></div>
                            </div>
                            <div style="font-size:12px;color:var(--muted);margin-bottom:8px;">
                                Trade Terms: <strong>{{ $neg->trade_terms ?? '-' }}</strong> · Payment Terms: <strong>{{ $neg->payment_terms ?? '-' }}</strong> · Valid Until: <strong>{{ $neg->valid_until?->format('d M Y') ?? '-' }}</strong>
                            </div>
                            @if($neg->message)
                                <p style="font-size:13px;color:var(--ink);margin:0 0 10px;">{{ $neg->message }}</p>
                            @endif

                            @if($neg->sender_role === 'buyer' && $neg->status === 'sent' && ! $inquiry->order)
                                <div style="display:flex;gap:8px;padding-top:10px;border-top:1px solid var(--line);">
                                    <form method="POST" action="{{ route('exporter.inquiries.respond', $inquiry) }}">
                                        @csrf
                                        <input type="hidden" name="negotiation_id" value="{{ $neg->id }}">
                                        <input type="hidden" name="action" value="accept">
                                        <button type="submit" class="btn btn-primary btn-sm">Setujui Counter-Offer &amp; Buat Order</button>
                                    </form>
                                    <form method="POST" action="{{ route('exporter.inquiries.respond', $inquiry) }}">
                                        @csrf
                                        <input type="hidden" name="negotiation_id" value="{{ $neg->id }}">
                                        <input type="hidden" name="action" value="reject">
                                        <button type="submit" class="btn btn-danger btn-sm">Tolak</button>
                                    </form>
                                </div>
                            @endif
                        </div>
                    @empty
                        <p style="color:var(--muted);font-size:13px;">Belum ada quotation yang diterbitkan. Gunakan formulir di samping untuk mengirim quotation resmi.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <div>
            @if($inquiry->order)
                <div class="card">
                    <div class="card-header"><h2 class="card-title">Order Terbentuk</h2></div>
                    <div class="card-body">
                        <p style="margin-bottom:12px;">Kesepakatan telah menjadi Order <strong>{{ $inquiry->order->order_number }}</strong> (Invoice: {{ $inquiry->order->invoice_number }}).</p>
                        <a href="{{ route('exporter.orders.show', $inquiry->order) }}" class="btn btn-primary">Lihat Detail Order →</a>
                    </div>
                </div>
            @elseif($inquiry->isOpenForOffer())
                <div class="card">
                    <div class="card-header"><h2 class="card-title">Kirim Quotation / Penawaran Harga</h2></div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('exporter.inquiries.quotation', $inquiry) }}">
                            @csrf
                            <div class="grid-2">
                                <div class="form-group">
                                    <label class="form-label">Harga Penawaran / {{ $inquiry->unit }} *</label>
                                    <input class="form-input" type="number" step="0.01" name="proposed_price" value="{{ old('proposed_price', $inquiry->product->price) }}" required>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Kuantitas ({{ $inquiry->unit }}) *</label>
                                    <input class="form-input" type="number" step="0.01" name="proposed_quantity" value="{{ old('proposed_quantity', $inquiry->quantity) }}" required>
                                </div>
                            </div>
                            <div class="grid-2">
                                <div class="form-group">
                                    <label class="form-label">Mata Uang *</label>
                                    <select class="form-select" name="currency" required>
                                        <option value="USD">USD</option>
                                        <option value="IDR">IDR</option>
                                        <option value="EUR">EUR</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Incoterms *</label>
                                    <input class="form-input" name="trade_terms" value="{{ old('trade_terms', 'FOB Belawan') }}" required>
                                </div>
                            </div>
                            <div class="grid-2">
                                <div class="form-group">
                                    <label class="form-label">Payment Terms *</label>
                                    <input class="form-input" name="payment_terms" value="{{ old('payment_terms', 'Manual Bank Transfer (T/T 100%)') }}" required>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Berlaku Hingga *</label>
                                    <input class="form-input" type="date" name="valid_until" value="{{ old('valid_until', now()->addDays(14)->format('Y-m-d')) }}" required>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Catatan Komersial</label>
                                <textarea class="form-textarea" name="message" placeholder="Rincian jadwal stuffing, pelabuhan muat, dan ketentuan inspeksi..."></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary" style="width:100%;">Kirim Quotation ke Buyer</button>
                        </form>

                        <form method="POST" action="{{ route('exporter.inquiries.reject', $inquiry) }}" style="margin-top:12px;" onsubmit="return confirm('Tolak inquiry ini?')">
                            @csrf
                            <button type="submit" class="btn btn-danger btn-sm" style="width:100%;">Tolak Inquiry</button>
                        </form>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection
