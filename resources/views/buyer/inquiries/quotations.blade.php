@extends('layouts.dashboard', ['title' => 'Quotations', 'breadcrumb' => 'Buyer / Quotations'])

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Quotations &amp; Penawaran Harga</h1>
            <p class="page-subtitle">Daftar penawaran resmi dari eksportir yang siap Anda setujui, tolak, atau negosiasikan.</p>
        </div>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table">
                <thead><tr><th>No. Inquiry</th><th>Eksportir</th><th>Produk</th><th>Harga Penawaran</th><th>Total</th><th>Validitas</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                    @forelse($inquiries as $inq)
                        @php $neg = $inq->latestNegotiation; @endphp
                        <tr>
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
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($inquiries->hasPages())
            <div class="pagination-wrap">{{ $inquiries->links() }}</div>
        @endif
    </div>
@endsection
