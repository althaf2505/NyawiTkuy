@extends('layouts.dashboard', ['breadcrumb' => 'Kategori Produk', 'title' => 'Manajemen Kategori'])

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Manajemen Kategori Produk</h1>
        <p class="page-subtitle">Kelola klasifikasi komoditas kelapa sawit dan pantau sebaran produk aktif.</p>
    </div>
    <div>
        <a href="{{ route('admin.products.create') }}" class="btn btn-primary">+ Tambah Produk</a>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <span class="card-title">Daftar Kategori Komoditas</span>
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Nama Kategori</th>
                    <th>Total Produk</th>
                    <th>Produk Aktif</th>
                    <th>Status Distribusi</th>
                    <th>Aksi & Filter</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $cat)
                    <tr>
                        <td>
                            <strong style="color:var(--forest); font-size:14px;">{{ $cat->category }}</strong>
                        </td>
                        <td>{{ $cat->total_products }} item</td>
                        <td>
                            <span class="badge badge-accepted">{{ $cat->active_products }} Aktif</span>
                        </td>
                        <td>
                            <div style="font-size:12px; color:var(--muted)">
                                {{ $cat->total_products > 0 ? round(($cat->active_products / $cat->total_products) * 100) : 0 }}% komoditas aktif
                            </div>
                        </td>
                        <td>
                            <div style="display:flex; gap:8px;">
                                <a href="{{ route('admin.products.index', ['category' => $cat->category]) }}" class="btn btn-secondary btn-sm">Lihat Produk →</a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align:center; padding:40px; color:var(--muted);">
                            Belum ada kategori produk yang terdaftar.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
