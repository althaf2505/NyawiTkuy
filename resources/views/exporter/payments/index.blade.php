@extends('layouts.dashboard', ['title' => 'Payments Overview', 'breadcrumb' => 'Exporter / Payments'])

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Status Pembayaran Pesanan</h1>
            <p class="page-subtitle">Tampilan baca-saja (read-only) atas status verifikasi transfer manual Buyer. Verifikasi pembayaran dilakukan oleh Admin PalmTrade.</p>
        </div>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table">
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
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($payments->hasPages())
            <div class="pagination-wrap">{{ $payments->links() }}</div>
        @endif
    </div>
@endsection
