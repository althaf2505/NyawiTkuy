@extends('layouts.dashboard', ['title' => $inquiry->inquiry_number, 'breadcrumb' => __('common.role_exporter').' / '.__('nav.inquiries').' / '.$inquiry->inquiry_number])

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">{{ __('rfq.number') }}: {{ $inquiry->inquiry_number }}</h1>
            <p class="page-subtitle">{{ $inquiry->buyer->company_name ?? $inquiry->buyer->name }} ({{ $inquiry->buyer->country }}) · {{ $inquiry->product->name }}</p>
        </div>
        <div class="flex gap-2 items-center">
            <x-status-badge :status="$inquiry->status" />
            <a href="{{ route('exporter.inquiries.index') }}" class="btn btn-secondary btn-sm">{{ __('common.back') }}</a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-[1.1fr_0.9fr] gap-5">
        <div>
            <div class="card">
                <div class="card-header"><h2 class="card-title">{{ __('buyer.rfq_summary') }}</h2></div>
                <div class="card-body">
                    <div class="grid-2 gap-3 mb-4">
                        <div><small class="text-muted block">{{ __('rfq.product') }}</small><strong>{{ $inquiry->product->name }} (<span class="font-mono-num">{{ $inquiry->product->sku }}</span>)</strong></div>
                        <div><small class="text-muted block">{{ __('buyer.catalog_indicative') }}</small><strong class="font-mono-num">{{ pt_money($inquiry->product->price, $inquiry->product->currency, $inquiry->unit) }}</strong></div>
                        <div><small class="text-muted block">{{ __('rfq.quantity') }}</small><strong class="font-mono-num">{{ pt_number($inquiry->quantity) }} {{ $inquiry->unit }}</strong></div>
                        <div><small class="text-muted block">{{ __('buyer.destination') }}</small><strong>{{ $inquiry->destination_country }} {{ $inquiry->destination_port ? '('.$inquiry->destination_port.')' : '' }}</strong></div>
                    </div>
                    <div class="p-3 bg-surface-subtle border border-border rounded-[8px] text-[13px]">
                        <strong>{{ __('rfq.message') }}:</strong><br>
                        {{ $inquiry->message ?: __('common.none') }}
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header"><h2 class="card-title">{{ __('rfq.negotiation_history') }}</h2></div>
                <div class="card-body space-y-4">
                    @forelse($inquiry->negotiations as $neg)
                        <div class="border border-border rounded-[8px] p-4 {{ $neg->sender_role === 'exporter' ? 'bg-primary-100/40' : 'bg-surface-subtle' }}">
                            <div class="flex justify-between items-center mb-2">
                                <strong>v{{ $neg->version }} — {{ $neg->sender_role === 'exporter' ? __('buyer.version_from_exporter') : __('buyer.version_from_buyer') }}</strong>
                                <x-status-badge :status="$neg->status" />
                            </div>
                            <div class="grid-3 text-[13px] mb-2">
                                <div>{{ __('buyer.unit_price') }}: <strong class="font-mono-num">{{ pt_money($neg->proposed_price, $neg->currency) }}</strong></div>
                                <div>{{ __('rfq.quantity') }}: <strong class="font-mono-num">{{ pt_number($neg->proposed_quantity) }} {{ $inquiry->unit }}</strong></div>
                                <div>{{ __('buyer.total_value') }}: <strong class="font-mono-num">{{ pt_money($neg->total_amount, $neg->currency) }}</strong></div>
                            </div>
                            <div class="text-[12px] text-muted mb-2">
                                {{ __('rfq.trade_terms') }}: <strong class="text-ink">{{ $neg->trade_terms ?? '-' }}</strong> ·
                                {{ __('rfq.payment_terms') }}: <strong class="text-ink">{{ $neg->payment_terms ?? '-' }}</strong> ·
                                {{ __('rfq.valid_until') }}: <strong class="font-mono-num text-ink">{{ $neg->valid_until ? pt_date($neg->valid_until) : '-' }}</strong>
                            </div>
                            @if($neg->message)
                                <p class="text-[13px] text-ink mb-2">{{ $neg->message }}</p>
                            @endif

                            @if($neg->sender_role === 'buyer' && $neg->status === 'sent' && ! $inquiry->order)
                                <div class="flex gap-2 pt-3 border-t border-border">
                                    <form method="POST" action="{{ route('exporter.inquiries.respond', $inquiry) }}">
                                        @csrf
                                        <input type="hidden" name="negotiation_id" value="{{ $neg->id }}">
                                        <input type="hidden" name="action" value="accept">
                                        <button type="submit" class="btn btn-primary btn-sm">{{ __('rfq.accept_offer') }}</button>
                                    </form>
                                    <form method="POST" action="{{ route('exporter.inquiries.respond', $inquiry) }}">
                                        @csrf
                                        <input type="hidden" name="negotiation_id" value="{{ $neg->id }}">
                                        <input type="hidden" name="action" value="reject">
                                        <button type="submit" class="btn btn-danger btn-sm">{{ __('common.reject') }}</button>
                                    </form>
                                </div>
                            @endif
                        </div>
                    @empty
                        <p class="text-muted text-[13px]">{{ __('common.no_records') }}</p>
                    @endforelse
                </div>
            </div>
        </div>

        <div>
            @if($inquiry->order)
                <div class="card">
                    <div class="card-header"><h2 class="card-title">{{ __('order.title') }}</h2></div>
                    <div class="card-body">
                        <p class="mb-3">{{ __('rfq.order_created_flash', ['order' => $inquiry->order->order_number, 'invoice' => $inquiry->order->invoice_number]) }}</p>
                        <a href="{{ route('exporter.orders.show', $inquiry->order) }}" class="btn btn-primary">{{ __('common.detail') }}</a>
                    </div>
                </div>
            @elseif($inquiry->isOpenForOffer())
                <div class="card">
                    <div class="card-header"><h2 class="card-title">{{ __('rfq.send_quotation') }}</h2></div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('exporter.inquiries.quotation', $inquiry) }}">
                            @csrf
                            <div class="grid-2">
                                <div class="form-group">
                                    <label class="form-label">{{ __('rfq.proposed_price') }} / {{ $inquiry->unit }} *</label>
                                    <input class="form-input" type="number" step="0.01" name="proposed_price" value="{{ old('proposed_price', $inquiry->product->price) }}" required>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">{{ __('rfq.proposed_qty') }} ({{ $inquiry->unit }}) *</label>
                                    <input class="form-input" type="number" step="0.01" name="proposed_quantity" value="{{ old('proposed_quantity', $inquiry->quantity) }}" required>
                                </div>
                            </div>
                            <div class="grid-2">
                                <div class="form-group">
                                    <label class="form-label">Currency *</label>
                                    <select class="form-select" name="currency" required>
                                        <option value="USD">USD</option>
                                        <option value="IDR">IDR</option>
                                        <option value="EUR">EUR</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">{{ __('rfq.trade_terms') }} *</label>
                                    <input class="form-input" name="trade_terms" value="{{ old('trade_terms', 'FOB Belawan') }}" required>
                                </div>
                            </div>
                            <div class="grid-2">
                                <div class="form-group">
                                    <label class="form-label">{{ __('rfq.payment_terms') }} *</label>
                                    <input class="form-input" name="payment_terms" value="{{ old('payment_terms', 'Manual Bank Transfer (T/T 100%)') }}" required>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">{{ __('rfq.valid_until') }} *</label>
                                    <input class="form-input" type="date" name="valid_until" value="{{ old('valid_until', now()->addDays(14)->format('Y-m-d')) }}" required>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="form-label">{{ __('common.notes') }}</label>
                                <textarea class="form-textarea" name="message"></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary w-full">{{ __('rfq.send_quotation') }}</button>
                        </form>

                        <form method="POST" action="{{ route('exporter.inquiries.reject', $inquiry) }}" class="mt-3" onsubmit="return confirm('{{ __('rfq.reject_inquiry') }}?')">
                            @csrf
                            <button type="submit" class="btn btn-danger btn-sm w-full">{{ __('rfq.reject_inquiry') }}</button>
                        </form>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection
