<<<<<<< HEAD
@extends('layouts.dashboard', ['title' => 'Quotations', 'breadcrumb' => 'Buyer / Quotations'])
=======
@extends('layouts.dashboard', ['title' => __('nav.quotations'), 'breadcrumb' => __('common.role_buyer').' / '.__('nav.quotations')])
>>>>>>> e97a005 (update penampilan)

@section('content')
    <div class="page-header">
        <div>
<<<<<<< HEAD
            <h1 class="page-title">Quotations &amp; Penawaran Harga</h1>
            <p class="page-subtitle">Daftar penawaran resmi dari eksportir yang siap Anda setujui, tolak, atau negosiasikan.</p>
=======
            <h1 class="page-title">{{ __('nav.quotations') }}</h1>
            <p class="page-subtitle">{{ __('buyer.quotations_subtitle') }}</p>
>>>>>>> e97a005 (update penampilan)
        </div>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table">
<<<<<<< HEAD
                <thead><tr><th>No. Inquiry</th><th>Eksportir</th><th>Produk</th><th>Harga Penawaran</th><th>Total</th><th>Validitas</th><th>Status</th><th>Aksi</th></tr></thead>
=======
                <thead><tr><th>{{ __('rfq.number') }}</th><th>{{ __('nav.exporters') }}</th><th>{{ __('rfq.product') }}</th><th>{{ __('rfq.proposed_price') }}</th><th>{{ __('order.total_price') }}</th><th>{{ __('rfq.valid_until') }}</th><th>{{ __('common.status') }}</th><th>{{ __('common.actions') }}</th></tr></thead>
>>>>>>> e97a005 (update penampilan)
                <tbody>
                    @forelse($inquiries as $inq)
                        @php $neg = $inq->latestNegotiation; @endphp
                        <tr>
<<<<<<< HEAD
                            <td><strong>{{ $inq->inquiry_number }}</strong></td>
                            <td>{{ $inq->exporter->business_name }}</td>
                            <td>{{ $inq->product->name }}</td>
                            <td>{{ $neg->currency }} {{ number_format((float)$neg->proposed_price, 2) }} / {{ $inq->unit }}</td>
                            <td><strong>{{ $neg->currency }} {{ number_format((float)$neg->total_amount, 2) }}</strong></td>
                            <td>{{ $neg->valid_until?->format('d M Y') ?? '-' }}</td>
                            <td><x-status-badge :status="$neg->status" /></td>
<<<<<<< HEAD
                            <td><a href="{{ route('buyer.inquiries.show', $inq) }}" class="btn btn-primary btn-sm">Tinjau &amp; Negosiasi</a></td>
=======
                            <td>
                                <div style="display:flex;gap:6px;">
                                    <a href="{{ route('buyer.inquiries.show', $inq) }}" class="btn btn-primary btn-sm">Tinjau &amp; Negosiasi</a>
                                    @if($inq->order)
                                        <a href="{{ route('buyer.orders.show', $inq->order) }}" class="btn btn-secondary btn-sm">{{ $inq->order->order_number }}</a>
                                    @endif
                                </div>
                            </td>
>>>>>>> 5b37df9 (Perbaikan)
                        </tr>
                    @empty
                        <tr><td colspan="8" style="text-align:center;color:var(--muted);">Belum ada quotation masuk dari eksportir.</td></tr>
=======
                            <td><strong class="font-mono-num">{{ $inq->inquiry_number }}</strong></td>
                            <td>{{ $inq->exporter->business_name }}</td>
                            <td>{{ $inq->product->name }}</td>
                            <td class="font-mono-num">{{ pt_money($neg->proposed_price, $neg->currency, $inq->unit) }}</td>
                            <td class="font-mono-num font-bold">{{ pt_money($neg->total_amount, $neg->currency) }}</td>
                            <td class="font-mono-num">{{ $neg->valid_until ? pt_date($neg->valid_until) : '-' }}</td>
                            <td><x-status-badge :status="$neg->status" /></td>
                            <td>
                                <div class="flex gap-2">
                                    <a href="{{ route('buyer.inquiries.show', $inq) }}" class="btn btn-primary btn-sm">{{ __('buyer.review_negotiate') }}</a>
                                    @if($inq->order)
                                        <a href="{{ route('buyer.orders.show', $inq->order) }}" class="btn btn-secondary btn-sm font-mono-num">{{ $inq->order->order_number }}</a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center text-muted">{{ __('common.no_records') }}</td></tr>
>>>>>>> e97a005 (update penampilan)
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($inquiries->hasPages())
            <div class="pagination-wrap">{{ $inquiries->links() }}</div>
        @endif
    </div>
@endsection
