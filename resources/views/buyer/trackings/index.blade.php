@extends('layouts.dashboard', ['title' => __('nav.shipment_tracking'), 'breadcrumb' => __('common.role_buyer').' / '.__('nav.shipment_tracking')])

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">{{ __('tracking.title') }}</h1>
            <p class="page-subtitle">{{ __('buyer.tracking_subtitle') }}</p>
        </div>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table">
                <thead><tr><th>{{ __('order.number') }}</th><th>{{ __('nav.exporters') }}</th><th>{{ __('rfq.product') }}</th><th>{{ __('tracking.carrier') }}</th><th>{{ __('tracking.location') }}</th><th>{{ __('common.status') }}</th><th>{{ __('common.actions') }}</th></tr></thead>
                <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td><strong class="font-mono-num">{{ $order->order_number }}</strong></td>
                            <td>{{ $order->exporter->business_name }}</td>
                            <td>{{ $order->product->name }} → {{ $order->destination_country }}</td>
                            <td>
                                @if($order->latestTracking)
                                    <div>{{ $order->latestTracking->carrier ?? '-' }}</div>
                                    <div class="font-mono-num text-[11px] text-muted">{{ $order->latestTracking->tracking_reference ?? '' }}</div>
                                @else
                                    <span class="text-muted text-[12px]">-</span>
                                @endif
                            </td>
                            <td>
                                @if($order->latestTracking)
                                    <strong>{{ $order->latestTracking->location }}</strong>
                                    <div class="font-mono-num text-[11px] text-muted">{{ pt_datetime($order->latestTracking->tracking_date) }}</div>
                                @else
                                    <span class="text-muted text-[12px]">{{ __('buyer.awaiting_process') }}</span>
                                @endif
                            </td>
                            <td><x-status-badge :status="$order->status" /></td>
                            <td><a href="{{ route('buyer.orders.show', $order) }}" class="btn btn-secondary btn-sm">{{ __('buyer.view_timeline') }}</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted">{{ __('common.no_records') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($orders->hasPages())
            <div class="pagination-wrap">{{ $orders->links() }}</div>
        @endif
    </div>
@endsection
