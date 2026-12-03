@extends('layouts.public')

@section('content')
<main class="container-shell py-6 pb-20">
    <nav class="flex flex-wrap gap-2 py-4 text-[13px] text-muted" aria-label="Breadcrumb">
        <a href="{{ route('home') }}" class="text-primary-700 hover:underline">{{ __('nav.home') }}</a>
        <span>/</span>
        <a href="{{ route('products.index') }}" class="text-primary-700 hover:underline">{{ __('nav.products') }}</a>
        <span>/</span>
        <span class="text-ink">{{ $product->name }}</span>
    </nav>

    <section class="grid grid-cols-1 lg:grid-cols-12 gap-10 pb-16">
        <div class="lg:col-span-6">
            <div class="rounded-[12px] overflow-hidden border border-border bg-primary-100 aspect-[4/3]">
                <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
            </div>
        </div>

        <div class="lg:col-span-6">
            <p class="eyebrow">{{ $product->category?->name }}</p>
            <h1 class="mt-2 text-[30px] sm:text-[38px] font-bold tracking-[-0.02em] leading-[1.12] text-ink">{{ $product->name }}</h1>
            <p class="mt-2 font-mono-num text-[13px] text-muted">{{ __('product.sku') }}: {{ $product->sku }} · {{ __('product.origin') }}: {{ $product->origin_country }}</p>
            <p class="mt-4 text-[15px] leading-[1.7] text-muted">{{ $product->description }}</p>

            <div class="grid grid-cols-2 border-t border-l border-border rounded-[8px] overflow-hidden my-6 bg-surface">
                <div class="p-4 border-r border-b border-border">
                    <small class="block text-[11px] uppercase tracking-wider text-muted font-semibold">{{ __('product.indicative_price') }}</small>
                    <strong class="font-mono-num text-[16px] text-primary-900">{{ pt_money($product->price, $product->currency, $product->price_unit) }}</strong>
                </div>
                <div class="p-4 border-r border-b border-border">
                    <small class="block text-[11px] uppercase tracking-wider text-muted font-semibold">{{ __('product.moq') }}</small>
                    <strong class="font-mono-num text-[16px] text-ink">{{ pt_number($product->moq) }} {{ $product->price_unit }}</strong>
                </div>
                <div class="p-4 border-r border-b border-border">
                    <small class="block text-[11px] uppercase tracking-wider text-muted font-semibold">{{ __('product.capacity') }}</small>
                    <strong class="font-mono-num text-[14px] text-ink">
                        {{ $product->production_capacity ? pt_number($product->production_capacity).' '.$product->price_unit.__('common.per_month') : __('product.capacity_on_request') }}
                    </strong>
                </div>
                <div class="p-4 border-r border-b border-border">
                    <small class="block text-[11px] uppercase tracking-wider text-muted font-semibold">{{ __('product.packaging') }}</small>
                    <strong class="text-[14px] text-ink">{{ $product->packaging ?? 'Bulk / Flexibag' }}</strong>
                </div>
                <div class="p-4 border-r border-b border-border">
                    <small class="block text-[11px] uppercase tracking-wider text-muted font-semibold">{{ __('product.origin') }}</small>
                    <strong class="text-[14px] text-ink">{{ $product->origin_country }}</strong>
                </div>
                <div class="p-4 border-r border-b border-border">
                    <small class="block text-[11px] uppercase tracking-wider text-muted font-semibold">{{ __('product.target_countries') }}</small>
                    <strong class="text-[14px] text-ink">{{ $product->target_countries ?? __('product.global_export') }}</strong>
                </div>
            </div>

            @if($product->specifications)
                <section class="pt-5 border-t border-border mb-6">
                    <h2 class="text-[18px] font-bold text-ink mb-3">{{ __('product.tech_specs') }}</h2>
                    <dl class="divide-y divide-border border-y border-border bg-surface rounded-[8px] px-4">
                        @foreach($product->specifications as $label => $value)
                            <div class="py-2.5 flex justify-between gap-4 text-[13px]">
                                <dt class="text-muted">{{ \Illuminate\Support\Str::headline($label) }}</dt>
                                <dd class="font-mono-num font-semibold text-ink text-right">{{ is_array($value) ? implode(', ', $value) : $value }}</dd>
                            </div>
                        @endforeach
                    </dl>
                </section>
            @endif

            <section class="pt-5 border-t border-border mb-6">
                <h2 class="text-[18px] font-bold text-ink mb-3">{{ __('product.public_docs') }}</h2>
                @if($product->documents->isNotEmpty())
                    <div class="space-y-2">
                        @foreach($product->documents as $doc)
                            <div class="flex justify-between items-center p-3 bg-surface border border-border rounded-[8px]">
                                <div>
                                    <strong class="text-[14px] text-ink">{{ $doc->title }}</strong>
                                    <div class="text-[12px] text-muted">{{ $doc->document_type }} · {{ pt_status($doc->verification_status) }}</div>
                                </div>
                                <a href="{{ route('documents.public.download', $doc) }}" class="btn btn-secondary btn-sm">{{ __('common.download') }}</a>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-[14px] text-muted">{{ __('product.docs_on_quote') }}</p>
                @endif
            </section>

            <div class="card p-4 flex flex-wrap justify-between items-center gap-4 mb-6">
                <div>
                    <div class="flex items-center gap-2 mb-1">
                        <span class="eyebrow">{{ __('product.exporter_company') }}</span>
                        <span class="verified-pill">{{ __('common.verified') }}</span>
                    </div>
                    <strong class="text-[16px] text-ink block">{{ $product->exporter->business_name }}</strong>
                    <div class="text-[13px] text-muted">{{ $product->exporter->country }} · {{ $product->exporter->business_type }}</div>
                </div>
                <a href="{{ route('exporters.show', $product->exporter) }}" class="btn btn-secondary btn-sm">{{ __('product.view_company') }}</a>
            </div>

            @php
                $inquiryTarget = route('buyer.inquiries.create', ['product_id' => $product->id]);
            @endphp
            <section class="p-6 bg-primary-900 text-white rounded-[12px]">
                <h2 class="text-[22px] font-bold text-white mb-2">{{ __('product.rfq_box_title') }}</h2>
                <p class="text-[14px] text-white/80 mb-5 leading-[1.65]">
                    {{ __('product.rfq_box_desc', ['exporter' => $product->exporter->business_name, 'product' => $product->name]) }}
                </p>
                @auth
                    @if(auth()->user()->isBuyer())
                        <a class="btn btn-accent" href="{{ $inquiryTarget }}">{{ __('product.request_rfq') }}</a>
                    @elseif(auth()->user()->isExporter() && auth()->user()->business?->id === $product->exporter_id)
                        <a class="btn btn-accent" href="{{ route('exporter.products.edit', $product) }}">{{ __('product.manage_own_product') }}</a>
                    @else
                        <span class="text-[13px] text-accent-500 font-semibold">{{ __('product.login_as_buyer_hint') }}</span>
                    @endif
                @else
                    <div class="flex flex-wrap gap-3">
                        <a class="btn btn-primary" href="{{ route('login', ['redirect_to' => '/buyer/inquiries/create?product_id=' . $product->id]) }}">{{ __('product.login_for_rfq') }}</a>
                        <a class="btn btn-ghost-light" href="{{ route('register', ['redirect_to' => '/buyer/inquiries/create?product_id=' . $product->id]) }}">{{ __('product.register_buyer') }}</a>
                    </div>
                @endauth
            </section>
        </div>
    </section>

    @if($relatedProducts->isNotEmpty())
        <section class="pt-12 border-t border-border">
            <div class="section-top">
                <div>
                    <p class="eyebrow">{{ __('product.related_eyebrow') }}</p>
                    <h2 class="section-title">{{ __('product.related_title') }}</h2>
                </div>
            </div>
            <div class="product-grid">
                @foreach($relatedProducts as $rel)
                    <article class="product-card">
                        <a class="product-image" href="{{ route('products.show', $rel) }}">
                            <img src="{{ $rel->image_url }}" alt="{{ $rel->name }}">
                        </a>
                        <div class="product-body">
                            <p class="product-category">{{ $rel->category?->name }}</p>
                            <h3 class="product-name">{{ $rel->name }}</h3>
                            <p class="product-exporter">{{ $rel->exporter->business_name }}</p>
                            <div class="product-bottom">
                                <span class="product-meta">
                                    {{ __('product.moq') }}: {{ pt_number($rel->moq) }} {{ $rel->price_unit }}
                                    <strong>{{ pt_money($rel->price, $rel->currency, $rel->price_unit) }}</strong>
                                </span>
                                <a class="text-link text-[13px]" href="{{ route('products.show', $rel) }}">{{ __('common.detail') }}</a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
    @endif
</main>
@endsection
