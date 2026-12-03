@extends('layouts.dashboard', ['title' => $order->invoice_number, 'breadcrumb' => __('common.role_buyer').' / '.__('nav.my_orders').' / '.$order->invoice_number])

@section('content')
    <div class="page-header">
        <div>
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
                </div>
                <x-status-badge :status="$order->status" />
            </div>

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
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="bg-surface-subtle border border-border p-4 rounded-[8px]">
                <strong class="text-[13px] text-ink block mb-2">{{ __('buyer.official_palmtrade_banks') }}:</strong>
                @foreach($bankAccounts as $bank)
                    <div class="text-[13px] mb-1.5">
                        • <strong>{{ $bank->bank_name }}</strong> — <span class="font-mono-num font-semibold">{{ $bank->account_number }}</span> ({{ $bank->account_holder }} · {{ $bank->currency }}{{ $bank->swift_code ? ', SWIFT: '.$bank->swift_code : '' }})
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection
