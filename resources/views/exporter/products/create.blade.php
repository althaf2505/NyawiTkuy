<<<<<<< HEAD
@extends('layouts.dashboard', ['title' => 'Add Product', 'breadcrumb' => 'Exporter / Products / Add'])
=======
@extends('layouts.dashboard', ['title' => __('product.add_title'), 'breadcrumb' => __('common.role_exporter').' / '.__('nav.my_products').' / '.__('common.create')])
>>>>>>> e97a005 (update penampilan)

@section('content')
    <div class="page-header">
        <div>
<<<<<<< HEAD
            <h1 class="page-title">Ajukan Produk Ekspor Baru</h1>
            <p class="page-subtitle">Produk baru berstatus Pending dan akan tampil di katalog setelah disetujui Admin.</p>
        </div>
        <a href="{{ route('exporter.products.index') }}" class="btn btn-secondary">← Kembali</a>
=======
            <h1 class="page-title">{{ __('product.add_title') }}</h1>
            <p class="page-subtitle">{{ __('product.created_flash') }}</p>
        </div>
        <a href="{{ route('exporter.products.index') }}" class="btn btn-secondary">{{ __('common.back') }}</a>
>>>>>>> e97a005 (update penampilan)
    </div>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('exporter.products.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="grid-2">
                    <div class="form-group">
<<<<<<< HEAD
                        <label class="form-label">Nama Produk *</label>
                        <input class="form-input" name="name" value="{{ old('name') }}" required placeholder="Crude Palm Oil (CPO) Grade A">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Kode SKU *</label>
                        <input class="form-input" name="sku" value="{{ old('sku') }}" required placeholder="PLM-CPO-001">
=======
                        <label class="form-label">{{ __('product.name') }} *</label>
                        <input class="form-input" name="name" value="{{ old('name') }}" required placeholder="Crude Palm Oil (CPO) Grade A">
                    </div>
                    <div class="form-group">
                        <label class="form-label">{{ __('product.sku') }} *</label>
                        <input class="form-input font-mono-num" name="sku" value="{{ old('sku') }}" required placeholder="PLM-CPO-001">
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
                                <option value="{{ $cat->id }}" @selected(old('category_id') == $cat->id)>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
<<<<<<< HEAD
                        <label class="form-label">Negara Asal *</label>
                        <input class="form-input" name="origin_country" value="{{ old('origin_country', 'Indonesia') }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Packaging</label>
                        <input class="form-input" name="packaging" value="{{ old('packaging') }}" placeholder="Flexibag 22 MT / Bulk Vessel / IBC">
=======
                        <label class="form-label">{{ __('product.origin') }} *</label>
                        <input class="form-input" name="origin_country" value="{{ old('origin_country', 'Indonesia') }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">{{ __('product.packaging') }}</label>
                        <input class="form-input" name="packaging" value="{{ old('packaging') }}" placeholder="Flexibag 22 MT / Bulk Vessel">
>>>>>>> e97a005 (update penampilan)
                    </div>
                </div>
                <div class="grid-4">
                    <div class="form-group">
<<<<<<< HEAD
                        <label class="form-label">Harga Indikatif *</label>
                        <input class="form-input" type="number" step="0.01" name="price" value="{{ old('price') }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Mata Uang *</label>
=======
                        <label class="form-label">{{ __('product.indicative_price') }} *</label>
                        <input class="form-input" type="number" step="0.01" name="price" value="{{ old('price') }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Currency *</label>
>>>>>>> e97a005 (update penampilan)
                        <select class="form-select" name="currency" required>
                            <option value="USD" @selected(old('currency', 'USD') === 'USD')>USD</option>
                            <option value="IDR" @selected(old('currency') === 'IDR')>IDR</option>
                            <option value="EUR" @selected(old('currency') === 'EUR')>EUR</option>
                        </select>
                    </div>
                    <div class="form-group">
<<<<<<< HEAD
                        <label class="form-label">Satuan Harga *</label>
                        <input class="form-input" name="price_unit" value="{{ old('price_unit', 'MT') }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">MOQ *</label>
=======
                        <label class="form-label">{{ __('product.unit') }} *</label>
                        <input class="form-input" name="price_unit" value="{{ old('price_unit', 'MT') }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">{{ __('product.moq') }} *</label>
>>>>>>> e97a005 (update penampilan)
                        <input class="form-input" type="number" step="0.01" name="moq" value="{{ old('moq', 100) }}" required>
                    </div>
                </div>
                <div class="grid-2">
                    <div class="form-group">
<<<<<<< HEAD
                        <label class="form-label">Kapasitas Produksi Bulanan</label>
                        <input class="form-input" type="number" step="0.01" name="production_capacity" value="{{ old('production_capacity') }}" placeholder="5000">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Target Negara Ekspor</label>
=======
                        <label class="form-label">{{ __('product.capacity') }}</label>
                        <input class="form-input" type="number" step="0.01" name="production_capacity" value="{{ old('production_capacity') }}" placeholder="5000">
                    </div>
                    <div class="form-group">
                        <label class="form-label">{{ __('product.target_countries') }}</label>
>>>>>>> e97a005 (update penampilan)
                        <input class="form-input" name="target_countries" value="{{ old('target_countries') }}" placeholder="India, China, Netherlands, Singapore">
                    </div>
                </div>
                <div class="form-group">
<<<<<<< HEAD
                    <label class="form-label">Deskripsi Produk *</label>
                    <textarea class="form-textarea" name="description" required>{{ old('description') }}</textarea>
                </div>
                <div class="form-group">
                    <label class="form-label">Spesifikasi Teknis (format baris: <code>Parameter: Nilai</code>)</label>
                    <textarea class="form-textarea" name="specifications_text" placeholder="FFA: Max 5.0%&#10;Moisture & Impurities: Max 0.25%&#10;Iodine Value: 50 - 55">{{ old('specifications_text') }}</textarea>
                </div>
                <div class="grid-2">
                    <div class="form-group">
                        <label class="form-label">Foto Produk (JPG/PNG/WEBP)</label>
                        <input class="form-input" type="file" name="image" accept=".jpg,.jpeg,.png,.webp">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Dokumen Produk (COA / MSDS / RSPO - Opsional)</label>
                        <input class="form-input" type="file" name="product_document" accept=".pdf,.jpg,.jpeg,.png">
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">Ajukan Produk untuk Moderasi Admin</button>
=======
                    <label class="form-label">{{ __('product.description') }} *</label>
                    <textarea class="form-textarea" name="description" required>{{ old('description') }}</textarea>
                </div>
                <div class="form-group">
                    <label class="form-label">{{ __('product.tech_specs') }} (Parameter: Value)</label>
                    <textarea class="form-textarea font-mono-num" name="specifications_text" placeholder="FFA: Max 5.0%&#10;Moisture & Impurities: Max 0.25%&#10;Iodine Value: 50 - 55">{{ old('specifications_text') }}</textarea>
                </div>
                <div class="grid-2">
                    <div class="form-group">
                        <label class="form-label">{{ __('product.image') }}</label>
                        <input class="form-input py-2" type="file" name="image" accept=".jpg,.jpeg,.png,.webp">
                    </div>
                    <div class="form-group">
                        <label class="form-label">{{ __('product.public_docs') }} ({{ __('common.optional') }})</label>
                        <input class="form-input py-2" type="file" name="product_document" accept=".pdf,.jpg,.jpeg,.png">
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">{{ __('product.submit_product') }}</button>
>>>>>>> e97a005 (update penampilan)
            </form>
        </div>
    </div>
@endsection
