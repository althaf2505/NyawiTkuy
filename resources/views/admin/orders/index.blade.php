@extends('layouts.dashboard', ['title' => 'Order Management', 'breadcrumb' => 'Admin / Orders'])

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Monitoring Seluruh Pesanan</h1>
            <p class="page-subtitle">Pantau transaksi antara Buyer dan Eksportir di seluruh platform PalmTrade.</p>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <form method="GET" style="display:flex;gap:8px;flex-wrap:wrap;width:100%;">
                <input class="form-input" style="max-width:260px;" type="search" name="q" value="{{ $search }}" placeholder="Cari Order, Invoice, Buyer, Eksportir...">
                <select class="form-select" style="max-width:200px;" name="status">
                    <option value="">Semua Status</option>
                    @foreach(['pending_payment', 'payment_review', 'processing', 'shipped', 'completed', 'cancelled'] as $st)
                        <option value="{{ $st }}" @selected($status === $st)>{{ \Illuminate\Support\Str::headline($st) }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-primary btn-sm">Filter</button>
            </form>
        </div>
        <div class="table-responsive">
            <table class="table">
                <thead><tr><th>Order / Invoice</th><th>Buyer</th><th>Eksportir</th><th>Produk</th><th>Total Nilai</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td><strong>{{ $order->order_number }}</strong><div style="font-size:11px;color:var(--muted);">{{ $order->invoice_number }}</div></td>
                            <td>{{ $order->buyer->company_name ?? $order->buyer->name }}</td>
                            <td>{{ $order->exporter->business_name }}</td>
                            <td>{{ $order->product->name }}</td>
                            <td><strong>{{ $order->currency }} {{ number_format((float)$order->total_price, 2) }}</strong></td>
                            <td><x-status-badge :status="$order->status" /></td>
                            <td><a href="{{ route('admin.orders.show', $order) }}" class="btn btn-secondary btn-sm">Detail</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" style="text-align:center;color:var(--muted);">Belum ada pesanan tercatat.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($orders->hasPages())
            <div class="pagination-wrap">{{ $orders->links() }}</div>
        @endif
    </div>
@endsection
