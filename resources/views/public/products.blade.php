@extends('layouts.public')

@section('content')
<main class="container-shell py-12 pb-20">
    <div class="section-top">
        <div>
            <p class="eyebrow">{{ __('product.catalog_eyebrow') }}</p>
            <h1 class="section-title">{{ __('product.catalog_title') }}</h1>
        </div>
        <p class="section-copy">{{ __('product.catalog_copy') }}</p>
    </div>

    <form class="card p-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-[1.5fr_1fr_1fr_1fr_0.8fr_0.8fr_1fr_auto] gap-2.5 items-center" method="GET" action="{{ route('products.index') }}">
        <input class="form-input" type="search" name="q" value="{{ $filters['search'] }}" placeholder="{{ __('product.search_placeholder') }}">
        <select class="form-select" name="category" aria-label="{{ __('product.category') }}">
            <option value="">{{ __('product.all_categories') }}</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->slug }}" @selected($filters['category'] === $cat->slug || $filters['category'] === $cat->name)>{{ $cat->name }}</option>
            @endforeach
        </select>
        <select class="form-select" name="exporter" aria-label="{{ __('product.exporter_company') }}">
            <option value="">{{ __('product.all_exporters') }}</option>
            @foreach($exporters as $exp)
                <option value="{{ $exp->id }}" @selected((string)$filters['exporter'] === (string)$exp->id)>{{ $exp->business_name }}</option>
            @endforeach
        </select>
        <select class="form-select" name="origin" aria-label="{{ __('product.origin') }}">
            <option value="">{{ __('product.all_origins') }}</option>
            @foreach($origins as $orig)
                <option value="{{ $orig }}" @selected($filters['origin'] === $orig)>{{ $orig }}</option>
            @endforeach
        </select>
        <input class="form-input" type="number" step="0.01" name="min_price" value="{{ $filters['min_price'] }}" placeholder="{{ __('product.min_price') }}">
        <input class="form-input" type="number" step="0.01" name="max_price" value="{{ $filters['max_price'] }}" placeholder="{{ __('product.max_price') }}">
        <select class="form-select" name="sort" aria-label="{{ __('common.filter') }}">
            <option value="newest" @selected($filters['sort'] === 'newest')>{{ __('product.sort_newest') }}</option>
            <option value="name" @selected($filters['sort'] === 'name')>{{ __('product.sort_name') }}</option>
            <option value="price_asc" @selected($filters['sort'] === 'price_asc')>{{ __('product.sort_price_asc') }}</option>
            <option value="price_desc" @selected($filters['sort'] === 'price_desc')>{{ __('product.sort_price_desc') }}</option>
        </select>
        <button class="btn btn-primary" type="submit">{{ __('common.filter') }}</button>
    </form>

    <div class="flex items-center justify-between mb-5 text-[13px] text-muted">
        <span>{{ __('product.showing_count', ['count' => pt_number($products->total())]) }}</span>
        @if(collect($filters)->filter(fn($v, $k) => $k !== 'sort' && filled($v))->isNotEmpty())
            <a class="text-link text-[13px]" href="{{ route('products.index') }}">{{ __('common.reset') }}</a>
        @endif
    </div>

    @if($products->isNotEmpty())
        <div class="product-grid">
            @foreach($products as $product)
                <article class="product-card">
                    <a class="product-image" href="{{ route('products.show', $product) }}">
                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}">
                    </a>
                    <div class="product-body">
                        <p class="product-category">{{ $product->category?->name }} · {{ $product->origin_country }}</p>
                        <h2 class="product-name">{{ $product->name }}</h2>
                        <div class="product-exporter">
                            <a href="{{ route('exporters.show', $product->exporter) }}" class="hover:text-primary-700">{{ $product->exporter->business_name }}</a>
                            <span class="verified-pill">{{ __('common.verified') }}</span>
                        </div>
                        <p class="product-desc">{{ \Illuminate\Support\Str::limit($product->description, 95) }}</p>
                        <div class="product-bottom">
                            <span class="product-meta">
                                {{ __('product.moq') }}: {{ pt_number($product->moq) }} {{ $product->price_unit }}
                                <strong>{{ pt_money($product->price, $product->currency, $product->price_unit) }}</strong>
                            </span>
                            <a class="text-link text-[13px]" href="{{ route('products.show', $product) }}">{{ __('common.detail') }}</a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    @else
        <x-empty-state
            :title="__('product.not_found_title')"
            :description="__('product.not_found_desc')"
            :actionUrl="route('products.index')"
            :actionLabel="__('product.view_all')"
        />
    @endif

    @if($products->hasPages())
        <nav class="pagination mt-8" aria-label="{{ __('nav.products') }}">
            @foreach($products->getUrlRange(max(1, $products->currentPage() - 2), min($products->lastPage(), $products->currentPage() + 2)) as $page => $url)
                <a @class(['active' => $page === $products->currentPage()]) href="{{ $url }}">{{ $page }}</a>
            @endforeach
        </nav>
    @endif
</main>
@endsection
