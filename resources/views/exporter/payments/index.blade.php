<<<<<<< HEAD
@extends('layouts.dashboard', ['title' => 'Payments Overview', 'breadcrumb' => 'Exporter / Payments'])
=======
@extends('layouts.dashboard', ['title' => __('nav.payments'), 'breadcrumb' => __('common.role_exporter').' / '.__('nav.payments')])
>>>>>>> e97a005 (update penampilan)

@section('content')
    <div class="page-header">
        <div>
<<<<<<< HEAD
            <h1 class="page-title">Status Pembayaran Pesanan</h1>
            <p class="page-subtitle">Tampilan baca-saja (read-only) atas status verifikasi transfer manual Buyer. Verifikasi pembayaran dilakukan oleh Admin PalmTrade.</p>
=======
            <h1 class="page-title">{{ __('payment.title') }}</h1>
            <p class="page-subtitle">{{ __('exporter.payments_readonly_subtitle') }}</p>
>>>>>>> e97a005 (update penampilan)
        </div>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table">
<<<<<<< HEAD
                <thead><tr><th>No. Pembayaran</th><th>Order</th><th>Buyer</th><th>Nominal</th><th>Tanggal Transfer</th><th>Status Verifikasi</th></tr></thead>
                <tbody>
                    @forelse($payments as $pay)
                        <tr>
                            <td><strong>{{ $pay->payment_number }}</strong></td>
                            <td><a href="{{ route('exporter.orders.show', $pay->order) }}" style="color:var(--green);font-weight:700;">{{ $pay->order->order_number }}</a></td>
                            <td>{{ $pay->buyer->company_name ?? $pay->buyer->name }}</td>
                            <td><strong>{{ $pay->currency }} {{ number_format((float)$pay->amount, 2) }}</strong></td>
                            <td>{{ $pay->payment_date->format('d M Y') }}</td>
                            <td><x-status-badge :status="$pay->payment_status" /></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" style="text-align:center;color:var(--muted);">Belum ada riwayat pembayaran untuk pesanan perusahaan Anda.</td></tr>
=======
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
