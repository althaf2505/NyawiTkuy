@extends('layouts.dashboard', ['title' => 'Payment Verification', 'breadcrumb' => 'Admin / Payments'])

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Verifikasi Pembayaran Manual</h1>
            <p class="page-subtitle">Periksa bukti transfer bank Buyer dan verifikasi pembayaran agar Eksportir dapat memproses pengiriman.</p>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <form method="GET" style="display:flex;gap:8px;">
                <select class="form-select" name="status" style="max-width:220px;">
                    <option value="">Semua Status</option>
                    <option value="waiting_verification" @selected($status === 'waiting_verification')>Waiting Verification</option>
                    <option value="verified" @selected($status === 'verified')>Verified</option>
                    <option value="rejected" @selected($status === 'rejected')>Rejected</option>
                </select>
                <button type="submit" class="btn btn-primary btn-sm">Filter</button>
            </form>
        </div>
        <div class="table-responsive">
            <table class="table">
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
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($payments->hasPages())
            <div class="pagination-wrap">{{ $payments->links() }}</div>
        @endif
    </div>
@endsection
