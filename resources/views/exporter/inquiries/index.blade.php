@extends('layouts.dashboard', ['title' => $onlyNegotiations ? __('nav.quotations_negotiations') : __('nav.inquiries'), 'breadcrumb' => __('common.role_exporter').' / '.($onlyNegotiations ? __('nav.quotations_negotiations') : __('nav.inquiries'))])

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">{{ $onlyNegotiations ? __('nav.quotations_negotiations') : __('nav.inquiries') }}</h1>
            <p class="page-subtitle">{{ $business->business_name }}</p>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <form method="GET" class="flex gap-2 flex-wrap w-full">
                @if($onlyNegotiations)<input type="hidden" name="negotiations" value="1">@endif
                <input class="form-input max-w-[280px]" type="search" name="q" value="{{ $search }}" placeholder="{{ __('buyer.search_rfq_ph') }}">
                <select class="form-select max-w-[190px]" name="status">
                    <option value="">{{ __('buyer.all_statuses') }}</option>
                    @foreach(['pending', 'responded', 'negotiating', 'accepted', 'rejected', 'closed'] as $st)
                        <option value="{{ $st }}" @selected($status === $st)>{{ pt_status($st) }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-primary btn-sm">{{ __('common.filter') }}</button>
            </form>
        </div>
        <div class="table-responsive">
            <table class="table">
                <thead><tr><th>{{ __('rfq.number') }}</th><th>{{ __('common.role_buyer') }}</th><th>{{ __('rfq.product') }}</th><th>{{ __('rfq.quantity') }}</th><th>{{ __('buyer.destination') }}</th><th>{{ __('buyer.latest_quote') }}</th><th>{{ __('common.status') }}</th><th>{{ __('common.actions') }}</th></tr></thead>
                <tbody>
                    @forelse($inquiries as $inq)
                        <tr>
                            <td><strong class="font-mono-num">{{ $inq->inquiry_number }}</strong><div class="text-[11px] text-muted">{{ pt_date($inq->created_at) }}</div></td>
                            <td>{{ $inq->buyer->company_name ?? $inq->buyer->name }}<div class="text-[11px] text-muted">{{ $inq->buyer->country }}</div></td>
                            <td>{{ $inq->product->name }}</td>
                            <td class="font-mono-num">{{ pt_number($inq->quantity) }} {{ $inq->unit }}</td>
                            <td>{{ $inq->destination_country }}</td>
                            <td>
                                @if($inq->latestNegotiation)
                                    <span class="font-mono-num">v{{ $inq->latestNegotiation->version }} ({{ $inq->latestNegotiation->sender_role === 'exporter' ? __('common.role_exporter') : __('common.role_buyer') }})</span>
                                    <div class="font-mono-num text-[12px] text-primary-900 font-bold">{{ pt_money($inq->latestNegotiation->proposed_price, $inq->latestNegotiation->currency, $inq->unit) }}</div>
                                @else
                                    <span class="text-muted text-[12px]">{{ __('buyer.awaiting_reply') }}</span>
                                @endif
                            </td>
                            <td><x-status-badge :status="$inq->status" /></td>
                            <td>
                                <div class="flex gap-2">
                                    <a href="{{ route('exporter.inquiries.show', $inq) }}" class="btn btn-secondary btn-sm">{{ __('common.view') }}</a>
                                    @if($inq->order)
                                        <a href="{{ route('exporter.orders.show', $inq->order) }}" class="btn btn-primary btn-sm font-mono-num">{{ $inq->order->order_number }}</a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center text-muted">{{ __('common.no_records') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($inquiries->hasPages())
            <div class="pagination-wrap">{{ $inquiries->links() }}</div>
        @endif
    </div>
@endsection
