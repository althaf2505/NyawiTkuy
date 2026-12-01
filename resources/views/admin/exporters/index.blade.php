@extends('layouts.dashboard', ['title' => 'Exporter Verification', 'breadcrumb' => 'Admin / Exporters'])

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Verifikasi Perusahaan Eksportir</h1>
            <p class="page-subtitle">Periksa profil perusahaan, nomor legalitas, dan dokumen izin ekspor sebelum menyetujui perusahaan.</p>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <form method="GET" style="display:flex;gap:8px;flex-wrap:wrap;width:100%;">
                <input class="form-input" style="max-width:260px;" type="search" name="q" value="{{ $search }}" placeholder="Cari perusahaan, NIB, negara...">
                <select class="form-select" style="max-width:190px;" name="status">
                    <option value="">Semua Status</option>
                    @foreach(['pending', 'approved', 'rejected', 'suspended'] as $st)
                        <option value="{{ $st }}" @selected($status === $st)>{{ ucfirst($st) }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-primary btn-sm">Filter</button>
            </form>
        </div>
        <div class="table-responsive">
            <table class="table">
                <thead><tr><th>Perusahaan</th><th>PIC</th><th>Legalitas</th><th>Produk / Dokumen</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                    @forelse($businesses as $biz)
                        <tr>
                            <td><strong>{{ $biz->business_name }}</strong><div style="font-size:11px;color:var(--muted);">{{ $biz->country }} · {{ $biz->business_type }}</div></td>
                            <td>{{ $biz->user->name }}<div style="font-size:11px;color:var(--muted);">{{ $biz->user->email }}</div></td>
                            <td>{{ $biz->legal_number ?? '-' }}</td>
                            <td>{{ $biz->products_count }} Produk · {{ $biz->documents_count }} Dokumen</td>
                            <td><x-status-badge :status="$biz->verification_status" /></td>
                            <td><a href="{{ route('admin.exporters.show', $biz) }}" class="btn btn-primary btn-sm">Periksa &amp; Verifikasi</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" style="text-align:center;color:var(--muted);">Tidak ada data eksportir.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($businesses->hasPages())
            <div class="pagination-wrap">{{ $businesses->links() }}</div>
        @endif
    </div>
@endsection
