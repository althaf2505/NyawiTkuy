@extends('layouts.dashboard', ['title' => 'Document Verification', 'breadcrumb' => 'Admin / Documents'])

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Verifikasi Dokumen Perusahaan &amp; Produk</h1>
            <p class="page-subtitle">Periksa dokumen legalitas eksportir dan sertifikasi produk sebelum menyetujui publikasinya.</p>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <form method="GET" style="display:flex;gap:8px;flex-wrap:wrap;">
                <select class="form-select" name="status" style="max-width:180px;">
                    <option value="">Semua Status</option>
                    <option value="pending" @selected($status === 'pending')>Pending</option>
                    <option value="approved" @selected($status === 'approved')>Approved</option>
                    <option value="rejected" @selected($status === 'rejected')>Rejected</option>
                </select>
                <select class="form-select" name="scope" style="max-width:180px;">
                    <option value="">Semua Tipe</option>
                    <option value="business" @selected($scope === 'business')>Dokumen Perusahaan</option>
                    <option value="product" @selected($scope === 'product')>Dokumen Produk</option>
                </select>
                <button type="submit" class="btn btn-primary btn-sm">Filter</button>
            </form>
        </div>
        <div class="table-responsive">
            <table class="table">
                <thead><tr><th>Dokumen</th><th>Pemilik</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                    @forelse($documents as $doc)
                        <tr>
                            <td>
                                <strong>{{ $doc->title }}</strong>
<<<<<<< HEAD
                                <div style="font-size:11px;color:var(--muted);">{{ $doc->document_type }} {{ $doc->is_public ? '· Publik' : '' }}</div>
                            </td>
                            <td>
                                @if($doc->product)
                                    Produk: {{ $doc->product->name }}<div style="font-size:11px;color:var(--muted);">{{ $doc->product->exporter->business_name }}</div>
                                @else
                                    Perusahaan: {{ $doc->business?->business_name }}
=======
                                <div style="font-size:11px;color:var(--muted);">{{ $doc->document_type }} {{ $doc->is_public ? '· Publik' : '· Privat' }}</div>
                            </td>
                            <td>
                                @if($doc->product)
                                    Produk: <a href="{{ route('admin.products.show', $doc->product) }}" style="color:var(--green);font-weight:700;">{{ $doc->product->name }}</a>
                                    <div style="font-size:11px;color:var(--muted);">{{ $doc->product->exporter->business_name }}</div>
                                @elseif($doc->business)
                                    Perusahaan: <a href="{{ route('admin.exporters.show', $doc->business) }}" style="color:var(--green);font-weight:700;">{{ $doc->business->business_name }}</a>
>>>>>>> 5b37df9 (Perbaikan)
                                @endif
                            </td>
                            <td><x-status-badge :status="$doc->verification_status" /></td>
                            <td>
                                <div style="display:flex;gap:6px;flex-wrap:wrap;align-items:center;">
                                    <a href="{{ route('admin.documents.download', $doc) }}" class="btn btn-secondary btn-sm">Unduh</a>
                                    @if($doc->verification_status === 'pending')
<<<<<<< HEAD
                                        <form method="POST" action="{{ route('admin.documents.verify', $doc) }}">
                                            @csrf
                                            <input type="hidden" name="action" value="approve">
                                            <input type="hidden" name="is_public" value="{{ $doc->is_public ? 1 : 0 }}">
=======
                                        <form method="POST" action="{{ route('admin.documents.verify', $doc) }}" style="display:flex;gap:6px;align-items:center;">
                                            @csrf
                                            <input type="hidden" name="action" value="approve">
                                            <label style="font-size:11px;display:flex;gap:4px;align-items:center;">
                                                <input type="checkbox" name="is_public" value="1" @checked($doc->is_public)> Publik
                                            </label>
>>>>>>> 5b37df9 (Perbaikan)
                                            <button type="submit" class="btn btn-primary btn-sm">Setujui</button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.documents.verify', $doc) }}" style="display:flex;gap:4px;">
                                            @csrf
                                            <input type="hidden" name="action" value="reject">
                                            <input class="form-input" style="padding:4px 8px;font-size:11px;width:140px;" name="rejection_reason" placeholder="Alasan tolak..." required>
                                            <button type="submit" class="btn btn-danger btn-sm">Tolak</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" style="text-align:center;color:var(--muted);">Belum ada dokumen.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($documents->hasPages())
            <div class="pagination-wrap">{{ $documents->links() }}</div>
        @endif
    </div>
@endsection
