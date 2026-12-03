@extends('layouts.dashboard', ['title' => __('product.add_title'), 'breadcrumb' => __('common.role_exporter').' / '.__('nav.my_products').' / '.__('common.create')])

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">{{ __('product.add_title') }}</h1>
            <p class="page-subtitle">{{ __('product.created_flash') }}</p>
        </div>
        <a href="{{ route('exporter.products.index') }}" class="btn btn-secondary">{{ __('common.back') }}</a>
    </div>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('exporter.products.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="grid-2">
                    <div class="form-group">
                        <label class="form-label">{{ __('product.name') }} *</label>
                        <input class="form-input" name="name" value="{{ old('name') }}" required placeholder="Crude Palm Oil (CPO) Grade A">
                    </div>
                    <div class="form-group">
                        <label class="form-label">{{ __('product.sku') }} *</label>
                        <input class="form-input font-mono-num" name="sku" value="{{ old('sku') }}" required placeholder="PLM-CPO-001">
                    </div>
                </div>
                <div class="grid-3">
                    <div class="form-group">
                        <label class="form-label">{{ __('product.category') }} *</label>
                        <select class="form-select" name="category_id" required>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" @selected(old('category_id') == $cat->id)>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">{{ __('product.origin') }} *</label>
                        <input class="form-input" name="origin_country" value="{{ old('origin_country', 'Indonesia') }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">{{ __('product.packaging') }}</label>
                        <input class="form-input" name="packaging" value="{{ old('packaging') }}" placeholder="Flexibag 22 MT / Bulk Vessel">
                    </div>
                </div>
                <div class="grid-4">
                    <div class="form-group">
                        <label class="form-label">{{ __('product.indicative_price') }} *</label>
                        <input class="form-input" type="number" step="0.01" name="price" value="{{ old('price') }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Currency *</label>
                        <select class="form-select" name="currency" required>
                            <option value="USD" @selected(old('currency', 'USD') === 'USD')>USD</option>
                            <option value="IDR" @selected(old('currency') === 'IDR')>IDR</option>
                            <option value="EUR" @selected(old('currency') === 'EUR')>EUR</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">{{ __('product.unit') }} *</label>
                        <input class="form-input" name="price_unit" value="{{ old('price_unit', 'MT') }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">{{ __('product.moq') }} *</label>
                        <input class="form-input" type="number" step="0.01" name="moq" value="{{ old('moq', 100) }}" required>
                    </div>
                </div>
                <div class="grid-2">
                    <div class="form-group">
                        <label class="form-label">{{ __('product.capacity') }}</label>
                        <input class="form-input" type="number" step="0.01" name="production_capacity" value="{{ old('production_capacity') }}" placeholder="5000">
                    </div>
                    <div class="form-group">
                        <label class="form-label">{{ __('product.target_countries') }}</label>
                        <input class="form-input" name="target_countries" value="{{ old('target_countries') }}" placeholder="India, China, Netherlands, Singapore">
                    </div>
                </div>
                <div class="form-group">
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
            </form>
        </div>
    </div>
@endsection
