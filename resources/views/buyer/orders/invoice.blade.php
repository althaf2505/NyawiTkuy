@extends('layouts.dashboard', ['title' => 'Invoice ' . $order->invoice_number, 'breadcrumb' => 'Buyer / Orders / Invoice'])

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Commercial Invoice: {{ $order->invoice_number }}</h1>
            <p class="page-subtitle">Order {{ $order->order_number }} · Diterbitkan {{ $order->created_at->format('d M Y') }}</p>
        </div>
        <div style="display:flex;gap:8px;">
            <button onclick="window.print()" class="btn btn-primary btn-sm">Cetak Invoice</button>
            <a href="{{ route('buyer.orders.show', $order) }}" class="btn btn-secondary btn-sm">← Kembali ke Order</a>
        </div>
    </div>

    <div class="card" style="max-width:860px;">
        <div class="card-body">
            <div style="display:flex;justify-content:space-between;align-items:start;border-bottom:2px solid var(--forest);padding-bottom:20px;margin-bottom:22px;">
                <div>
                    <h2 style="font-family:var(--serif);color:var(--forest);font-size:26px;font-weight:400;">PalmTrade B2B Commercial Invoice</h2>
                    <div style="font-size:12px;color:var(--muted);margin-top:4px;">Invoice No: <strong>{{ $order->invoice_number }}</strong> · Order No: <strong>{{ $order->order_number }}</strong></div>
                </div>
                <x-status-badge :status="$order->status" />
            </div>

            <div class="grid-2" style="margin-bottom:24px;">
                <div>
                    <small style="text-transform:uppercase;color:var(--muted);font-weight:700;">Penjual / Eksportir</small>
                    <strong style="display:block;color:var(--forest);font-size:15px;margin-top:4px;">{{ $order->exporter->business_name }}</strong>
                    <div style="font-size:12px;color:var(--muted);">{{ $order->exporter->address }}, {{ $order->exporter->country }}</div>
                    <div style="font-size:12px;color:var(--muted);">Legal: {{ $order->exporter->legal_number }}</div>
                </div>
                <div>
                    <small style="text-transform:uppercase;color:var(--muted);font-weight:700;">Pembeli / Importir</small>
                    <strong style="display:block;color:var(--forest);font-size:15px;margin-top:4px;">{{ $order->buyer->company_name ?? $order->buyer->name }}</strong>
                    <div style="font-size:12px;color:var(--muted);">PIC: {{ $order->buyer->name }} ({{ $order->buyer->email }})</div>
                    <div style="font-size:12px;color:var(--muted);">Tujuan: {{ $order->destination_country }} {{ $order->destination_port ? '('.$order->destination_port.')' : '' }}</div>
                </div>
            </div>

            <div class="table-responsive" style="margin-bottom:22px;">
                <table class="table">
                    <thead><tr><th>Komoditas</th><th>Kuantitas</th><th>Harga Kesepakatan</th><th>Total</th></tr></thead>
                    <tbody>
                        <tr>
                            <td><strong>{{ $order->product->name }}</strong><div style="font-size:11px;color:var(--muted);">SKU: {{ $order->product->sku }} · Incoterms: {{ $order->trade_terms ?? '-' }}</div></td>
                            <td>{{ number_format((float)$order->quantity, 2) }} {{ $order->unit }}</td>
                            <td>{{ $order->currency }} {{ number_format((float)$order->agreed_price, 2) }} / {{ $order->unit }}</td>
                            <td><strong>{{ $order->currency }} {{ number_format((float)$order->total_price, 2) }}</strong></td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div style="background:#fafaf7;border:1px solid var(--line);padding:16px;border-radius:6px;">
                <strong style="font-size:13px;color:var(--forest);display:block;margin-bottom:8px;">Rekening Pembayaran Resmi PalmTrade:</strong>
                @foreach($bankAccounts as $bank)
                    <div style="font-size:12px;margin-bottom:6px;">
                        • <strong>{{ $bank->bank_name }}</strong> — No. Rek: <strong>{{ $bank->account_number }}</strong> a.n. {{ $bank->account_holder }} ({{ $bank->currency }}{{ $bank->swift_code ? ', SWIFT: '.$bank->swift_code : '' }})
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection
