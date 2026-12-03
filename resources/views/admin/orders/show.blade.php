@extends('layouts.dashboard', ['title' => $order->order_number, 'breadcrumb' => __('common.role_admin').' / '.__('nav.orders').' / '.$order->order_number])

@section('content')
    <div class="page-header">
        <div>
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
    </div>

    <div class="grid-2">
        <div>
            <div class="card">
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
                    @endforelse
                </div>
            </div>

            <div class="card">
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
                            </div>
                        @endforeach
                    @endif
                </div>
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
        </div>
    </div>
@endsection
