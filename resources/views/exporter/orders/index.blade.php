@extends('layouts.dashboard', ['title' => 'Exporter Orders', 'breadcrumb' => 'Exporter / Orders'])

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Pesanan Ekspor Perusahaan</h1>
            <p class="page-subtitle">Pantau order yang terbentuk dari kesepakatan quotation, status verifikasi pembayaran, dan pemrosesan ekspor.</p>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <form method="GET" style="display:flex;gap:8px;">
                <select class="form-select" name="status" style="max-width:220px;">
                    <option value="">Semua Status Order</option>
                    @foreach(['pending_payment', 'payment_review', 'processing', 'shipped', 'completed', 'cancelled'] as $st)
                        <option value="{{ $st }}" @selected($status === $st)>{{ \Illuminate\Support\Str::headline($st) }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-primary btn-sm">Filter</button>
            </form>
        </div>
        <div class="table-responsive">
            <table class="table">
                <thead><tr><th>Order / Invoice</th><th>Buyer</th><th>Produk</th><th>Total Harga</th><th>Pembayaran</th><th>Status Order</th><th>Aksi</th></tr></thead>
                <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td><strong>{{ $order->order_number }}</strong><div style="font-size:11px;color:var(--muted);">{{ $order->invoice_number }}</div></td>
                            <td>{{ $order->buyer->company_name ?? $order->buyer->name }}<div style="font-size:11px;color:var(--muted);">{{ $order->destination_country }}</div></td>
                            <td>{{ $order->product->name }}<div style="font-size:11px;color:var(--muted);">{{ number_format((float)$order->quantity, 2) }} {{ $order->unit }}</div></td>
                            <td><strong>{{ $order->currency }} {{ number_format((float)$order->total_price, 2) }}</strong></td>
                            <td>
                                @php $latestPay = $order->payments->first(); @endphp
                                @if($latestPay)
                                    <x-status-badge :status="$latestPay->payment_status" />
                                @else
                                    <span style="font-size:12px;color:var(--muted);">Belum upload</span>
                                @endif
                            </td>
                            <td><x-status-badge :status="$order->status" /></td>
                            <td><a href="{{ route('exporter.orders.show', $order) }}" class="btn btn-secondary btn-sm">Detail</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" style="text-align:center;color:var(--muted);">Belum ada pesanan ekspor.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($orders->hasPages())
            <div class="pagination-wrap">{{ $orders->links() }}</div>
        @endif
    </div>
@endsection
