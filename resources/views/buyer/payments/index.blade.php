<<<<<<< HEAD
@extends('layouts.dashboard', ['title' => 'My Payments', 'breadcrumb' => 'Buyer / Payments'])
=======
@extends('layouts.dashboard', ['title' => __('nav.payments'), 'breadcrumb' => __('common.role_buyer').' / '.__('nav.payments')])
>>>>>>> e97a005 (update penampilan)

@section('content')
    <div class="page-header">
        <div>
<<<<<<< HEAD
            <h1 class="page-title">Riwayat Pembayaran Saya</h1>
            <p class="page-subtitle">Daftar seluruh bukti transfer manual dan status verifikasi Admin.</p>
=======
            <h1 class="page-title">{{ __('payment.title') }}</h1>
            <p class="page-subtitle">{{ __('buyer.payments_subtitle') }}</p>
>>>>>>> e97a005 (update penampilan)
        </div>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table">
<<<<<<< HEAD
                <thead><tr><th>No. Payment</th><th>Order</th><th>Eksportir</th><th>Nominal</th><th>Tgl Transfer</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                    @forelse($payments as $pay)
                        <tr>
                            <td><strong>{{ $pay->payment_number }}</strong></td>
                            <td><a href="{{ route('buyer.orders.show', $pay->order) }}" style="color:var(--green);font-weight:700;">{{ $pay->order->order_number }}</a></td>
                            <td>{{ $pay->order->exporter->business_name }}</td>
                            <td><strong>{{ $pay->currency }} {{ number_format((float)$pay->amount, 2) }}</strong></td>
                            <td>{{ $pay->payment_date->format('d M Y') }}</td>
                            <td>
                                <x-status-badge :status="$pay->payment_status" />
                                @if($pay->rejection_reason)
                                    <div style="font-size:11px;color:#c62828;margin-top:4px;">{{ $pay->rejection_reason }}</div>
                                @endif
                            </td>
                            <td><a href="{{ route('buyer.payments.proof', $pay) }}" class="btn btn-secondary btn-sm">Bukti</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" style="text-align:center;color:var(--muted);">Belum ada riwayat pembayaran.</td></tr>
=======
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
>>>>>>> e97a005 (update penampilan)
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($payments->hasPages())
            <div class="pagination-wrap">{{ $payments->links() }}</div>
        @endif
    </div>
@endsection
