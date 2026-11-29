@extends('layouts.dashboard', ['breadcrumb' => 'Ubah Produk', 'title' => 'Ubah ' . $product->name])

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Ubah Data Produk: {{ $product->name }}</h1>
        <p class="page-subtitle">Perbarui spesifikasi laboratorium, kapasitas stok pasokan, atau acuan harga indikatif.</p>
    </div>
    <div>
        <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">← Kembali ke Produk</a>
    </div>
</div>

<div class="card" style="max-width: 860px">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="grid-2">
                <div class="form-group">
                    <label class="form-label">Nama Komoditas *</label>
                    <input type="text" name="name" class="form-input" value="{{ old('name', $product->name) }}" required>
                    @error('name') <div class="form-error">{{ $message }}</div> @enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Kode SKU *</label>
                    <input type="text" name="sku" class="form-input" value="{{ old('sku', $product->sku) }}" required>
                    @error('sku') <div class="form-error">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="grid-2">
                <div class="form-group">
                    <label class="form-label">Kategori Komoditas *</label>
                    <select name="category" class="form-select" required>
                        <option value="Crude Palm Oil" {{ $product->category === 'Crude Palm Oil' ? 'selected' : '' }}>Crude Palm Oil (CPO)</option>
                        <option value="Refined Palm Oil" {{ $product->category === 'Refined Palm Oil' ? 'selected' : '' }}>Refined Palm Oil (RBD PO / Olein / Stearin)</option>
                        <option value="Palm Kernel" {{ $product->category === 'Palm Kernel' ? 'selected' : '' }}>Palm Kernel / CPKO</option>
                        <option value="Specialty Fats" {{ $product->category === 'Specialty Fats' ? 'selected' : '' }}>Specialty Fats & Byproducts</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Asal Daerah Kebun/Pabrik *</label>
                    <input type="text" name="origin" class="form-input" value="{{ old('origin', $product->origin) }}" required>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Deskripsi Komoditas *</label>
                <textarea name="description" rows="3" class="form-textarea" required>{{ old('description', $product->description) }}</textarea>
            </div>

            <div class="grid-4">
                <div class="form-group">
                    <label class="form-label">Harga Indikatif</label>
                    <input type="number" step="0.01" name="indicative_price" class="form-input" value="{{ old('indicative_price', $product->indicative_price) }}">
                </div>
                <div class="form-group">
                    <label class="form-label">Mata Uang *</label>
                    <select name="currency" class="form-select" required>
                        <option value="USD" {{ $product->currency === 'USD' ? 'selected' : '' }}>USD</option>
                        <option value="EUR" {{ $product->currency === 'EUR' ? 'selected' : '' }}>EUR</option>
                        <option value="IDR" {{ $product->currency === 'IDR' ? 'selected' : '' }}>IDR</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Satuan *</label>
                    <input type="text" name="unit" class="form-input" value="{{ old('unit', $product->unit) }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label">MOQ *</label>
                    <input type="number" step="0.01" name="moq" class="form-input" value="{{ old('moq', $product->moq) }}" required>
                </div>
            </div>

            <div class="grid-2">
                <div class="form-group">
                    <label class="form-label">Kapasitas Pasokan Tersedia (MT)</label>
                    <input type="number" step="0.01" name="stock_capacity" class="form-input" value="{{ old('stock_capacity', $product->stock_capacity) }}">
                </div>
                <div class="form-group">
                    <label class="form-label">Ganti Foto Produk</label>
                    <input type="file" name="image" class="form-input" accept="image/*">
                </div>
            </div>

            <div class="form-group">
                <label style="display:flex; align-items:center; gap:8px; font-weight:600; cursor:pointer">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $product->is_active) ? 'checked' : '' }}>
                    <span>Aktif di katalog publik</span>
                </label>
            </div>

            <!-- Specifications -->
            <div style="margin-top:24px; padding-top:20px; border-top:1px solid var(--line)">
                <h3 style="font-size:14px; font-weight:700; color:var(--forest); margin-bottom:12px">Spesifikasi Mutu & Laboratorium</h3>
                <div id="specs-container">
                    @if(!empty($product->specifications))
                        @foreach($product->specifications as $key => $val)
                            <div class="grid-2" style="margin-bottom:8px">
                                <input type="text" name="spec_keys[]" class="form-input" value="{{ $key }}">
                                <input type="text" name="spec_values[]" class="form-input" value="{{ $val }}">
                            </div>
                        @endforeach
                    @else
                        <div class="grid-2" style="margin-bottom:8px">
                            <input type="text" name="spec_keys[]" class="form-input" placeholder="Parameter (Contoh: FFA)">
                            <input type="text" name="spec_values[]" class="form-input" placeholder="Nilai (Contoh: Maks 5%)">
                        </div>
                    @endif
                </div>
            </div>

            <div style="margin-top:28px; display:flex; justify-content:flex-end; gap:12px">
                <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">Perbarui Produk</button>
            </div>
        </form>
    </div>
</div>

<!-- Product Documents Section -->
<div class="card" style="max-width: 860px; margin-top: 24px;">
    <div class="card-header">
        <span class="card-title">Dokumen Pendukung Produk (COA, Sertifikasi RSPO, MSDS)</span>
    </div>
    <div class="card-body">
        @if($product->documents && $product->documents->isNotEmpty())
            <div style="margin-bottom: 20px;">
                @foreach($product->documents as $doc)
                    <div style="padding:12px; border:1px solid var(--line); border-radius:6px; margin-bottom:10px; display:flex; justify-content:space-between; align-items:center;">
                        <div>
                            <strong>{{ $doc->title }}</strong>
                            <div style="font-size:11px; color:var(--muted)">
                                Jenis: {{ $doc->document_type }} · Ukuran: {{ $doc->file_size ? round($doc->file_size / 1024) . ' KB' : '-' }} ·
                                Status: <span class="badge {{ $doc->is_public ? 'badge-accepted' : 'badge-under_review' }}">{{ $doc->is_public ? 'Publik' : 'Internal' }}</span>
                            </div>
                        </div>
                        <div style="display:flex; gap:8px;">
                            <form action="{{ route('admin.products.documents.destroy', $doc) }}" method="POST" onsubmit="return confirm('Hapus dokumen ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <p style="color:var(--muted); font-size:13px; margin-bottom:16px;">Belum ada dokumen sertifikasi atau mutu yang dilampirkan pada produk ini.</p>
        @endif

        <form action="{{ route('admin.products.documents.store', $product) }}" method="POST" enctype="multipart/form-data" style="padding-top:16px; border-top:1px solid var(--line);">
            @csrf
            <h3 style="font-size:13px; font-weight:700; color:var(--forest); margin-bottom:12px;">+ Lampirkan Dokumen Baru</h3>
            <div class="grid-2">
                <div class="form-group">
                    <label class="form-label">Judul Dokumen *</label>
                    <input type="text" name="title" class="form-input" placeholder="cth. Certificate of Analysis (COA) 2026" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Jenis Dokumen *</label>
                    <select name="document_type" class="form-select" required>
                        <option value="Certificate of Analysis (COA)">Certificate of Analysis (COA)</option>
                        <option value="RSPO Certification">RSPO Certification</option>
                        <option value="Halal Certification">Halal Certification</option>
                        <option value="MSDS">Material Safety Data Sheet (MSDS)</option>
                        <option value="Product Specification Sheet">Product Specification Sheet</option>
                    </select>
                </div>
            </div>
            <div class="grid-2">
                <div class="form-group">
                    <label class="form-label">File Dokumen (PDF, Image, Max 10MB) *</label>
                    <input type="file" name="file" class="form-input" required>
                </div>
                <div class="form-group" style="display:flex; align-items:center; margin-top:24px;">
                    <label style="display:flex; align-items:center; gap:8px; font-weight:600; cursor:pointer; font-size:13px;">
                        <input type="checkbox" name="is_public" value="1" checked>
                        <span>Tampilkan di halaman katalog publik</span>
                    </label>
                </div>
            </div>
            <button type="submit" class="btn btn-secondary btn-sm">+ Simpan Dokumen Produk</button>
        </form>
    </div>
</div>
@endsection
