<<<<<<< HEAD
@extends('layouts.dashboard', ['title' => 'Payment Verification', 'breadcrumb' => 'Admin / Payments'])
=======
@extends('layouts.dashboard', ['title' => __('nav.payment_verification'), 'breadcrumb' => __('common.role_admin').' / '.__('nav.payments')])
>>>>>>> e97a005 (update penampilan)

@section('content')
    <div class="page-header">
        <div>
<<<<<<< HEAD
            <h1 class="page-title">Verifikasi Pembayaran Manual</h1>
            <p class="page-subtitle">Periksa bukti transfer bank Buyer dan verifikasi pembayaran agar Eksportir dapat memproses pengiriman.</p>
=======
            <h1 class="page-title">{{ __('nav.payment_verification') }}</h1>
            <p class="page-subtitle">{{ __('admin.dashboard_subtitle') }}</p>
>>>>>>> e97a005 (update penampilan)
        </div>
    </div>

    <div class="card">
        <div class="card-header">
<<<<<<< HEAD
            <form method="GET" style="display:flex;gap:8px;">
                <select class="form-select" name="status" style="max-width:220px;">
                    <option value="">Semua Status</option>
                    <option value="waiting_verification" @selected($status === 'waiting_verification')>Waiting Verification</option>
                    <option value="verified" @selected($status === 'verified')>Verified</option>
                    <option value="rejected" @selected($status === 'rejected')>Rejected</option>
                </select>
                <button type="submit" class="btn btn-primary btn-sm">Filter</button>
=======
            <form method="GET" class="flex gap-2">
                <select class="form-select max-w-[220px]" name="status">
                    <option value="">{{ __('buyer.all_statuses') }}</option>
                    <option value="waiting_verification" @selected($status === 'waiting_verification')>{{ pt_status('waiting_verification') }}</option>
                    <option value="verified" @selected($status === 'verified')>{{ pt_status('verified') }}</option>
                    <option value="rejected" @selected($status === 'rejected')>{{ pt_status('rejected') }}</option>
                </select>
                <button type="submit" class="btn btn-primary btn-sm">{{ __('common.filter') }}</button>
>>>>>>> e97a005 (update penampilan)
            </form>
        </div>
        <div class="table-responsive">
            <table class="table">
<<<<<<< HEAD
                <thead><tr><th>No. Payment</th><th>Order</th><th>Buyer</th><th>Nominal</th><th>Bank Pengirim</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                    @forelse($payments as $pay)
                        <tr>
                            <td><strong>{{ $pay->payment_number }}</strong><div style="font-size:11px;color:var(--muted);">{{ $pay->payment_date->format('d M Y') }}</div></td>
                            <td>{{ $pay->order->order_number }}<div style="font-size:11px;color:var(--muted);">{{ $pay->order->exporter->business_name }}</div></td>
                            <td>{{ $pay->buyer->company_name ?? $pay->buyer->name }}</td>
                            <td><strong>{{ $pay->currency }} {{ number_format((float)$pay->amount, 2) }}</strong></td>
                            <td>{{ $pay->bank_name }}<div style="font-size:11px;color:var(--muted);">{{ $pay->account_name }}</div></td>
                            <td><x-status-badge :status="$pay->payment_status" /></td>
                            <td><a href="{{ route('admin.payments.show', $pay) }}" class="btn btn-primary btn-sm">Periksa Bukti</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" style="text-align:center;color:var(--muted);">Belum ada catatan pembayaran.</td></tr>
=======
                <thead><tr><th>{{ __('payment.number') }}</th><th>{{ __('order.number') }}</th><th>{{ __('common.role_buyer') }}</th><th>{{ __('payment.amount') }}</th><th>{{ __('payment.sender_bank') }}</th><th>{{ __('common.status') }}</th><th>{{ __('common.actions') }}</th></tr></thead>
                <tbody>
                    @forelse($payments as $pay)
                        <tr>
                            <td><strong class="font-mono-num">{{ $pay->payment_number }}</strong><div class="font-mono-num text-[11px] text-muted">{{ pt_date($pay->payment_date) }}</div></td>
                            <td><span class="font-mono-num">{{ $pay->order->order_number }}</span><div class="text-[11px] text-muted">{{ $pay->order->exporter->business_name }}</div></td>
                            <td>{{ $pay->buyer->company_name ?? $pay->buyer->name }}</td>
                            <td class="font-mono-num font-bold">{{ pt_money($pay->amount, $pay->currency) }}</td>
                            <td>{{ $pay->bank_name }}<div class="text-[11px] text-muted">{{ $pay->account_name }}</div></td>
                            <td><x-status-badge :status="$pay->payment_status" /></td>
                            <td><a href="{{ route('admin.payments.show', $pay) }}" class="btn btn-primary btn-sm">{{ __('common.verify') }}</a></td>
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
