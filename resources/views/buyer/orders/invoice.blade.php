<<<<<<< HEAD
@extends('layouts.dashboard', ['title' => 'Invoice ' . $order->invoice_number, 'breadcrumb' => 'Buyer / Orders / Invoice'])
=======
@extends('layouts.dashboard', ['title' => $order->invoice_number, 'breadcrumb' => __('common.role_buyer').' / '.__('nav.my_orders').' / '.$order->invoice_number])
>>>>>>> e97a005 (update penampilan)

@section('content')
    <div class="page-header">
        <div>
<<<<<<< HEAD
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
=======
            <h1 class="page-title">{{ __('order.invoice_number') }}: {{ $order->invoice_number }}</h1>
            <p class="page-subtitle">{{ __('order.number') }}: <span class="font-mono-num">{{ $order->order_number }}</span> · {{ pt_date($order->created_at) }}</p>
        </div>
        <div class="flex gap-2">
            <button onclick="window.print()" class="btn btn-primary btn-sm">{{ __('order.print_invoice') }}</button>
            <a href="{{ route('buyer.orders.show', $order) }}" class="btn btn-secondary btn-sm">{{ __('common.back') }}</a>
        </div>
    </div>

    <div class="card max-w-[860px]">
        <div class="card-body">
            <div class="flex justify-between items-start border-b-2 border-primary-900 pb-5 mb-6">
                <div>
                    <h2 class="text-[24px] font-bold text-primary-900">{{ __('buyer.invoice_heading') }}</h2>
                    <div class="font-mono-num text-[12px] text-muted mt-1">
                        {{ __('order.invoice_number') }}: <strong class="text-ink">{{ $order->invoice_number }}</strong> ·
                        {{ __('order.number') }}: <strong class="text-ink">{{ $order->order_number }}</strong>
                    </div>
>>>>>>> e97a005 (update penampilan)
                </div>
                <x-status-badge :status="$order->status" />
            </div>

<<<<<<< HEAD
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
=======
            <div class="grid-2 mb-6">
                <div>
                    <small class="uppercase text-muted font-bold text-[11px]">{{ __('buyer.seller_exporter') }}</small>
                    <strong class="block text-ink text-[15px] mt-1">{{ $order->exporter->business_name }}</strong>
                    <div class="text-[13px] text-muted">{{ $order->exporter->address }}, {{ $order->exporter->country }}</div>
                    <div class="font-mono-num text-[12px] text-muted">{{ $order->exporter->legal_number }}</div>
                </div>
                <div>
                    <small class="uppercase text-muted font-bold text-[11px]">{{ __('buyer.buyer_importer') }}</small>
                    <strong class="block text-ink text-[15px] mt-1">{{ $order->buyer->company_name ?? $order->buyer->name }}</strong>
                    <div class="text-[13px] text-muted">{{ $order->buyer->name }} ({{ $order->buyer->email }})</div>
                    <div class="text-[13px] text-muted">{{ __('buyer.destination') }}: {{ $order->destination_country }} {{ $order->destination_port ? '('.$order->destination_port.')' : '' }}</div>
                </div>
            </div>

            <div class="table-responsive mb-6">
                <table class="table">
                    <thead><tr><th>{{ __('rfq.product') }}</th><th>{{ __('rfq.quantity') }}</th><th>{{ __('order.agreed_price') }}</th><th>{{ __('order.total_price') }}</th></tr></thead>
                    <tbody>
                        <tr>
                            <td><strong>{{ $order->product->name }}</strong><div class="font-mono-num text-[11px] text-muted">{{ $order->product->sku }} · {{ $order->trade_terms ?? '-' }}</div></td>
                            <td class="font-mono-num">{{ pt_number($order->quantity) }} {{ $order->unit }}</td>
                            <td class="font-mono-num">{{ pt_money($order->agreed_price, $order->currency, $order->unit) }}</td>
                            <td class="font-mono-num font-bold">{{ pt_money($order->total_price, $order->currency) }}</td>
>>>>>>> e97a005 (update penampilan)
                        </tr>
                    </tbody>
                </table>
            </div>

<<<<<<< HEAD
            <div style="background:#fafaf7;border:1px solid var(--line);padding:16px;border-radius:6px;">
                <strong style="font-size:13px;color:var(--forest);display:block;margin-bottom:8px;">Rekening Pembayaran Resmi PalmTrade:</strong>
                @foreach($bankAccounts as $bank)
                    <div style="font-size:12px;margin-bottom:6px;">
                        • <strong>{{ $bank->bank_name }}</strong> — No. Rek: <strong>{{ $bank->account_number }}</strong> a.n. {{ $bank->account_holder }} ({{ $bank->currency }}{{ $bank->swift_code ? ', SWIFT: '.$bank->swift_code : '' }})
=======
            <div class="bg-surface-subtle border border-border p-4 rounded-[8px]">
                <strong class="text-[13px] text-ink block mb-2">{{ __('buyer.official_palmtrade_banks') }}:</strong>
                @foreach($bankAccounts as $bank)
                    <div class="text-[13px] mb-1.5">
                        • <strong>{{ $bank->bank_name }}</strong> — <span class="font-mono-num font-semibold">{{ $bank->account_number }}</span> ({{ $bank->account_holder }} · {{ $bank->currency }}{{ $bank->swift_code ? ', SWIFT: '.$bank->swift_code : '' }})
>>>>>>> e97a005 (update penampilan)
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection
