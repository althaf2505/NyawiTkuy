<<<<<<< HEAD
@extends('layouts.dashboard', ['title' => 'Product Moderation', 'breadcrumb' => 'Admin / Products'])
=======
@extends('layouts.dashboard', ['title' => __('nav.product_management'), 'breadcrumb' => __('common.role_admin').' / '.__('nav.products')])
>>>>>>> e97a005 (update penampilan)

@section('content')
    <div class="page-header">
        <div>
<<<<<<< HEAD
            <h1 class="page-title">Moderasi &amp; Persetujuan Produk</h1>
            <p class="page-subtitle">Periksa produk dan dokumen mutu yang diajukan oleh eksportir sebelum tampil di katalog utama.</p>
=======
            <h1 class="page-title">{{ __('nav.product_management') }}</h1>
            <p class="page-subtitle">{{ __('admin.dashboard_subtitle') }}</p>
>>>>>>> e97a005 (update penampilan)
        </div>
    </div>

    <div class="card">
        <div class="card-header">
<<<<<<< HEAD
            <form method="GET" style="display:flex;gap:8px;flex-wrap:wrap;width:100%;">
<<<<<<< HEAD
                <input class="form-input" style="max-width:260px;" type="search" name="q" value="{{ $search }}" placeholder="Cari produk, SKU, eksportir...">
                <select class="form-select" style="max-width:190px;" name="verification">
                    <option value="">Semua Status</option>
=======
                <input class="form-input" style="max-width:240px;" type="search" name="q" value="{{ $search }}" placeholder="Cari produk, SKU, eksportir...">
                <select class="form-select" style="max-width:190px;" name="category_id">
                    <option value="">Semua Kategori</option>
=======
            <form method="GET" class="flex gap-2 flex-wrap w-full">
                <input class="form-input max-w-[240px]" type="search" name="q" value="{{ $search }}" placeholder="{{ __('product.search_placeholder') }}">
                <select class="form-select max-w-[190px]" name="category_id">
                    <option value="">{{ __('product.all_categories') }}</option>
>>>>>>> e97a005 (update penampilan)
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" @selected((string)$categoryId === (string)$cat->id)>{{ $cat->name }}</option>
                    @endforeach
                </select>
<<<<<<< HEAD
                <select class="form-select" style="max-width:170px;" name="verification">
                    <option value="">Semua Verifikasi</option>
>>>>>>> 5b37df9 (Perbaikan)
                    @foreach(['pending', 'approved', 'rejected'] as $st)
                        <option value="{{ $st }}" @selected($verification === $st)>{{ ucfirst($st) }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-primary btn-sm">Filter</button>
=======
                <select class="form-select max-w-[170px]" name="verification">
                    <option value="">{{ __('buyer.all_statuses') }}</option>
                    @foreach(['pending', 'approved', 'rejected'] as $st)
                        <option value="{{ $st }}" @selected($verification === $st)>{{ pt_status($st) }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-primary btn-sm">{{ __('common.filter') }}</button>
>>>>>>> e97a005 (update penampilan)
            </form>
        </div>
        <div class="table-responsive">
            <table class="table">
<<<<<<< HEAD
<<<<<<< HEAD
                <thead><tr><th>Produk</th><th>Eksportir</th><th>Kategori</th><th>Harga Indikatif</th><th>Verifikasi</th><th>Aksi</th></tr></thead>
=======
                <thead><tr><th>Produk</th><th>Eksportir</th><th>Kategori</th><th>Harga Indikatif</th><th>Verifikasi / Tayang</th><th>Aksi</th></tr></thead>
>>>>>>> 5b37df9 (Perbaikan)
                <tbody>
                    @forelse($products as $prod)
                        <tr>
                            <td><strong>{{ $prod->name }}</strong><div style="font-size:11px;color:var(--muted);">{{ $prod->sku }}</div></td>
<<<<<<< HEAD
                            <td>{{ $prod->exporter->business_name }}</td>
                            <td>{{ $prod->category?->name }}</td>
                            <td>{{ $prod->formatted_price }}/{{ $prod->price_unit }}</td>
                            <td><x-status-badge :status="$prod->verification_status" /></td>
                            <td><a href="{{ route('admin.products.show', $prod) }}" class="btn btn-primary btn-sm">Tinjau</a></td>
=======
                            <td>
                                <a href="{{ route('admin.exporters.show', $prod->exporter) }}" style="color:var(--green);font-weight:700;">{{ $prod->exporter->business_name }}</a>
                                <div style="font-size:11px;color:var(--muted);">Akun: {{ $prod->exporter->verification_status }}</div>
                            </td>
                            <td>{{ $prod->category?->name }}</td>
                            <td>{{ $prod->formatted_price }}/{{ $prod->price_unit }}</td>
                            <td>
                                <x-status-badge :status="$prod->verification_status" />
                                @if($prod->status === 'inactive')<x-status-badge status="inactive" />@endif
                            </td>
                            <td>
                                <div style="display:flex;gap:6px;flex-wrap:wrap;">
                                    <a href="{{ route('admin.products.show', $prod) }}" class="btn btn-primary btn-sm">Tinjau</a>
                                    <form method="POST" action="{{ route('admin.products.destroy', $prod) }}" onsubmit="return confirm('Hapus produk {{ $prod->name }} milik {{ $prod->exporter->business_name }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </div>
                            </td>
>>>>>>> 5b37df9 (Perbaikan)
                        </tr>
                    @empty
                        <tr><td colspan="6" style="text-align:center;color:var(--muted);">Tidak ada produk ditemukan.</td></tr>
=======
                <thead><tr><th>{{ __('rfq.product') }}</th><th>{{ __('nav.exporters') }}</th><th>{{ __('product.category') }}</th><th>{{ __('product.indicative_price') }}</th><th>{{ __('common.status') }}</th><th>{{ __('common.actions') }}</th></tr></thead>
                <tbody>
                    @forelse($products as $prod)
                        <tr>
                            <td><strong>{{ $prod->name }}</strong><div class="font-mono-num text-[11px] text-muted">{{ $prod->sku }}</div></td>
                            <td>
                                <a href="{{ route('admin.exporters.show', $prod->exporter) }}" class="text-primary-700 font-semibold hover:underline">{{ $prod->exporter->business_name }}</a>
                                <div class="text-[11px] text-muted">{{ pt_status($prod->exporter->verification_status) }}</div>
                            </td>
                            <td>{{ $prod->category?->name }}</td>
                            <td class="font-mono-num">{{ pt_money($prod->price, $prod->currency, $prod->price_unit) }}</td>
                            <td>
                                <div class="flex gap-1.5 flex-wrap">
                                    <x-status-badge :status="$prod->verification_status" />
                                    @if($prod->status === 'inactive')<x-status-badge status="inactive" />@endif
                                </div>
                            </td>
                            <td>
                                <div class="flex gap-2 flex-wrap">
                                    <a href="{{ route('admin.products.show', $prod) }}" class="btn btn-primary btn-sm">{{ __('common.view') }}</a>
                                    <form method="POST" action="{{ route('admin.products.destroy', $prod) }}" onsubmit="return confirm('{{ __('common.confirm_delete') }}')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">{{ __('common.delete') }}</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted">{{ __('common.no_records') }}</td></tr>
>>>>>>> e97a005 (update penampilan)
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($products->hasPages())
            <div class="pagination-wrap">{{ $products->links() }}</div>
        @endif
    </div>
@endsection
