@extends('layouts.dashboard', ['title' => 'My Payments', 'breadcrumb' => 'Buyer / Payments'])

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Riwayat Pembayaran Saya</h1>
            <p class="page-subtitle">Daftar seluruh bukti transfer manual dan status verifikasi Admin.</p>
        </div>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table">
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
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($payments->hasPages())
            <div class="pagination-wrap">{{ $payments->links() }}</div>
        @endif
    </div>
@endsection
