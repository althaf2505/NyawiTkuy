@extends('layouts.dashboard', ['title' => __('nav.orders'), 'breadcrumb' => __('common.role_exporter').' / '.__('nav.orders')])

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">{{ __('order.title') }}</h1>
            <p class="page-subtitle">{{ $business->business_name }}</p>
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
                <thead><tr><th>{{ __('order.number') }}</th><th>{{ __('common.role_buyer') }}</th><th>{{ __('rfq.product') }}</th><th>{{ __('order.total_price') }}</th><th>{{ __('nav.payments') }}</th><th>{{ __('common.status') }}</th><th>{{ __('common.actions') }}</th></tr></thead>
                <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td><strong class="font-mono-num">{{ $order->order_number }}</strong><div class="font-mono-num text-[11px] text-muted">{{ $order->invoice_number }}</div></td>
                            <td>{{ $order->buyer->company_name ?? $order->buyer->name }}<div class="text-[11px] text-muted">{{ $order->destination_country }}</div></td>
                            <td>{{ $order->product->name }}<div class="font-mono-num text-[11px] text-muted">{{ pt_number($order->quantity) }} {{ $order->unit }}</div></td>
                            <td class="font-mono-num font-bold">{{ pt_money($order->total_price, $order->currency) }}</td>
                            <td>
                                @php $latestPay = $order->payments->first(); @endphp
                                @if($latestPay)
                                    <x-status-badge :status="$latestPay->payment_status" />
                                @else
                                    <span class="text-[12px] text-muted">{{ __('common.none') }}</span>
                                @endif
                            </td>
                            <td><x-status-badge :status="$order->status" /></td>
                            <td><a href="{{ route('exporter.orders.show', $order) }}" class="btn btn-secondary btn-sm">{{ __('common.detail') }}</a></td>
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
