@extends('layouts.dashboard', ['title' => __('nav.export_tracking'), 'breadcrumb' => __('common.role_exporter').' / '.__('nav.export_tracking')])

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">{{ __('tracking.title') }}</h1>
            <p class="page-subtitle">{{ __('exporter.tracking_subtitle') }}</p>
        </div>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table">
                <thead><tr><th>{{ __('order.number') }}</th><th>{{ __('common.role_buyer') }}</th><th>{{ __('rfq.product') }}</th><th>{{ __('tracking.location') }}</th><th>{{ __('common.status') }}</th><th>{{ __('common.actions') }}</th></tr></thead>
                <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td><strong class="font-mono-num">{{ $order->order_number }}</strong></td>
                            <td>{{ $order->buyer->company_name ?? $order->buyer->name }} · {{ $order->destination_country }}</td>
                            <td>{{ $order->product->name }} (<span class="font-mono-num">{{ pt_number($order->quantity) }} {{ $order->unit }}</span>)</td>
                            <td>
                                @if($order->latestTracking)
                                    <strong>{{ $order->latestTracking->location }}</strong>
                                    <div class="font-mono-num text-[11px] text-muted">{{ pt_datetime($order->latestTracking->tracking_date) }}</div>
                                @else
                                    <span class="text-muted text-[12px]">{{ __('buyer.no_tracking_updates') }}</span>
                                @endif
                            </td>
                            <td><x-status-badge :status="$order->status" /></td>
                            <td><a href="{{ route('exporter.orders.show', $order) }}" class="btn btn-primary btn-sm">{{ __('tracking.add_update') }}</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted">{{ __('common.no_records') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($orders->hasPages())
            <div class="pagination-wrap">{{ $orders->links() }}</div>
        @endif
    </div>
@endsection
