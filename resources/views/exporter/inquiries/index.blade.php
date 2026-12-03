<<<<<<< HEAD
@extends('layouts.dashboard', ['title' => 'Inquiries & Negotiations', 'breadcrumb' => 'Exporter / Inquiries'])
=======
@extends('layouts.dashboard', ['title' => $onlyNegotiations ? 'Quotations & Negotiations' : 'Inquiries', 'breadcrumb' => 'Exporter / ' . ($onlyNegotiations ? 'Quotations & Negotiations' : 'Inquiries')])
>>>>>>> 5b37df9 (Perbaikan)

@section('content')
    <div class="page-header">
        <div>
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
        </div>
    </div>

    <div class="card">
        <div class="card-header">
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
            </form>
        </div>
        <div class="table-responsive">
            <table class="table">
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
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" style="text-align:center;color:var(--muted);">Belum ada data ditemukan.</td></tr>
>>>>>>> 5b37df9 (Perbaikan)
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($inquiries->hasPages())
            <div class="pagination-wrap">{{ $inquiries->links() }}</div>
        @endif
    </div>
@endsection
