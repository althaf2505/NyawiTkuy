@extends('layouts.dashboard', ['title' => __('nav.my_inquiries'), 'breadcrumb' => __('common.role_buyer').' / '.__('nav.my_inquiries')])

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">{{ __('nav.my_inquiries') }}</h1>
            <p class="page-subtitle">{{ __('rfq.create_subtitle') }}</p>
        </div>
        <a href="{{ route('buyer.inquiries.create') }}" class="btn btn-primary">{{ __('buyer.new_rfq') }}</a>
    </div>

    <div class="card">
        <div class="card-header">
            <form method="GET" class="flex gap-2 flex-wrap w-full">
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
                <thead><tr><th>{{ __('rfq.number') }}</th><th>{{ __('nav.exporters') }}</th><th>{{ __('rfq.product') }}</th><th>{{ __('rfq.quantity') }}</th><th>{{ __('buyer.latest_quote') }}</th><th>{{ __('common.status') }}</th><th>{{ __('common.actions') }}</th></tr></thead>
                <tbody>
                    @forelse($inquiries as $inq)
                        <tr>
                            <td><strong class="font-mono-num">{{ $inq->inquiry_number }}</strong><div class="text-[11px] text-muted">{{ pt_date($inq->created_at) }}</div></td>
                            <td>{{ $inq->exporter->business_name }}</td>
                            <td>{{ $inq->product->name }}</td>
                            <td class="font-mono-num">{{ pt_number($inq->quantity) }} {{ $inq->unit }}</td>
                            <td>
                                @if($inq->latestNegotiation)
                                    <strong class="font-mono-num">{{ pt_money($inq->latestNegotiation->proposed_price, $inq->latestNegotiation->currency, $inq->unit) }}</strong>
                                    <div class="text-[11px] text-muted">v{{ $inq->latestNegotiation->version }} ({{ $inq->latestNegotiation->sender_role === 'exporter' ? __('common.role_exporter') : __('common.role_buyer') }})</div>
                                @else
                                    <span class="text-[12px] text-muted">{{ __('buyer.awaiting_reply') }}</span>
                                @endif
                            </td>
                            <td><x-status-badge :status="$inq->status" /></td>
                            <td><a href="{{ route('buyer.inquiries.show', $inq) }}" class="btn btn-secondary btn-sm">{{ __('common.detail') }}</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted">{{ __('common.no_records') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($inquiries->hasPages())
            <div class="pagination-wrap">{{ $inquiries->links() }}</div>
        @endif
    </div>
@endsection
