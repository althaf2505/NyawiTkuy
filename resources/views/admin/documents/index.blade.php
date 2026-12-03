<<<<<<< HEAD
@extends('layouts.dashboard', ['title' => 'Document Verification', 'breadcrumb' => 'Admin / Documents'])
=======
@extends('layouts.dashboard', ['title' => __('nav.document_verification'), 'breadcrumb' => __('common.role_admin').' / '.__('nav.documents')])
>>>>>>> e97a005 (update penampilan)

@section('content')
    <div class="page-header">
        <div>
<<<<<<< HEAD
            <h1 class="page-title">Verifikasi Dokumen Perusahaan &amp; Produk</h1>
            <p class="page-subtitle">Periksa dokumen legalitas eksportir dan sertifikasi produk sebelum menyetujui publikasinya.</p>
=======
            <h1 class="page-title">{{ __('nav.document_verification') }}</h1>
            <p class="page-subtitle">{{ __('admin.dashboard_subtitle') }}</p>
>>>>>>> e97a005 (update penampilan)
        </div>
    </div>

    <div class="card">
        <div class="card-header">
<<<<<<< HEAD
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
=======
            <form method="GET" class="flex gap-2 flex-wrap">
                <select class="form-select max-w-[180px]" name="status">
                    <option value="">{{ __('buyer.all_statuses') }}</option>
                    <option value="pending" @selected($status === 'pending')>{{ pt_status('pending') }}</option>
                    <option value="approved" @selected($status === 'approved')>{{ pt_status('approved') }}</option>
                    <option value="rejected" @selected($status === 'rejected')>{{ pt_status('rejected') }}</option>
                </select>
                <select class="form-select max-w-[180px]" name="scope">
                    <option value="">{{ __('common.all') }}</option>
                    <option value="business" @selected($scope === 'business')>{{ __('nav.exporters') }}</option>
                    <option value="product" @selected($scope === 'product')>{{ __('nav.products') }}</option>
                </select>
                <button type="submit" class="btn btn-primary btn-sm">{{ __('common.filter') }}</button>
>>>>>>> e97a005 (update penampilan)
            </form>
        </div>
        <div class="table-responsive">
            <table class="table">
<<<<<<< HEAD
                <thead><tr><th>Dokumen</th><th>Pemilik</th><th>Status</th><th>Aksi</th></tr></thead>
=======
                <thead><tr><th>{{ __('nav.documents') }}</th><th>{{ __('nav.exporters') }} / {{ __('rfq.product') }}</th><th>{{ __('common.status') }}</th><th>{{ __('common.actions') }}</th></tr></thead>
>>>>>>> e97a005 (update penampilan)
                <tbody>
                    @forelse($documents as $doc)
                        <tr>
                            <td>
                                <strong>{{ $doc->title }}</strong>
<<<<<<< HEAD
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
=======
                                <div class="text-[12px] text-muted">{{ $doc->document_type }} {{ $doc->is_public ? '· '.__('exporter.doc_public_badge') : '' }}</div>
                            </td>
                            <td>
                                @if($doc->product)
                                    <a href="{{ route('admin.products.show', $doc->product) }}" class="text-primary-700 font-semibold hover:underline">{{ $doc->product->name }}</a>
                                    <div class="text-[12px] text-muted">{{ $doc->product->exporter->business_name }}</div>
                                @elseif($doc->business)
                                    <a href="{{ route('admin.exporters.show', $doc->business) }}" class="text-primary-700 font-semibold hover:underline">{{ $doc->business->business_name }}</a>
>>>>>>> e97a005 (update penampilan)
                                @endif
                            </td>
                            <td><x-status-badge :status="$doc->verification_status" /></td>
                            <td>
<<<<<<< HEAD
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
=======
                                <div class="flex gap-2 flex-wrap items-center">
                                    <a href="{{ route('admin.documents.download', $doc) }}" class="btn btn-secondary btn-sm">{{ __('common.download') }}</a>
                                    @if($doc->verification_status === 'pending')
                                        <form method="POST" action="{{ route('admin.documents.verify', $doc) }}" class="flex gap-2 items-center">
                                            @csrf
                                            <input type="hidden" name="action" value="approve">
                                            <label class="text-[12px] flex gap-1.5 items-center cursor-pointer">
                                                <input type="checkbox" name="is_public" value="1" @checked($doc->is_public) class="w-4 h-4 accent-primary-700"> {{ __('exporter.doc_public_badge') }}
                                            </label>
                                            <button type="submit" class="btn btn-primary btn-sm">{{ __('common.approve') }}</button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.documents.verify', $doc) }}" class="flex gap-1.5">
                                            @csrf
                                            <input type="hidden" name="action" value="reject">
                                            <input class="form-input !min-h-[34px] !py-1 !text-[12px] !w-36" name="rejection_reason" placeholder="{{ __('payment.rejection_reason') }}" required>
                                            <button type="submit" class="btn btn-danger btn-sm">{{ __('common.reject') }}</button>
>>>>>>> e97a005 (update penampilan)
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
<<<<<<< HEAD
                        <tr><td colspan="4" style="text-align:center;color:var(--muted);">Belum ada dokumen.</td></tr>
=======
                        <tr><td colspan="4" class="text-center text-muted">{{ __('common.no_records') }}</td></tr>
>>>>>>> e97a005 (update penampilan)
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($documents->hasPages())
            <div class="pagination-wrap">{{ $documents->links() }}</div>
        @endif
    </div>
@endsection
