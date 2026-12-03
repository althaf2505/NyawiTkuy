@extends('layouts.dashboard', ['title' => __('nav.quotations'), 'breadcrumb' => __('common.role_buyer').' / '.__('nav.quotations')])

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">{{ __('nav.quotations') }}</h1>
            <p class="page-subtitle">{{ __('buyer.quotations_subtitle') }}</p>
        </div>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table">
                <thead><tr><th>{{ __('rfq.number') }}</th><th>{{ __('nav.exporters') }}</th><th>{{ __('rfq.product') }}</th><th>{{ __('rfq.proposed_price') }}</th><th>{{ __('order.total_price') }}</th><th>{{ __('rfq.valid_until') }}</th><th>{{ __('common.status') }}</th><th>{{ __('common.actions') }}</th></tr></thead>
                <tbody>
                    @forelse($inquiries as $inq)
                        @php $neg = $inq->latestNegotiation; @endphp
                        <tr>
                            <td><strong class="font-mono-num">{{ $inq->inquiry_number }}</strong></td>
                            <td>{{ $inq->exporter->business_name }}</td>
                            <td>{{ $inq->product->name }}</td>
                            <td class="font-mono-num">{{ pt_money($neg->proposed_price, $neg->currency, $inq->unit) }}</td>
                            <td class="font-mono-num font-bold">{{ pt_money($neg->total_amount, $neg->currency) }}</td>
                            <td class="font-mono-num">{{ $neg->valid_until ? pt_date($neg->valid_until) : '-' }}</td>
                            <td><x-status-badge :status="$neg->status" /></td>
                            <td>
                                <div class="flex gap-2">
                                    <a href="{{ route('buyer.inquiries.show', $inq) }}" class="btn btn-primary btn-sm">{{ __('buyer.review_negotiate') }}</a>
                                    @if($inq->order)
                                        <a href="{{ route('buyer.orders.show', $inq->order) }}" class="btn btn-secondary btn-sm font-mono-num">{{ $inq->order->order_number }}</a>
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
