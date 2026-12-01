@extends('layouts.dashboard', ['title' => 'My Inquiries', 'breadcrumb' => 'Buyer / My Inquiries'])

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">My Inquiries (RFQ)</h1>
            <p class="page-subtitle">Setiap Inquiry ditujukan secara terpisah kepada perusahaan eksportir pemilik produk pilihan Anda.</p>
        </div>
        <a href="{{ route('buyer.inquiries.create') }}" class="btn btn-primary">+ Buat Inquiry Baru</a>
    </div>

    <div class="card">
        <div class="card-header">
            <form method="GET" style="display:flex;gap:8px;flex-wrap:wrap;width:100%;">
                <input class="form-input" style="max-width:280px;" type="search" name="q" value="{{ $search }}" placeholder="Cari nomor RFQ, eksportir, produk...">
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
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($inquiries->hasPages())
            <div class="pagination-wrap">{{ $inquiries->links() }}</div>
        @endif
    </div>
@endsection
