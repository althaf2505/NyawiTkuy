@extends('layouts.dashboard', ['title' => __('nav.payments'), 'breadcrumb' => __('common.role_exporter').' / '.__('nav.payments')])

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">{{ __('payment.title') }}</h1>
            <p class="page-subtitle">{{ __('exporter.payments_readonly_subtitle') }}</p>
        </div>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table">
                <thead><tr><th>{{ __('payment.number') }}</th><th>{{ __('order.number') }}</th><th>{{ __('common.role_buyer') }}</th><th>{{ __('payment.amount') }}</th><th>{{ __('payment.payment_date') }}</th><th>{{ __('common.status') }}</th></tr></thead>
                <tbody>
                    @forelse($payments as $pay)
                        <tr>
                            <td><strong class="font-mono-num">{{ $pay->payment_number }}</strong></td>
                            <td><a href="{{ route('exporter.orders.show', $pay->order) }}" class="font-mono-num font-bold text-primary-700 hover:underline">{{ $pay->order->order_number }}</a></td>
                            <td>{{ $pay->buyer->company_name ?? $pay->buyer->name }}</td>
                            <td class="font-mono-num font-bold">{{ pt_money($pay->amount, $pay->currency) }}</td>
                            <td class="font-mono-num">{{ pt_date($pay->payment_date) }}</td>
                            <td><x-status-badge :status="$pay->payment_status" /></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted">{{ __('common.no_records') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($payments->hasPages())
            <div class="pagination-wrap">{{ $payments->links() }}</div>
        @endif
    </div>
@endsection
