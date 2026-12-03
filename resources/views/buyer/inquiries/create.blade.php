@extends('layouts.dashboard', ['title' => __('rfq.create_title'), 'breadcrumb' => __('common.role_buyer').' / '.__('nav.my_inquiries').' / '.__('common.create')])

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">{{ __('rfq.create_title') }}</h1>
            <p class="page-subtitle">{{ __('rfq.create_subtitle') }}</p>
        </div>
        <a href="{{ route('products.index') }}" class="btn btn-secondary">{{ __('buyer.back_to_catalog') }}</a>
    </div>

    <div class="card max-w-[780px]">
        <div class="card-body">
            @if($selectedProduct)
                <div class="p-4 bg-primary-100 border border-border rounded-[8px] mb-5">
                    <div class="text-[11px] font-bold text-primary-900 uppercase tracking-wider">{{ __('buyer.selected_product') }}</div>
                    <strong class="text-ink text-[16px] block mt-0.5">{{ $selectedProduct->name }}</strong>
                    <div class="text-[13px] text-muted mt-1">
                        {{ __('nav.exporters') }}: <strong class="text-ink">{{ $selectedProduct->exporter->business_name }}</strong> ·
                        {{ __('product.indicative_price') }}: <strong class="font-mono-num text-ink">{{ pt_money($selectedProduct->price, $selectedProduct->currency, $selectedProduct->price_unit) }}</strong> ·
                        {{ __('product.moq') }}: <strong class="font-mono-num text-ink">{{ pt_number($selectedProduct->moq) }} {{ $selectedProduct->price_unit }}</strong>
                    </div>
                </div>
            @endif

            <form method="POST" action="{{ route('buyer.inquiries.store') }}">
                @csrf
                <div class="form-group">
                    <label class="form-label">{{ __('buyer.select_product_exporter') }}</label>
                    <select class="form-select" name="product_id" required>
                        <option value="">-- {{ __('rfq.product') }} --</option>
                        @foreach($products as $prod)
                            <option value="{{ $prod->id }}" @selected(old('product_id', $selectedProduct?->id) == $prod->id)>
                                {{ $prod->name }} — {{ $prod->exporter->business_name }} ({{ __('product.moq') }} {{ pt_number($prod->moq) }} {{ $prod->price_unit }} · {{ pt_money($prod->price, $prod->currency) }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="grid-2">
                    <div class="form-group">
                        <label class="form-label">{{ __('rfq.quantity') }} *</label>
                        <input class="form-input" type="number" step="0.01" name="quantity" value="{{ old('quantity', $selectedProduct?->moq ?? 100) }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">{{ __('rfq.destination_country') }} *</label>
                        <input class="form-input" name="destination_country" value="{{ old('destination_country', auth()->user()->country) }}" required>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">{{ __('rfq.destination_port') }}</label>
                    <input class="form-input" name="destination_port" value="{{ old('destination_port') }}" placeholder="Port of Rotterdam / Nhava Sheva / Qingdao">
                </div>

                <div class="form-group">
                    <label class="form-label">{{ __('rfq.message') }}</label>
                    <textarea class="form-textarea" name="message" placeholder="{{ __('buyer.rfq_message_ph') }}">{{ old('message') }}</textarea>
                </div>

                <button type="submit" class="btn btn-primary">{{ __('rfq.submit') }}</button>
            </form>
        </div>
    </div>
@endsection
