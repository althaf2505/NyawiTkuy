@extends('layouts.dashboard', ['title' => 'My Products', 'breadcrumb' => 'Exporter / Products'])

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Produk Perusahaan Saya</h1>
            <p class="page-subtitle">Kelola produk kelapa sawit, harga indikatif, MOQ, kapasitas produksi, dan status moderasi Admin.</p>
        </div>
        @if($business->isApproved())
            <a href="{{ route('exporter.products.create') }}" class="btn btn-primary">+ Tambah Produk</a>
        @endif
    </div>

    @if(! $business->isApproved())
        <div class="alert alert-warning">
            <span>Perusahaan Anda belum disetujui Admin ({{ $business->verification_status }}). Anda belum dapat mempublikasikan produk ke katalog.</span>
        </div>
    @endif

    <div class="card">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Produk &amp; SKU</th>
                        <th>Kategori</th>
                        <th>Harga Indikatif</th>
                        <th>MOQ</th>
                        <th>Verifikasi Admin</th>
                        <th>Status Tayang</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                        <tr>
                            <td>
                                <strong>{{ $product->name }}</strong>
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
                                    @if($product->verification_status === 'approved')
                                        <form method="POST" action="{{ route('exporter.products.toggle', $product) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-secondary btn-sm">{{ $product->status === 'approved' ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" style="text-align:center;color:var(--muted);">Belum ada produk yang ditambahkan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($products->hasPages())
            <div class="pagination-wrap">{{ $products->links() }}</div>
        @endif
    </div>
@endsection
