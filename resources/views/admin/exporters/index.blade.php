<<<<<<< HEAD
@extends('layouts.dashboard', ['title' => 'Exporter Verification', 'breadcrumb' => 'Admin / Exporters'])
=======
@extends('layouts.dashboard', ['title' => __('nav.exporter_verification'), 'breadcrumb' => __('common.role_admin').' / '.__('nav.exporters')])
>>>>>>> e97a005 (update penampilan)

@section('content')
    <div class="page-header">
        <div>
<<<<<<< HEAD
            <h1 class="page-title">Verifikasi Perusahaan Eksportir</h1>
            <p class="page-subtitle">Periksa profil perusahaan, nomor legalitas, dan dokumen izin ekspor sebelum menyetujui perusahaan.</p>
=======
            <h1 class="page-title">{{ __('nav.exporter_verification') }}</h1>
            <p class="page-subtitle">{{ __('admin.dashboard_subtitle') }}</p>
>>>>>>> e97a005 (update penampilan)
        </div>
    </div>

    <div class="card">
        <div class="card-header">
<<<<<<< HEAD
            <form method="GET" style="display:flex;gap:8px;flex-wrap:wrap;width:100%;">
                <input class="form-input" style="max-width:260px;" type="search" name="q" value="{{ $search }}" placeholder="Cari perusahaan, NIB, negara...">
                <select class="form-select" style="max-width:190px;" name="status">
                    <option value="">Semua Status</option>
                    @foreach(['pending', 'approved', 'rejected', 'suspended'] as $st)
                        <option value="{{ $st }}" @selected($status === $st)>{{ ucfirst($st) }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-primary btn-sm">Filter</button>
=======
            <form method="GET" class="flex gap-2 flex-wrap w-full">
                <input class="form-input max-w-[260px]" type="search" name="q" value="{{ $search }}" placeholder="{{ __('exporter.search_placeholder') }}">
                <select class="form-select max-w-[190px]" name="status">
                    <option value="">{{ __('buyer.all_statuses') }}</option>
                    @foreach(['pending', 'approved', 'rejected', 'suspended'] as $st)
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
=======
                <thead><tr><th>{{ __('product.exporter_company') }}</th><th>PIC</th><th>{{ __('exporter.legal_number') }}</th><th>{{ __('nav.products') }} / {{ __('nav.documents') }}</th><th>{{ __('common.status') }}</th><th>{{ __('common.actions') }}</th></tr></thead>
                <tbody>
                    @forelse($businesses as $biz)
                        <tr>
                            <td><strong>{{ $biz->business_name }}</strong><div class="text-[11px] text-muted">{{ $biz->country }} · {{ $biz->business_type }}</div></td>
                            <td>{{ $biz->user->name }}<div class="text-[11px] text-muted">{{ $biz->user->email }}</div></td>
                            <td class="font-mono-num">{{ $biz->legal_number ?? '-' }}</td>
                            <td class="font-mono-num">{{ __('common.products_count', ['count' => pt_number($biz->products_count)]) }} · {{ pt_number($biz->documents_count) }} {{ __('nav.documents') }}</td>
                            <td><x-status-badge :status="$biz->verification_status" /></td>
                            <td><a href="{{ route('admin.exporters.show', $biz) }}" class="btn btn-primary btn-sm">{{ __('common.verify') }}</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted">{{ __('common.no_records') }}</td></tr>
>>>>>>> e97a005 (update penampilan)
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($businesses->hasPages())
            <div class="pagination-wrap">{{ $businesses->links() }}</div>
        @endif
    </div>
@endsection
