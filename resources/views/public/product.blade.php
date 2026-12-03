@extends('layouts.public')

@section('content')
<<<<<<< HEAD
    <style>
        .crumb { display:flex; gap:8px; padding:22px 0; color:var(--muted); font-size:12px; flex-wrap:wrap; }
        .crumb a { color:var(--green); }
        .product-detail { display:grid; grid-template-columns:1.05fr .95fr; gap:56px; padding:10px 0 80px; }
        .detail-image { min-height:460px; max-height:580px; background:#dde8dc; border-radius:4px; overflow:hidden; border:1px solid var(--line); }
        .detail-image img { width:100%; height:100%; object-fit:cover; }
        .detail-kicker { margin:4px 0 10px; color:var(--brass); font-size:11px; font-weight:800; letter-spacing:.14em; text-transform:uppercase; }
        .detail-title { margin:0; color:var(--forest); font-family:var(--serif); font-size:44px; font-weight:400; letter-spacing:-.04em; line-height:1.05; }
        .detail-sku { margin:10px 0 18px; color:var(--muted); font-size:12px; }
        .detail-description { color:var(--muted); font-size:14px; line-height:1.8; }
        .info-grid { display:grid; grid-template-columns:1fr 1fr; margin:24px 0; border-top:1px solid var(--line); border-left:1px solid var(--line); }
        .info { padding:15px; border-right:1px solid var(--line); border-bottom:1px solid var(--line); background:white; }
        .info small { display:block; margin-bottom:4px; color:var(--muted); font-size:10px; text-transform:uppercase; letter-spacing:.07em; }
        .info strong { color:var(--forest); font-size:14px; }
        .specs { margin:24px 0; padding-top:20px; border-top:1px solid var(--line); }
        .specs h2 { margin:0 0 12px; color:var(--forest); font-family:var(--serif); font-size:24px; font-weight:400; }
        .specs dl { display:grid; grid-template-columns:1fr 1fr; margin:0; }
        .specs div { display:contents; }
        .specs dt,.specs dd { margin:0; padding:10px 0; border-bottom:1px solid var(--line); font-size:12px; }
        .specs dt { color:var(--muted); }
        .specs dd { color:var(--forest); font-weight:700; text-align:right; }
        .exporter-box { background:white; border:1px solid var(--line); border-radius:4px; padding:18px; margin-bottom:24px; display:flex; justify-content:space-between; align-items:center; gap:16px; flex-wrap:wrap; }
        .inquiry-box { padding:26px; background:var(--forest); color:white; border-radius:4px; }
        .inquiry-box h2 { margin:0 0 8px; font-family:var(--serif); font-size:28px; font-weight:400; }
        .inquiry-box p { margin:0 0 18px; color:rgb(255 255 255 / .76); font-size:13px; line-height:1.7; }
        .related { padding:64px 0 0; border-top:1px solid var(--line); }
        @media(max-width:860px) { .product-detail { grid-template-columns:1fr; gap:28px; } .detail-image { min-height:300px; } .detail-title { font-size:34px; } }
    </style>

    <main class="container">
        <nav class="crumb" aria-label="Breadcrumb">
            <a href="{{ route('home') }}">Home</a><span>/</span>
            <a href="{{ route('products.index') }}">Products</a><span>/</span>
            <span>{{ $product->name }}</span>
        </nav>

        <section class="product-detail">
            <div class="detail-image">
                <img src="{{ $product->image_url }}" alt="{{ $product->name }}">
            </div>
            <div>
                <p class="detail-kicker">{{ $product->category?->name ?? 'Palm Oil' }}</p>
                <h1 class="detail-title">{{ $product->name }}</h1>
                <p class="detail-sku">SKU: {{ $product->sku }} · Origin: {{ $product->origin_country }}</p>
                <p class="detail-description">{{ $product->description }}</p>

                <div class="info-grid">
                    <div class="info">
                        <small>Harga Indikatif</small>
                        <strong>{{ $product->formatted_price }} / {{ $product->price_unit }}</strong>
                    </div>
                    <div class="info">
                        <small>Minimum Order (MOQ)</small>
                        <strong>{{ rtrim(rtrim(number_format((float) $product->moq, 2), '0'), '.') }} {{ $product->price_unit }}</strong>
                    </div>
                    <div class="info">
                        <small>Kapasitas Produksi</small>
                        <strong>{{ $product->production_capacity ? rtrim(rtrim(number_format((float) $product->production_capacity, 2), '0'), '.') . ' ' . $product->price_unit . '/bulan' : 'Sesuai Permintaan' }}</strong>
                    </div>
                    <div class="info">
                        <small>Packaging</small>
                        <strong>{{ $product->packaging ?? 'Bulk / Flexibag / Drum' }}</strong>
                    </div>
                    <div class="info">
                        <small>Origin Country</small>
                        <strong>{{ $product->origin_country }}</strong>
                    </div>
                    <div class="info">
                        <small>Target Countries</small>
                        <strong>{{ $product->target_countries ?? 'Global Export' }}</strong>
                    </div>
                </div>

                @if($product->specifications)
                    <section class="specs">
                        <h2>Spesifikasi Teknis</h2>
                        <dl>
                            @foreach($product->specifications as $label => $value)
=======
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
>>>>>>> e97a005 (update penampilan)
                                <div>
                                    <strong class="text-[14px] text-ink">{{ $doc->title }}</strong>
                                    <div class="text-[12px] text-muted">{{ $doc->document_type }} · {{ pt_status($doc->verification_status) }}</div>
                                </div>
<<<<<<< HEAD
                            @endforeach
                        </dl>
                    </section>
                @endif

                <section class="specs">
                    <h2>Dokumen Mutu &amp; Sertifikasi Publik</h2>
                    @if($product->documents->isNotEmpty())
                        <div style="display:flex;flex-direction:column;gap:8px;">
                            @foreach($product->documents as $doc)
                                <div style="display:flex;justify-content:space-between;align-items:center;padding:12px 14px;background:white;border:1px solid var(--line);border-radius:4px;">
                                    <div>
                                        <strong style="color:var(--forest);font-size:13px;">{{ $doc->title }}</strong>
                                        <div style="font-size:11px;color:var(--muted);">{{ $doc->document_type }} · Approved</div>
                                    </div>
                                    <a href="{{ route('documents.public.download', $doc) }}" class="button button-quiet" style="min-height:34px;padding:0 12px;font-size:11px;">Unduh ↓</a>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="detail-description">Dokumen sertifikasi produk (COA/MSDS/RSPO) tersedia pada tahap Quotation resmi.</p>
                    @endif
                </section>

                <div class="exporter-box">
                    <div>
                        <div style="display:flex;align-items:center;gap:8px;margin-bottom:4px;">
                            <span style="font-size:10px;font-weight:800;letter-spacing:0.1em;text-transform:uppercase;color:var(--brass);">Perusahaan Eksportir</span>
                            <span class="verified-pill">✓ Verified Exporter</span>
                        </div>
                        <strong style="color:var(--forest);font-size:16px;font-family:var(--serif);">{{ $product->exporter->business_name }}</strong>
                        <div style="font-size:12px;color:var(--muted);margin-top:2px;">{{ $product->exporter->country }} · {{ $product->exporter->business_type }}</div>
                    </div>
                    <a href="{{ route('exporters.show', $product->exporter) }}" class="button button-quiet" style="min-height:38px;font-size:12px;">Lihat Profil Perusahaan</a>
                </div>

                @php
                    $inquiryTarget = route('buyer.inquiries.create', ['product_id' => $product->id]);
                @endphp
                <section class="inquiry-box">
                    <h2>Request Quotation Langsung</h2>
                    <p>Inquiry ini dikirim langsung kepada <strong>{{ $product->exporter->business_name }}</strong> untuk produk <strong>{{ $product->name }}</strong>. Harga kontrak final ditentukan setelah quotation &amp; negosiasi.</p>
                    @auth
                        @if(auth()->user()->isBuyer())
                            <a class="button button-brass" href="{{ $inquiryTarget }}">Request Quotation ↗</a>
                        @elseif(auth()->user()->isExporter() && auth()->user()->business?->id === $product->exporter_id)
                            <a class="button button-brass" href="{{ route('exporter.products.edit', $product) }}">Kelola Produk Anda ↗</a>
                        @else
                            <span style="font-size:12px;color:#ffdca8;">Masuk sebagai Buyer untuk mengirim Request for Quotation.</span>
                        @endif
                    @else
                        <div style="display:flex;gap:10px;flex-wrap:wrap;">
                            <a class="button button-brass" href="{{ route('login', ['redirect_to' => '/buyer/inquiries/create?product_id=' . $product->id]) }}">Login sebagai Buyer untuk RFQ ↗</a>
                            <a class="button button-ghost" href="{{ route('register', ['redirect_to' => '/buyer/inquiries/create?product_id=' . $product->id]) }}">Daftar Akun Buyer</a>
                        </div>
                    @endauth
                </section>
            </div>
        </section>

        @if($relatedProducts->isNotEmpty())
            <section class="related">
                <div class="section-top">
                    <div>
                        <p class="eyebrow">Produk Sejenis</p>
                        <h2 class="section-title">Penawaran Lain dari Eksportir Terverifikasi</h2>
                    </div>
                    <a class="text-link" href="{{ route('products.index') }}">Semua Produk →</a>
                </div>
                <div class="product-grid">
                    @foreach($relatedProducts as $related)
                        <article class="product-card">
                            <a class="product-image" href="{{ route('products.show', $related) }}">
                                <img src="{{ $related->image_url }}" alt="{{ $related->name }}">
                            </a>
                            <div class="product-body">
                                <p class="product-category">{{ $related->category?->name }}</p>
                                <h3 class="product-name">{{ $related->name }}</h3>
                                <div class="product-exporter">
                                    <span>{{ $related->exporter->business_name }}</span>
                                    <span class="verified-pill">✓ Verified</span>
                                </div>
                                <div class="product-bottom">
                                    <span class="product-meta"><strong>{{ $related->formatted_price }} / {{ $related->price_unit }}</strong></span>
                                    <a class="text-link" href="{{ route('products.show', $related) }}">View Details →</a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
        @endif
    </main>
=======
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
>>>>>>> e97a005 (update penampilan)
@endsection
