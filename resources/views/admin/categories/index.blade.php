@extends('layouts.dashboard', ['title' => 'Category Management', 'breadcrumb' => 'Admin / Categories'])

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Manajemen Kategori Produk</h1>
<<<<<<< HEAD
            <p class="page-subtitle">Kelola kategori komoditas kelapa sawit yang tersedia bagi seluruh eksportir.</p>
=======
            <p class="page-subtitle">Menonaktifkan kategori otomatis menyembunyikan produk kategori tersebut dari katalog publik dan pengajuan RFQ baru.</p>
>>>>>>> 5b37df9 (Perbaikan)
        </div>
    </div>

    <div class="grid-2" style="grid-template-columns:1fr 1.6fr;">
        <div class="card">
            <div class="card-header"><h2 class="card-title">Tambah Kategori Baru</h2></div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.categories.store') }}">
                    @csrf
                    <div class="form-group">
                        <label class="form-label">Nama Kategori *</label>
                        <input class="form-input" name="name" required placeholder="Contoh: Palm Fatty Acid Distillate (PFAD)">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Deskripsi</label>
                        <textarea class="form-textarea" name="description" placeholder="Deskripsi singkat kategori komoditas..."></textarea>
                    </div>
                    <div class="form-group">
                        <label style="display:flex;align-items:center;gap:8px;font-size:12px;font-weight:700;color:var(--forest);">
                            <input type="checkbox" name="is_active" value="1" checked> Aktifkan Kategori
                        </label>
                    </div>
                    <button type="submit" class="btn btn-primary" style="width:100%;">Simpan Kategori</button>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><h2 class="card-title">Daftar Kategori</h2></div>
            <div class="table-responsive">
                <table class="table">
<<<<<<< HEAD
                    <thead><tr><th>Kategori</th><th>Produk (Aktif/Total)</th><th>Status &amp; Edit</th></tr></thead>
                    <tbody>
                        @foreach($categories as $cat)
                            <tr>
                                <td><strong>{{ $cat->name }}</strong><div style="font-size:11px;color:var(--muted);">{{ $cat->description }}</div></td>
                                <td>{{ $cat->approved_products_count }} / {{ $cat->products_count }}</td>
                                <td>
                                    <form method="POST" action="{{ route('admin.categories.update', $cat) }}" style="display:flex;gap:6px;flex-wrap:wrap;align-items:center;">
                                        @csrf
                                        @method('PUT')
                                        <input class="form-input" style="max-width:160px;padding:6px 8px;font-size:12px;" name="name" value="{{ $cat->name }}" required>
                                        <input type="hidden" name="description" value="{{ $cat->description }}">
                                        <label style="font-size:11px;display:flex;gap:4px;align-items:center;">
                                            <input type="checkbox" name="is_active" value="1" @checked($cat->is_active)> Aktif
                                        </label>
                                        <button type="submit" class="btn btn-secondary btn-sm">Update</button>
                                    </form>
=======
                    <thead><tr><th>Kategori</th><th>Produk (Aktif/Total)</th><th>Edit &amp; Status</th></tr></thead>
                    <tbody>
                        @foreach($categories as $cat)
                            <tr>
                                <td>
                                    <strong>{{ $cat->name }}</strong>
                                    <div style="font-size:11px;color:var(--muted);">{{ $cat->description }}</div>
                                </td>
                                <td>
                                    <a href="{{ route('admin.products.index', ['category_id' => $cat->id]) }}" style="color:var(--green);font-weight:700;">
                                        {{ $cat->approved_products_count }} / {{ $cat->products_count }} produk →
                                    </a>
                                </td>
                                <td>
                                    <div style="display:flex;gap:6px;flex-wrap:wrap;align-items:center;">
                                        <form method="POST" action="{{ route('admin.categories.update', $cat) }}" style="display:flex;gap:6px;flex-wrap:wrap;align-items:center;">
                                            @csrf
                                            @method('PUT')
                                            <input class="form-input" style="max-width:155px;padding:6px 8px;font-size:12px;" name="name" value="{{ $cat->name }}" required>
                                            <input type="hidden" name="description" value="{{ $cat->description }}">
                                            <label style="font-size:11px;display:flex;gap:4px;align-items:center;">
                                                <input type="checkbox" name="is_active" value="1" @checked($cat->is_active)> Aktif
                                            </label>
                                            <button type="submit" class="btn btn-secondary btn-sm">Update</button>
                                        </form>
                                        @if($cat->products_count === 0)
                                            <form method="POST" action="{{ route('admin.categories.destroy', $cat) }}" onsubmit="return confirm('Hapus kategori ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                            </form>
                                        @endif
                                    </div>
>>>>>>> 5b37df9 (Perbaikan)
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
