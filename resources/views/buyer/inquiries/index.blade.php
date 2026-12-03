<<<<<<< HEAD
@extends('layouts.dashboard', ['title' => 'My Inquiries', 'breadcrumb' => 'Buyer / My Inquiries'])
=======
@extends('layouts.dashboard', ['title' => __('nav.my_inquiries'), 'breadcrumb' => __('common.role_buyer').' / '.__('nav.my_inquiries')])
>>>>>>> e97a005 (update penampilan)

@section('content')
    <div class="page-header">
        <div>
<<<<<<< HEAD
            <h1 class="page-title">My Inquiries (RFQ)</h1>
            <p class="page-subtitle">Setiap Inquiry ditujukan secara terpisah kepada perusahaan eksportir pemilik produk pilihan Anda.</p>
        </div>
        <a href="{{ route('buyer.inquiries.create') }}" class="btn btn-primary">+ Buat Inquiry Baru</a>
=======
            <h1 class="page-title">{{ __('nav.my_inquiries') }}</h1>
            <p class="page-subtitle">{{ __('rfq.create_subtitle') }}</p>
        </div>
        <a href="{{ route('buyer.inquiries.create') }}" class="btn btn-primary">{{ __('buyer.new_rfq') }}</a>
>>>>>>> e97a005 (update penampilan)
    </div>

    <div class="card">
        <div class="card-header">
<<<<<<< HEAD
            <form method="GET" style="display:flex;gap:8px;flex-wrap:wrap;width:100%;">
                <input class="form-input" style="max-width:280px;" type="search" name="q" value="{{ $search }}" placeholder="Cari nomor RFQ, eksportir, produk...">
                <select class="form-select" style="max-width:190px;" name="status">
                    <option value="">Semua Status</option>
                    @foreach(['pending', 'responded', 'negotiating', 'accepted', 'rejected', 'closed'] as $st)
                        <option value="{{ $st }}" @selected($status === $st)>{{ ucfirst($st) }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-primary btn-sm">Filter</button>
=======
            <form method="GET" class="flex gap-2 flex-wrap w-full">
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
                <thead><tr><th>No. Inquiry</th><th>Eksportir</th><th>Produk</th><th>Volume</th><th>Quotation Terbaru</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                    @forelse($inquiries as $inq)
                        <tr>
                            <td><strong>{{ $inq->inquiry_number }}</strong><div style="font-size:11px;color:var(--muted);">{{ $inq->created_at->format('d M Y') }}</div></td>
                            <td>{{ $inq->exporter->business_name }}</td>
                            <td>{{ $inq->product->name }}</td>
                            <td>{{ rtrim(rtrim(number_format((float)$inq->quantity, 2), '0'), '.') }} {{ $inq->unit }}</td>
                            <td>
                                @if($inq->latestNegotiation)
                                    <strong>{{ $inq->latestNegotiation->currency }} {{ number_format((float)$inq->latestNegotiation->proposed_price, 2) }}/{{ $inq->unit }}</strong>
                                    <div style="font-size:11px;color:var(--muted);">v{{ $inq->latestNegotiation->version }} ({{ ucfirst($inq->latestNegotiation->sender_role) }})</div>
                                @else
                                    <span style="font-size:12px;color:var(--muted);">Menunggu balasan</span>
                                @endif
                            </td>
                            <td><x-status-badge :status="$inq->status" /></td>
                            <td><a href="{{ route('buyer.inquiries.show', $inq) }}" class="btn btn-secondary btn-sm">Detail</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" style="text-align:center;color:var(--muted);">Anda belum mengirim inquiry.</td></tr>
=======
                <thead><tr><th>{{ __('rfq.number') }}</th><th>{{ __('nav.exporters') }}</th><th>{{ __('rfq.product') }}</th><th>{{ __('rfq.quantity') }}</th><th>{{ __('buyer.latest_quote') }}</th><th>{{ __('common.status') }}</th><th>{{ __('common.actions') }}</th></tr></thead>
                <tbody>
                    @forelse($inquiries as $inq)
                        <tr>
                            <td><strong class="font-mono-num">{{ $inq->inquiry_number }}</strong><div class="text-[11px] text-muted">{{ pt_date($inq->created_at) }}</div></td>
                            <td>{{ $inq->exporter->business_name }}</td>
                            <td>{{ $inq->product->name }}</td>
                            <td class="font-mono-num">{{ pt_number($inq->quantity) }} {{ $inq->unit }}</td>
                            <td>
                                @if($inq->latestNegotiation)
                                    <strong class="font-mono-num">{{ pt_money($inq->latestNegotiation->proposed_price, $inq->latestNegotiation->currency, $inq->unit) }}</strong>
                                    <div class="text-[11px] text-muted">v{{ $inq->latestNegotiation->version }} ({{ $inq->latestNegotiation->sender_role === 'exporter' ? __('common.role_exporter') : __('common.role_buyer') }})</div>
                                @else
                                    <span class="text-[12px] text-muted">{{ __('buyer.awaiting_reply') }}</span>
                                @endif
                            </td>
                            <td><x-status-badge :status="$inq->status" /></td>
                            <td><a href="{{ route('buyer.inquiries.show', $inq) }}" class="btn btn-secondary btn-sm">{{ __('common.detail') }}</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted">{{ __('common.no_records') }}</td></tr>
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
