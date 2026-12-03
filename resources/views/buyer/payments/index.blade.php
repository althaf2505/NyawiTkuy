@extends('layouts.dashboard', ['title' => __('nav.payments'), 'breadcrumb' => __('common.role_buyer').' / '.__('nav.payments')])

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">{{ __('payment.title') }}</h1>
            <p class="page-subtitle">{{ __('buyer.payments_subtitle') }}</p>
        </div>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table">
                <thead><tr><th>{{ __('payment.number') }}</th><th>{{ __('order.number') }}</th><th>{{ __('nav.exporters') }}</th><th>{{ __('payment.amount') }}</th><th>{{ __('payment.payment_date') }}</th><th>{{ __('common.status') }}</th><th>{{ __('common.actions') }}</th></tr></thead>
                <tbody>
                    @forelse($payments as $pay)
                        <tr>
                            <td><strong class="font-mono-num">{{ $pay->payment_number }}</strong></td>
                            <td><a href="{{ route('buyer.orders.show', $pay->order) }}" class="font-mono-num font-bold text-primary-700 hover:underline">{{ $pay->order->order_number }}</a></td>
                            <td>{{ $pay->order->exporter->business_name }}</td>
                            <td class="font-mono-num font-bold">{{ pt_money($pay->amount, $pay->currency) }}</td>
                            <td class="font-mono-num">{{ pt_date($pay->payment_date) }}</td>
                            <td>
                                <x-status-badge :status="$pay->payment_status" />
                                @if($pay->rejection_reason)
                                    <div class="text-[11px] text-status-danger mt-1">{{ $pay->rejection_reason }}</div>
                                @endif
                            </td>
                            <td><a href="{{ route('buyer.payments.proof', $pay) }}" class="btn btn-secondary btn-sm">{{ __('payment.proof') }}</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted">{{ __('common.no_records') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($payments->hasPages())
            <div class="pagination-wrap">{{ $payments->links() }}</div>
        @endif
    </div>
@endsection
