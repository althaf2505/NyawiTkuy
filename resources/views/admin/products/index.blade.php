@extends('layouts.dashboard', ['title' => 'Product Moderation', 'breadcrumb' => 'Admin / Products'])

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Moderasi &amp; Persetujuan Produk</h1>
            <p class="page-subtitle">Periksa produk dan dokumen mutu yang diajukan oleh eksportir sebelum tampil di katalog utama.</p>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <form method="GET" style="display:flex;gap:8px;flex-wrap:wrap;width:100%;">
                <input class="form-input" style="max-width:260px;" type="search" name="q" value="{{ $search }}" placeholder="Cari produk, SKU, eksportir...">
                <select class="form-select" style="max-width:190px;" name="verification">
                    <option value="">Semua Status</option>
                    @foreach(['pending', 'approved', 'rejected'] as $st)
                        <option value="{{ $st }}" @selected($verification === $st)>{{ ucfirst($st) }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-primary btn-sm">Filter</button>
            </form>
        </div>
        <div class="table-responsive">
            <table class="table">
                <thead><tr><th>Produk</th><th>Eksportir</th><th>Kategori</th><th>Harga Indikatif</th><th>Verifikasi</th><th>Aksi</th></tr></thead>
                <tbody>
                    @forelse($products as $prod)
                        <tr>
                            <td><strong>{{ $prod->name }}</strong><div style="font-size:11px;color:var(--muted);">{{ $prod->sku }}</div></td>
                            <td>{{ $prod->exporter->business_name }}</td>
                            <td>{{ $prod->category?->name }}</td>
                            <td>{{ $prod->formatted_price }}/{{ $prod->price_unit }}</td>
                            <td><x-status-badge :status="$prod->verification_status" /></td>
                            <td><a href="{{ route('admin.products.show', $prod) }}" class="btn btn-primary btn-sm">Tinjau</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" style="text-align:center;color:var(--muted);">Tidak ada produk ditemukan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($products->hasPages())
            <div class="pagination-wrap">{{ $products->links() }}</div>
        @endif
    </div>
@endsection
