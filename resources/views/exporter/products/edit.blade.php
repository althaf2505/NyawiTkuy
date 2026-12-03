<<<<<<< HEAD
@extends('layouts.dashboard', ['title' => 'Edit Product', 'breadcrumb' => 'Exporter / Products / Edit'])
=======
@extends('layouts.dashboard', ['title' => __('product.edit_title'), 'breadcrumb' => __('common.role_exporter').' / '.__('nav.my_products').' / '.__('common.edit')])
>>>>>>> e97a005 (update penampilan)

@section('content')
    <div class="page-header">
        <div>
<<<<<<< HEAD
            <h1 class="page-title">Edit Produk: {{ $product->name }}</h1>
            <p class="page-subtitle">Perbarui harga indikatif, MOQ, kapasitas, atau kirim ulang jika produk ditolak.</p>
        </div>
        <a href="{{ route('exporter.products.index') }}" class="btn btn-secondary">← Kembali</a>
=======
            <h1 class="page-title">{{ __('product.edit_title') }}: {{ $product->name }}</h1>
            <p class="page-subtitle">{{ __('product.sku') }}: <span class="font-mono-num">{{ $product->sku }}</span></p>
        </div>
        <a href="{{ route('exporter.products.index') }}" class="btn btn-secondary">{{ __('common.back') }}</a>
>>>>>>> e97a005 (update penampilan)
    </div>

    @if($product->rejection_reason)
        <div class="alert alert-danger">
<<<<<<< HEAD
            <span><strong>Alasan Penolakan Admin:</strong> {{ $product->rejection_reason }}</span>
=======
            <span><strong>{{ __('payment.rejection_reason') }}:</strong> {{ $product->rejection_reason }}</span>
>>>>>>> e97a005 (update penampilan)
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
<<<<<<< HEAD
                        <label class="form-label">Nama Produk *</label>
                        <input class="form-input" name="name" value="{{ old('name', $product->name) }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Kode SKU *</label>
                        <input class="form-input" name="sku" value="{{ old('sku', $product->sku) }}" required>
=======
                        <label class="form-label">{{ __('product.name') }} *</label>
                        <input class="form-input" name="name" value="{{ old('name', $product->name) }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">{{ __('product.sku') }} *</label>
                        <input class="form-input font-mono-num" name="sku" value="{{ old('sku', $product->sku) }}" required>
>>>>>>> e97a005 (update penampilan)
                    </div>
                </div>
                <div class="grid-3">
                    <div class="form-group">
<<<<<<< HEAD
                        <label class="form-label">Kategori *</label>
=======
                        <label class="form-label">{{ __('product.category') }} *</label>
>>>>>>> e97a005 (update penampilan)
                        <select class="form-select" name="category_id" required>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" @selected(old('category_id', $product->category_id) == $cat->id)>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
<<<<<<< HEAD
                        <label class="form-label">Negara Asal *</label>
                        <input class="form-input" name="origin_country" value="{{ old('origin_country', $product->origin_country) }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Packaging</label>
=======
                        <label class="form-label">{{ __('product.origin') }} *</label>
                        <input class="form-input" name="origin_country" value="{{ old('origin_country', $product->origin_country) }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">{{ __('product.packaging') }}</label>
>>>>>>> e97a005 (update penampilan)
                        <input class="form-input" name="packaging" value="{{ old('packaging', $product->packaging) }}">
                    </div>
                </div>
                <div class="grid-4">
                    <div class="form-group">
<<<<<<< HEAD
                        <label class="form-label">Harga Indikatif *</label>
                        <input class="form-input" type="number" step="0.01" name="price" value="{{ old('price', $product->price) }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Mata Uang *</label>
=======
                        <label class="form-label">{{ __('product.indicative_price') }} *</label>
                        <input class="form-input" type="number" step="0.01" name="price" value="{{ old('price', $product->price) }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Currency *</label>
>>>>>>> e97a005 (update penampilan)
                        <select class="form-select" name="currency" required>
                            <option value="USD" @selected(old('currency', $product->currency) === 'USD')>USD</option>
                            <option value="IDR" @selected(old('currency', $product->currency) === 'IDR')>IDR</option>
                            <option value="EUR" @selected(old('currency', $product->currency) === 'EUR')>EUR</option>
                        </select>
                    </div>
                    <div class="form-group">
<<<<<<< HEAD
                        <label class="form-label">Satuan Harga *</label>
                        <input class="form-input" name="price_unit" value="{{ old('price_unit', $product->price_unit) }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">MOQ *</label>
=======
                        <label class="form-label">{{ __('product.unit') }} *</label>
                        <input class="form-input" name="price_unit" value="{{ old('price_unit', $product->price_unit) }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">{{ __('product.moq') }} *</label>
>>>>>>> e97a005 (update penampilan)
                        <input class="form-input" type="number" step="0.01" name="moq" value="{{ old('moq', $product->moq) }}" required>
                    </div>
                </div>
                <div class="grid-2">
                    <div class="form-group">
<<<<<<< HEAD
                        <label class="form-label">Kapasitas Produksi Bulanan</label>
                        <input class="form-input" type="number" step="0.01" name="production_capacity" value="{{ old('production_capacity', $product->production_capacity) }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Target Negara Ekspor</label>
=======
                        <label class="form-label">{{ __('product.capacity') }}</label>
                        <input class="form-input" type="number" step="0.01" name="production_capacity" value="{{ old('production_capacity', $product->production_capacity) }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">{{ __('product.target_countries') }}</label>
>>>>>>> e97a005 (update penampilan)
                        <input class="form-input" name="target_countries" value="{{ old('target_countries', $product->target_countries) }}">
                    </div>
                </div>
                <div class="form-group">
<<<<<<< HEAD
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
<<<<<<< HEAD
=======

    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Dokumen Mutu &amp; Sertifikasi Produk Ini</h2>
            <a href="{{ route('exporter.documents.index') }}" class="btn btn-secondary btn-sm">+ Kelola / Unggah di Menu Dokumen</a>
        </div>
        <div class="card-body">
            @forelse($product->documents as $doc)
                <div style="display:flex;justify-content:space-between;align-items:center;padding:10px 12px;border:1px solid var(--line);border-radius:4px;margin-bottom:8px;">
                    <div>
                        <strong>{{ $doc->title }}</strong>
                        <div style="font-size:11px;color:var(--muted);">{{ $doc->document_type }}</div>
                    </div>
                    <div style="display:flex;gap:8px;align-items:center;">
                        <x-status-badge :status="$doc->verification_status" />
                        <a href="{{ route('exporter.documents.download', $doc) }}" class="btn btn-secondary btn-sm">Unduh</a>
                    </div>
                </div>
            @empty
                <p style="font-size:13px;color:var(--muted);">Belum ada dokumen mutu untuk produk ini.</p>
            @endforelse
        </div>
    </div>
>>>>>>> 5b37df9 (Perbaikan)
=======
                    <label class="form-label">{{ __('product.description') }} *</label>
                    <textarea class="form-textarea" name="description" required>{{ old('description', $product->description) }}</textarea>
                </div>
                <div class="form-group">
                    <label class="form-label">{{ __('product.tech_specs') }} (Parameter: Value)</label>
                    <textarea class="form-textarea font-mono-num" name="specifications_text">{{ old('specifications_text', $specsText) }}</textarea>
                </div>
                <div class="form-group">
                    <label class="form-label">{{ __('product.image') }} ({{ __('common.optional') }})</label>
                    <input class="form-input py-2" type="file" name="image" accept=".jpg,.jpeg,.png,.webp">
                </div>
                <button type="submit" class="btn btn-primary">{{ __('product.update_product') }}</button>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h2 class="card-title">{{ __('product.public_docs') }}</h2>
            <a href="{{ route('exporter.documents.index') }}" class="btn btn-secondary btn-sm">{{ __('nav.documents') }}</a>
        </div>
        <div class="card-body space-y-2.5">
            @forelse($product->documents as $doc)
                <div class="flex justify-between items-center p-3 border border-border rounded-[8px]">
                    <div>
                        <strong>{{ $doc->title }}</strong>
                        <div class="text-[12px] text-muted">{{ $doc->document_type }}</div>
                    </div>
                    <div class="flex gap-2 items-center">
                        <x-status-badge :status="$doc->verification_status" />
                        <a href="{{ route('exporter.documents.download', $doc) }}" class="btn btn-secondary btn-sm">{{ __('common.download') }}</a>
                    </div>
                </div>
            @empty
                <p class="text-[13px] text-muted">{{ __('common.no_records') }}</p>
            @endforelse
        </div>
    </div>
>>>>>>> e97a005 (update penampilan)
@endsection
