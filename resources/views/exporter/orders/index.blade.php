<<<<<<< HEAD
@extends('layouts.dashboard', ['title' => 'Exporter Orders', 'breadcrumb' => 'Exporter / Orders'])
=======
@extends('layouts.dashboard', ['title' => __('nav.orders'), 'breadcrumb' => __('common.role_exporter').' / '.__('nav.orders')])
>>>>>>> e97a005 (update penampilan)

@section('content')
    <div class="page-header">
        <div>
<<<<<<< HEAD
            <h1 class="page-title">Pesanan Ekspor Perusahaan</h1>
            <p class="page-subtitle">Pantau order yang terbentuk dari kesepakatan quotation, status verifikasi pembayaran, dan pemrosesan ekspor.</p>
=======
            <h1 class="page-title">{{ __('order.title') }}</h1>
            <p class="page-subtitle">{{ $business->business_name }}</p>
>>>>>>> e97a005 (update penampilan)
        </div>
    </div>

    <div class="card">
        <div class="card-header">
<<<<<<< HEAD
            <form method="GET" style="display:flex;gap:8px;">
                <select class="form-select" name="status" style="max-width:220px;">
                    <option value="">Semua Status Order</option>
                    @foreach(['pending_payment', 'payment_review', 'processing', 'shipped', 'completed', 'cancelled'] as $st)
                        <option value="{{ $st }}" @selected($status === $st)>{{ \Illuminate\Support\Str::headline($st) }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-primary btn-sm">Filter</button>
=======
            <form method="GET" class="flex gap-2">
                <select class="form-select max-w-[220px]" name="status">
                    <option value="">{{ __('buyer.all_statuses') }}</option>
                    @foreach(['pending_payment', 'payment_review', 'processing', 'shipped', 'completed', 'cancelled'] as $st)
                        <option value="{{ $st }}" @selected($status === $st)>{{ pt_status($st) }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-primary btn-sm">{{ __('common.filter') }}</button>
>>>>>>> e97a005 (update penampilan)
            </form>
        </div>
        <div class="table-responsive">
            <table class="table">
<<<<<<< HEAD
                <thead><tr><th>Order / Invoice</th><th>Buyer</th><th>Produk</th><th>Total Harga</th><th>Pembayaran</th><th>Status Order</th><th>Aksi</th></tr></thead>
                <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td><strong>{{ $order->order_number }}</strong><div style="font-size:11px;color:var(--muted);">{{ $order->invoice_number }}</div></td>
                            <td>{{ $order->buyer->company_name ?? $order->buyer->name }}<div style="font-size:11px;color:var(--muted);">{{ $order->destination_country }}</div></td>
                            <td>{{ $order->product->name }}<div style="font-size:11px;color:var(--muted);">{{ number_format((float)$order->quantity, 2) }} {{ $order->unit }}</div></td>
                            <td><strong>{{ $order->currency }} {{ number_format((float)$order->total_price, 2) }}</strong></td>
=======
                <thead><tr><th>{{ __('order.number') }}</th><th>{{ __('common.role_buyer') }}</th><th>{{ __('rfq.product') }}</th><th>{{ __('order.total_price') }}</th><th>{{ __('nav.payments') }}</th><th>{{ __('common.status') }}</th><th>{{ __('common.actions') }}</th></tr></thead>
                <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td><strong class="font-mono-num">{{ $order->order_number }}</strong><div class="font-mono-num text-[11px] text-muted">{{ $order->invoice_number }}</div></td>
                            <td>{{ $order->buyer->company_name ?? $order->buyer->name }}<div class="text-[11px] text-muted">{{ $order->destination_country }}</div></td>
                            <td>{{ $order->product->name }}<div class="font-mono-num text-[11px] text-muted">{{ pt_number($order->quantity) }} {{ $order->unit }}</div></td>
                            <td class="font-mono-num font-bold">{{ pt_money($order->total_price, $order->currency) }}</td>
>>>>>>> e97a005 (update penampilan)
                            <td>
                                @php $latestPay = $order->payments->first(); @endphp
                                @if($latestPay)
                                    <x-status-badge :status="$latestPay->payment_status" />
                                @else
<<<<<<< HEAD
                                    <span style="font-size:12px;color:var(--muted);">Belum upload</span>
                                @endif
                            </td>
                            <td><x-status-badge :status="$order->status" /></td>
                            <td><a href="{{ route('exporter.orders.show', $order) }}" class="btn btn-secondary btn-sm">Detail</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" style="text-align:center;color:var(--muted);">Belum ada pesanan ekspor.</td></tr>
=======
                                    <span class="text-[12px] text-muted">{{ __('common.none') }}</span>
                                @endif
                            </td>
                            <td><x-status-badge :status="$order->status" /></td>
                            <td><a href="{{ route('exporter.orders.show', $order) }}" class="btn btn-secondary btn-sm">{{ __('common.detail') }}</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted">{{ __('common.no_records') }}</td></tr>
>>>>>>> e97a005 (update penampilan)
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($orders->hasPages())
            <div class="pagination-wrap">{{ $orders->links() }}</div>
        @endif
    </div>
@endsection
