<<<<<<< HEAD
<<<<<<< HEAD
@extends('layouts.dashboard', ['title' => 'Inquiries & Negotiations', 'breadcrumb' => 'Exporter / Inquiries'])
=======
@extends('layouts.dashboard', ['title' => $onlyNegotiations ? 'Quotations & Negotiations' : 'Inquiries', 'breadcrumb' => 'Exporter / ' . ($onlyNegotiations ? 'Quotations & Negotiations' : 'Inquiries')])
>>>>>>> 5b37df9 (Perbaikan)
=======
@extends('layouts.dashboard', ['title' => $onlyNegotiations ? __('nav.quotations_negotiations') : __('nav.inquiries'), 'breadcrumb' => __('common.role_exporter').' / '.($onlyNegotiations ? __('nav.quotations_negotiations') : __('nav.inquiries'))])
>>>>>>> e97a005 (update penampilan)

@section('content')
    <div class="page-header">
        <div>
<<<<<<< HEAD
<<<<<<< HEAD
            <h1 class="page-title">Permintaan RFQ &amp; Negosiasi Masuk</h1>
            <p class="page-subtitle">Hanya menampilkan Inquiry dari Buyer yang ditujukan langsung kepada {{ $business->business_name }}.</p>
=======
            <h1 class="page-title">{{ $onlyNegotiations ? 'Quotations & Negosiasi Harga' : 'Permintaan RFQ Masuk' }}</h1>
            <p class="page-subtitle">
                {{ $onlyNegotiations
                    ? 'Daftar inquiry yang sudah memiliki penawaran quotation atau sedang dalam tahap negosiasi harga.'
                    : 'Menampilkan seluruh Inquiry dari Buyer yang ditujukan langsung kepada ' . $business->business_name . '.' }}
            </p>
>>>>>>> 5b37df9 (Perbaikan)
=======
            <h1 class="page-title">{{ $onlyNegotiations ? __('nav.quotations_negotiations') : __('nav.inquiries') }}</h1>
            <p class="page-subtitle">{{ $business->business_name }}</p>
>>>>>>> e97a005 (update penampilan)
        </div>
    </div>

    <div class="card">
        <div class="card-header">
<<<<<<< HEAD
            <form method="GET" style="display:flex;gap:8px;flex-wrap:wrap;width:100%;">
<<<<<<< HEAD
=======
                @if($onlyNegotiations)<input type="hidden" name="negotiations" value="1">@endif
>>>>>>> 5b37df9 (Perbaikan)
                <input class="form-input" style="max-width:280px;" type="search" name="q" value="{{ $search }}" placeholder="Cari nomor RFQ, buyer, produk...">
                <select class="form-select" style="max-width:190px;" name="status">
                    <option value="">Semua Status</option>
                    @foreach(['pending', 'responded', 'negotiating', 'accepted', 'rejected', 'closed'] as $st)
                        <option value="{{ $st }}" @selected($status === $st)>{{ ucfirst($st) }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-primary btn-sm">Filter</button>
=======
            <form method="GET" class="flex gap-2 flex-wrap w-full">
                @if($onlyNegotiations)<input type="hidden" name="negotiations" value="1">@endif
                <input class="form-input max-w-[280px]" type="search" name="q" value="{{ $search }}" placeholder="{{ __('buyer.search_rfq_ph') }}">
                <select class="form-select max-w-[190px]" name="status">
                    <option value="">{{ __('buyer.all_statuses') }}</option>
                    @foreach(['pending', 'responded', 'negotiating', 'accepted', 'rejected', 'closed'] as $st)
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
                <thead><tr><th>No. Inquiry</th><th>Buyer</th><th>Produk</th><th>Volume</th><th>Tujuan</th><th>Penawaran Terakhir</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                    @forelse($inquiries as $inq)
                        <tr>
                            <td><strong>{{ $inq->inquiry_number }}</strong><div style="font-size:11px;color:var(--muted);">{{ $inq->created_at->format('d M Y') }}</div></td>
                            <td>{{ $inq->buyer->company_name ?? $inq->buyer->name }}<div style="font-size:11px;color:var(--muted);">{{ $inq->buyer->country }}</div></td>
                            <td>{{ $inq->product->name }}</td>
                            <td>{{ rtrim(rtrim(number_format((float)$inq->quantity, 2), '0'), '.') }} {{ $inq->unit }}</td>
                            <td>{{ $inq->destination_country }}</td>
                            <td>
                                @if($inq->latestNegotiation)
                                    v{{ $inq->latestNegotiation->version }} ({{ ucfirst($inq->latestNegotiation->sender_role) }})
                                    <div style="font-size:11px;color:var(--forest);font-weight:700;">{{ $inq->latestNegotiation->currency }} {{ number_format((float)$inq->latestNegotiation->proposed_price, 2) }}/{{ $inq->unit }}</div>
                                @else
                                    <span style="color:var(--muted);font-size:12px;">Belum ada quotation</span>
                                @endif
                            </td>
                            <td><x-status-badge :status="$inq->status" /></td>
<<<<<<< HEAD
                            <td><a href="{{ route('exporter.inquiries.show', $inq) }}" class="btn btn-secondary btn-sm">Kelola</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="8" style="text-align:center;color:var(--muted);">Belum ada inquiry masuk.</td></tr>
=======
                            <td>
                                <div style="display:flex;gap:6px;">
                                    <a href="{{ route('exporter.inquiries.show', $inq) }}" class="btn btn-secondary btn-sm">Kelola</a>
                                    @if($inq->order)
                                        <a href="{{ route('exporter.orders.show', $inq->order) }}" class="btn btn-primary btn-sm">Order</a>
=======
                <thead><tr><th>{{ __('rfq.number') }}</th><th>{{ __('common.role_buyer') }}</th><th>{{ __('rfq.product') }}</th><th>{{ __('rfq.quantity') }}</th><th>{{ __('buyer.destination') }}</th><th>{{ __('buyer.latest_quote') }}</th><th>{{ __('common.status') }}</th><th>{{ __('common.actions') }}</th></tr></thead>
                <tbody>
                    @forelse($inquiries as $inq)
                        <tr>
                            <td><strong class="font-mono-num">{{ $inq->inquiry_number }}</strong><div class="text-[11px] text-muted">{{ pt_date($inq->created_at) }}</div></td>
                            <td>{{ $inq->buyer->company_name ?? $inq->buyer->name }}<div class="text-[11px] text-muted">{{ $inq->buyer->country }}</div></td>
                            <td>{{ $inq->product->name }}</td>
                            <td class="font-mono-num">{{ pt_number($inq->quantity) }} {{ $inq->unit }}</td>
                            <td>{{ $inq->destination_country }}</td>
                            <td>
                                @if($inq->latestNegotiation)
                                    <span class="font-mono-num">v{{ $inq->latestNegotiation->version }} ({{ $inq->latestNegotiation->sender_role === 'exporter' ? __('common.role_exporter') : __('common.role_buyer') }})</span>
                                    <div class="font-mono-num text-[12px] text-primary-900 font-bold">{{ pt_money($inq->latestNegotiation->proposed_price, $inq->latestNegotiation->currency, $inq->unit) }}</div>
                                @else
                                    <span class="text-muted text-[12px]">{{ __('buyer.awaiting_reply') }}</span>
                                @endif
                            </td>
                            <td><x-status-badge :status="$inq->status" /></td>
                            <td>
                                <div class="flex gap-2">
                                    <a href="{{ route('exporter.inquiries.show', $inq) }}" class="btn btn-secondary btn-sm">{{ __('common.view') }}</a>
                                    @if($inq->order)
                                        <a href="{{ route('exporter.orders.show', $inq->order) }}" class="btn btn-primary btn-sm font-mono-num">{{ $inq->order->order_number }}</a>
>>>>>>> e97a005 (update penampilan)
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
<<<<<<< HEAD
                        <tr><td colspan="8" style="text-align:center;color:var(--muted);">Belum ada data ditemukan.</td></tr>
>>>>>>> 5b37df9 (Perbaikan)
=======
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
