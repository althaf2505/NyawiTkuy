@extends('layouts.dashboard', ['title' => __('nav.my_orders'), 'breadcrumb' => __('common.role_buyer').' / '.__('nav.my_orders')])

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">{{ __('nav.my_orders') }}</h1>
            <p class="page-subtitle">{{ __('buyer.orders_subtitle') }}</p>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <form method="GET" class="flex gap-2">
                <select class="form-select max-w-[220px]" name="status">
                    <option value="">{{ __('buyer.all_statuses') }}</option>
                    @foreach(['pending_payment', 'payment_review', 'processing', 'shipped', 'completed', 'cancelled'] as $st)
                        <option value="{{ $st }}" @selected($status === $st)>{{ pt_status($st) }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-primary btn-sm">{{ __('common.filter') }}</button>
            </form>
        </div>
        <div class="table-responsive">
            <table class="table">
                <thead><tr><th>{{ __('order.number') }}</th><th>{{ __('nav.exporters') }}</th><th>{{ __('rfq.product') }}</th><th>{{ __('order.total_price') }}</th><th>{{ __('common.status') }}</th><th>{{ __('common.actions') }}</th></tr></thead>
                <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td><strong class="font-mono-num">{{ $order->order_number }}</strong><div class="text-[11px] font-mono-num text-muted">{{ $order->invoice_number }}</div></td>
                            <td>{{ $order->exporter->business_name }}</td>
                            <td>{{ $order->product->name }}<div class="text-[11px] font-mono-num text-muted">{{ pt_number($order->quantity) }} {{ $order->unit }}</div></td>
                            <td class="font-mono-num font-bold">{{ pt_money($order->total_price, $order->currency) }}</td>
                            <td><x-status-badge :status="$order->status" /></td>
                            <td>
                                <div class="flex gap-2">
                                    <a href="{{ route('buyer.orders.show', $order) }}" class="btn btn-primary btn-sm">{{ __('buyer.view_and_pay') }}</a>
                                    <a href="{{ route('buyer.orders.invoice', $order) }}" class="btn btn-secondary btn-sm">{{ __('order.invoice_number') }}</a>
                                </div>
                            </td>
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
