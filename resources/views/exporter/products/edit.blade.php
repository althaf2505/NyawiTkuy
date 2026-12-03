@extends('layouts.dashboard', ['title' => __('product.edit_title'), 'breadcrumb' => __('common.role_exporter').' / '.__('nav.my_products').' / '.__('common.edit')])

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">{{ __('product.edit_title') }}: {{ $product->name }}</h1>
            <p class="page-subtitle">{{ __('product.sku') }}: <span class="font-mono-num">{{ $product->sku }}</span></p>
        </div>
        <a href="{{ route('exporter.products.index') }}" class="btn btn-secondary">{{ __('common.back') }}</a>
    </div>

    @if($product->rejection_reason)
        <div class="alert alert-danger">
            <span><strong>{{ __('payment.rejection_reason') }}:</strong> {{ $product->rejection_reason }}</span>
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
                        <label class="form-label">{{ __('product.name') }} *</label>
                        <input class="form-input" name="name" value="{{ old('name', $product->name) }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">{{ __('product.sku') }} *</label>
                        <input class="form-input font-mono-num" name="sku" value="{{ old('sku', $product->sku) }}" required>
                    </div>
                </div>
                <div class="grid-3">
                    <div class="form-group">
                        <label class="form-label">{{ __('product.category') }} *</label>
                        <select class="form-select" name="category_id" required>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" @selected(old('category_id', $product->category_id) == $cat->id)>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">{{ __('product.origin') }} *</label>
                        <input class="form-input" name="origin_country" value="{{ old('origin_country', $product->origin_country) }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">{{ __('product.packaging') }}</label>
                        <input class="form-input" name="packaging" value="{{ old('packaging', $product->packaging) }}">
                    </div>
                </div>
                <div class="grid-4">
                    <div class="form-group">
                        <label class="form-label">{{ __('product.indicative_price') }} *</label>
                        <input class="form-input" type="number" step="0.01" name="price" value="{{ old('price', $product->price) }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Currency *</label>
                        <select class="form-select" name="currency" required>
                            <option value="USD" @selected(old('currency', $product->currency) === 'USD')>USD</option>
                            <option value="IDR" @selected(old('currency', $product->currency) === 'IDR')>IDR</option>
                            <option value="EUR" @selected(old('currency', $product->currency) === 'EUR')>EUR</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">{{ __('product.unit') }} *</label>
                        <input class="form-input" name="price_unit" value="{{ old('price_unit', $product->price_unit) }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">{{ __('product.moq') }} *</label>
                        <input class="form-input" type="number" step="0.01" name="moq" value="{{ old('moq', $product->moq) }}" required>
                    </div>
                </div>
                <div class="grid-2">
                    <div class="form-group">
                        <label class="form-label">{{ __('product.capacity') }}</label>
                        <input class="form-input" type="number" step="0.01" name="production_capacity" value="{{ old('production_capacity', $product->production_capacity) }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">{{ __('product.target_countries') }}</label>
                        <input class="form-input" name="target_countries" value="{{ old('target_countries', $product->target_countries) }}">
                    </div>
                </div>
                <div class="form-group">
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
@endsection
