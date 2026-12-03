<<<<<<< HEAD
@extends('layouts.dashboard', ['title' => 'My Products', 'breadcrumb' => 'Exporter / Products'])
=======
@extends('layouts.dashboard', ['title' => __('nav.my_products'), 'breadcrumb' => __('common.role_exporter').' / '.__('nav.my_products')])
>>>>>>> e97a005 (update penampilan)

@section('content')
    <div class="page-header">
        <div>
<<<<<<< HEAD
            <h1 class="page-title">Produk Perusahaan Saya</h1>
            <p class="page-subtitle">Kelola produk kelapa sawit, harga indikatif, MOQ, kapasitas produksi, dan status moderasi Admin.</p>
        </div>
        @if($business->isApproved())
            <a href="{{ route('exporter.products.create') }}" class="btn btn-primary">+ Tambah Produk</a>
=======
            <h1 class="page-title">{{ __('nav.my_products') }}</h1>
            <p class="page-subtitle">{{ __('exporter.dashboard_subtitle') }}</p>
        </div>
        @if($business->isApproved())
            <a href="{{ route('exporter.products.create') }}" class="btn btn-primary">{{ __('product.add_title') }}</a>
>>>>>>> e97a005 (update penampilan)
        @endif
    </div>

    @if(! $business->isApproved())
        <div class="alert alert-warning">
<<<<<<< HEAD
            <span>Perusahaan Anda belum disetujui Admin ({{ $business->verification_status }}). Anda belum dapat mempublikasikan produk ke katalog.</span>
=======
            <span>{{ __('exporter.unverified_block') }} ({{ pt_status($business->verification_status) }})</span>
>>>>>>> e97a005 (update penampilan)
        </div>
    @endif

    <div class="card">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
<<<<<<< HEAD
                        <th>Produk &amp; SKU</th>
                        <th>Kategori</th>
                        <th>Harga Indikatif</th>
                        <th>MOQ</th>
                        <th>Verifikasi Admin</th>
                        <th>Status Tayang</th>
                        <th>Aksi</th>
=======
                        <th>{{ __('product.name') }} &amp; {{ __('product.sku') }}</th>
                        <th>{{ __('product.category') }}</th>
                        <th>{{ __('product.indicative_price') }}</th>
                        <th>{{ __('product.moq') }}</th>
                        <th>{{ __('exporter.verification_status') }}</th>
                        <th>{{ __('common.status') }}</th>
                        <th>{{ __('common.actions') }}</th>
>>>>>>> e97a005 (update penampilan)
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                        <tr>
                            <td>
                                <strong>{{ $product->name }}</strong>
<<<<<<< HEAD
                                <div style="font-size:11px;color:var(--muted);">{{ $product->sku }} · {{ $product->origin_country }}</div>
                                @if($product->rejection_reason)
                                    <div style="font-size:11px;color:#c62828;">Ditolak: {{ $product->rejection_reason }}</div>
                                @endif
                            </td>
                            <td>{{ $product->category?->name }}</td>
                            <td>{{ $product->formatted_price }} / {{ $product->price_unit }}</td>
                            <td>{{ rtrim(rtrim(number_format((float)$product->moq, 2), '0'), '.') }} {{ $product->price_unit }}</td>
                            <td><x-status-badge :status="$product->verification_status" /></td>
                            <td><x-status-badge :status="$product->status" /></td>
                            <td>
                                <div style="display:flex;gap:6px;flex-wrap:wrap;">
                                    <a href="{{ route('exporter.products.edit', $product) }}" class="btn btn-secondary btn-sm">Edit</a>
=======
                                <div class="font-mono-num text-[11px] text-muted">{{ $product->sku }} · {{ $product->origin_country }}</div>
                                @if($product->rejection_reason)
                                    <div class="text-[11px] text-status-danger">{{ $product->rejection_reason }}</div>
                                @endif
                            </td>
                            <td>{{ $product->category?->name }}</td>
                            <td class="font-mono-num font-semibold">{{ pt_money($product->price, $product->currency, $product->price_unit) }}</td>
                            <td class="font-mono-num">{{ pt_number($product->moq) }} {{ $product->price_unit }}</td>
                            <td><x-status-badge :status="$product->verification_status" /></td>
                            <td><x-status-badge :status="$product->status" /></td>
                            <td>
                                <div class="flex gap-2 flex-wrap">
                                    <a href="{{ route('exporter.products.edit', $product) }}" class="btn btn-secondary btn-sm">{{ __('common.edit') }}</a>
>>>>>>> e97a005 (update penampilan)
                                    @if($product->verification_status === 'approved')
                                        <form method="POST" action="{{ route('exporter.products.toggle', $product) }}">
                                            @csrf
                                            @method('PATCH')
<<<<<<< HEAD
                                            <button type="submit" class="btn btn-secondary btn-sm">{{ $product->status === 'approved' ? 'Nonaktifkan' : 'Aktifkan' }}</button>
=======
                                            <button type="submit" class="btn btn-secondary btn-sm">{{ $product->status === 'approved' ? __('product.toggle_inactive') : __('product.toggle_active') }}</button>
>>>>>>> e97a005 (update penampilan)
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
<<<<<<< HEAD
                        <tr><td colspan="7" style="text-align:center;color:var(--muted);">Belum ada produk yang ditambahkan.</td></tr>
=======
                        <tr><td colspan="7" class="text-center text-muted">{{ __('common.no_records') }}</td></tr>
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
