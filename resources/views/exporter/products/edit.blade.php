@extends('layouts.dashboard', ['title' => 'Edit Product', 'breadcrumb' => 'Exporter / Products / Edit'])

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Edit Produk: {{ $product->name }}</h1>
            <p class="page-subtitle">Perbarui harga indikatif, MOQ, kapasitas, atau kirim ulang jika produk ditolak.</p>
        </div>
        <a href="{{ route('exporter.products.index') }}" class="btn btn-secondary">← Kembali</a>
    </div>

    @if($product->rejection_reason)
        <div class="alert alert-danger">
            <span><strong>Alasan Penolakan Admin:</strong> {{ $product->rejection_reason }}</span>
        </div>
    @endif

    <div class="card">
        <div class="card-body">
            @php
                $specsText = collect($product->specifications ?? [])->map(fn($v, $k) => "{$k}: " . (is_array($v) ? implode(', ', $v) : $v))->implode("\n");
            @endphp
            <form method="POST" action="{{ route('exporter.products.update', $product) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="grid-2">
                    <div class="form-group">
                        <label class="form-label">Nama Produk *</label>
                        <input class="form-input" name="name" value="{{ old('name', $product->name) }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Kode SKU *</label>
                        <input class="form-input" name="sku" value="{{ old('sku', $product->sku) }}" required>
                    </div>
                </div>
                <div class="grid-3">
                    <div class="form-group">
                        <label class="form-label">Kategori *</label>
                        <select class="form-select" name="category_id" required>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" @selected(old('category_id', $product->category_id) == $cat->id)>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Negara Asal *</label>
                        <input class="form-input" name="origin_country" value="{{ old('origin_country', $product->origin_country) }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Packaging</label>
                        <input class="form-input" name="packaging" value="{{ old('packaging', $product->packaging) }}">
                    </div>
                </div>
                <div class="grid-4">
                    <div class="form-group">
                        <label class="form-label">Harga Indikatif *</label>
                        <input class="form-input" type="number" step="0.01" name="price" value="{{ old('price', $product->price) }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Mata Uang *</label>
                        <select class="form-select" name="currency" required>
                            <option value="USD" @selected(old('currency', $product->currency) === 'USD')>USD</option>
                            <option value="IDR" @selected(old('currency', $product->currency) === 'IDR')>IDR</option>
                            <option value="EUR" @selected(old('currency', $product->currency) === 'EUR')>EUR</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Satuan Harga *</label>
                        <input class="form-input" name="price_unit" value="{{ old('price_unit', $product->price_unit) }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">MOQ *</label>
                        <input class="form-input" type="number" step="0.01" name="moq" value="{{ old('moq', $product->moq) }}" required>
                    </div>
                </div>
                <div class="grid-2">
                    <div class="form-group">
                        <label class="form-label">Kapasitas Produksi Bulanan</label>
                        <input class="form-input" type="number" step="0.01" name="production_capacity" value="{{ old('production_capacity', $product->production_capacity) }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Target Negara Ekspor</label>
                        <input class="form-input" name="target_countries" value="{{ old('target_countries', $product->target_countries) }}">
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Deskripsi Produk *</label>
                    <textarea class="form-textarea" name="description" required>{{ old('description', $product->description) }}</textarea>
                </div>
                <div class="form-group">
                    <label class="form-label">Spesifikasi Teknis (<code>Parameter: Nilai</code>)</label>
                    <textarea class="form-textarea" name="specifications_text">{{ old('specifications_text', $specsText) }}</textarea>
                </div>
                <div class="form-group">
                    <label class="form-label">Ganti Foto Produk (Opsional)</label>
                    <input class="form-input" type="file" name="image" accept=".jpg,.jpeg,.png,.webp">
                </div>
                <button type="submit" class="btn btn-primary">Simpan Perubahan Produk</button>
            </form>
        </div>
    </div>
@endsection
