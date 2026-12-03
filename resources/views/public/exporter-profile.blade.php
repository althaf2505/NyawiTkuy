@extends('layouts.public')

@section('content')
<<<<<<< HEAD
    <style>
        .company-hero { background:var(--forest); color:white; padding:54px 0; }
        .company-head { display:flex; align-items:center; justify-content:space-between; gap:28px; flex-wrap:wrap; }
        .company-id { display:flex; align-items:center; gap:20px; }
        .company-logo { width:76px; height:76px; border-radius:6px; background:rgba(255,255,255,0.12); border:1px solid rgba(255,255,255,0.2); display:grid; place-items:center; font-size:24px; font-weight:800; color:white; overflow:hidden; flex-shrink:0; }
        .company-logo img { width:100%; height:100%; object-fit:cover; }
        .company-info-grid { display:grid; grid-template-columns:1.3fr .7fr; gap:36px; padding:48px 0; }
        .info-panel { background:white; border:1px solid var(--line); border-radius:4px; padding:26px; }
        .info-row { padding:10px 0; border-bottom:1px solid var(--line); display:flex; justify-content:space-between; gap:14px; font-size:13px; }
        .info-row:last-child { border-bottom:0; }
        @media(max-width:860px) { .company-info-grid { grid-template-columns:1fr; } }
    </style>

    <section class="company-hero">
        <div class="container company-head">
            <div class="company-id">
                <div class="company-logo">
                    @if($business->logo_url)
                        <img src="{{ $business->logo_url }}" alt="{{ $business->business_name }}">
                    @else
                        {{ strtoupper(substr($business->business_name, 0, 2)) }}
                    @endif
                </div>
                <div>
                    <div style="display:flex;align-items:center;gap:10px;margin-bottom:8px;">
                        <span class="verified-pill">✓ Verified Legal Exporter</span>
                        <span style="font-size:12px;color:rgba(255,255,255,0.75);">{{ $business->business_type }}</span>
                    </div>
                    <h1 style="margin:0;font-family:var(--serif);font-size:clamp(30px,4vw,46px);font-weight:400;">{{ $business->business_name }}</h1>
                    <p style="margin:6px 0 0;color:rgba(255,255,255,0.76);font-size:14px;">{{ $business->country }} · {{ $business->address }}</p>
                </div>
            </div>
            <div>
                @if($products->isNotEmpty())
                    @auth
                        @if(auth()->user()->isBuyer())
                            <a class="button button-brass" href="{{ route('buyer.inquiries.create', ['exporter_id' => $business->id]) }}">Request Quotation dari Perusahaan Ini ↗</a>
                        @endif
                    @else
                        <a class="button button-brass" href="{{ route('login', ['redirect_to' => '/buyer/inquiries/create?exporter_id=' . $business->id]) }}">Request Quotation ↗</a>
                    @endauth
                @endif
            </div>
        </div>
    </section>

    <main class="container">
        <section class="company-info-grid">
            <div class="info-panel">
                <p class="eyebrow">Profil Perusahaan</p>
                <h2 style="font-family:var(--serif);font-size:28px;font-weight:400;color:var(--forest);margin:10px 0 14px;">Tentang {{ $business->business_name }}</h2>
                <p style="color:var(--muted);font-size:14px;line-height:1.8;margin:0 0 24px;">{{ $business->description ?: 'Perusahaan eksportir resmi komoditas kelapa sawit Indonesia yang telah terverifikasi di platform PalmTrade.' }}</p>

                <h3 style="font-size:15px;color:var(--forest);margin-bottom:12px;">Sertifikat &amp; Dokumen Publik Terverifikasi</h3>
                @if($business->documents->isNotEmpty())
                    <div style="display:flex;flex-direction:column;gap:8px;">
                        @foreach($business->documents as $doc)
                            <div style="display:flex;justify-content:space-between;align-items:center;padding:12px 14px;border:1px solid var(--line);border-radius:4px;background:#fcfcfa;">
                                <div>
                                    <strong style="color:var(--forest);font-size:13px;">{{ $doc->title }}</strong>
                                    <div style="font-size:11px;color:var(--muted);">{{ $doc->document_type }} · Verified</div>
                                </div>
                                <a class="button button-quiet" style="min-height:34px;font-size:11px;" href="{{ route('documents.public.download', $doc) }}">Unduh ↓</a>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p style="font-size:13px;color:var(--muted);">Sertifikat legalitas telah diperiksa Admin PalmTrade. Dokumen tambahan dapat diminta melalui RFQ.</p>
                @endif
            </div>

            <aside class="info-panel">
                <h3 style="font-family:var(--serif);font-size:22px;font-weight:400;color:var(--forest);margin:0 0 14px;">Informasi Bisnis &amp; Verifikasi</h3>
                <div class="info-row"><span style="color:var(--muted);">Status Verifikasi</span><strong style="color:var(--green);">Verified by Admin</strong></div>
                <div class="info-row"><span style="color:var(--muted);">Nomor Legalitas</span><strong>{{ $business->legal_number ?? 'Terverifikasi' }}</strong></div>
                <div class="info-row"><span style="color:var(--muted);">Negara</span><strong>{{ $business->country }}</strong></div>
                <div class="info-row"><span style="color:var(--muted);">Email Bisnis</span><strong>{{ $business->business_email ?? '-' }}</strong></div>
                <div class="info-row"><span style="color:var(--muted);">Telepon Bisnis</span><strong>{{ $business->business_phone ?? '-' }}</strong></div>
                @if($business->website)
                    <div class="info-row"><span style="color:var(--muted);">Website</span><a class="text-link" href="{{ $business->website }}" target="_blank" rel="noopener">{{ $business->website }}</a></div>
                @endif
                <div class="info-row"><span style="color:var(--muted);">Alamat</span><strong style="text-align:right;max-width:210px;">{{ $business->address }}</strong></div>
            </aside>
        </section>

        <section style="padding:10px 0 60px;">
            <div class="section-top">
                <div>
                    <p class="eyebrow">Produk Eksportir</p>
                    <h2 class="section-title">Katalog Produk {{ $business->business_name }}</h2>
                </div>
            </div>
            @if($products->isNotEmpty())
                <div class="product-grid">
                    @foreach($products as $product)
                        <article class="product-card">
                            <a class="product-image" href="{{ route('products.show', $product) }}">
                                <img src="{{ $product->image_url }}" alt="{{ $product->name }}">
                            </a>
                            <div class="product-body">
                                <p class="product-category">{{ $product->category?->name }}</p>
                                <h3 class="product-name">{{ $product->name }}</h3>
                                <p class="product-desc">{{ \Illuminate\Support\Str::limit($product->description, 95) }}</p>
                                <div class="product-bottom">
                                    <span class="product-meta">
                                        MOQ {{ rtrim(rtrim(number_format((float) $product->moq, 2), '0'), '.') }} {{ $product->price_unit }}
                                        <strong>{{ $product->formatted_price }} / {{ $product->price_unit }}</strong>
                                    </span>
                                    <a class="text-link" href="{{ route('products.show', $product) }}">View Details →</a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                <x-empty-state title="Belum ada produk aktif" description="Perusahaan ini belum mempublikasikan produk di katalog." />
            @endif
        </section>
    </main>
=======
@php
    $words = preg_split('/\s+/', trim($business->business_name)) ?: [];
    $ignored = ['pt', 'cv', 'ud', 'pd', 'tbk', 'tbk.', 'ltd', 'pte', 'inc', 'corp'];
    $core = array_values(array_filter($words, fn (string $w) => ! in_array(strtolower(rtrim($w, '.,')), $ignored, true)));
    $src = count($core) >= 1 ? $core : $words;
    $monogram = count($src) >= 2 ? strtoupper(substr($src[0], 0, 1).substr($src[1], 0, 1)) : strtoupper(substr($src[0] ?? 'EX', 0, 2));
@endphp

<section class="page-hero">
    <div class="container-shell flex items-center justify-between gap-6 flex-wrap">
        <div class="flex items-center gap-5">
            <div class="w-16 h-16 rounded-[10px] bg-white/10 border border-white/20 grid place-items-center text-[22px] font-mono-num font-bold text-accent-500 overflow-hidden shrink-0">
                @if($business->logo_url)
                    <img src="{{ $business->logo_url }}" alt="{{ $business->business_name }}" class="w-full h-full object-cover">
                @else
                    {{ $monogram }}
                @endif
            </div>
            <div>
                <div class="flex items-center gap-2.5 mb-2">
                    <span class="verified-pill">{{ __('exporter.verified_legal') }}</span>
                    <span class="text-[13px] text-white/75">{{ $business->business_type }}</span>
                </div>
                <h1 class="!m-0 !text-[32px] lg:!text-[40px]">{{ $business->business_name }}</h1>
                <p class="mt-1.5 !text-[14px]">{{ $business->country }} · {{ $business->address }}</p>
            </div>
        </div>
        <div>
            @if($products->isNotEmpty())
                @auth
                    @if(auth()->user()->isBuyer())
                        <a class="btn btn-accent" href="{{ route('buyer.inquiries.create', ['exporter_id' => $business->id]) }}">{{ __('exporter.request_from_company') }}</a>
                    @endif
                @else
                    <a class="btn btn-accent" href="{{ route('login', ['redirect_to' => '/buyer/inquiries/create?exporter_id=' . $business->id]) }}">{{ __('product.request_rfq') }}</a>
                @endauth
            @endif
        </div>
    </div>
</section>

<main class="container-shell py-12">
    <section class="grid grid-cols-1 lg:grid-cols-[1.35fr_0.65fr] gap-8 pb-12">
        <div class="card p-6 mb-0">
            <p class="eyebrow">{{ __('exporter.profile_eyebrow') }}</p>
            <h2 class="text-[24px] font-bold text-ink mt-2 mb-3">{{ __('exporter.about_company', ['name' => $business->business_name]) }}</h2>
            <p class="text-[15px] text-muted leading-[1.7] mb-6">{{ $business->description ?: __('exporter.default_desc') }}</p>

            <h3 class="text-[16px] font-bold text-ink mb-3">{{ __('exporter.public_certs') }}</h3>
            @if($business->documents->isNotEmpty())
                <div class="space-y-2.5">
                    @foreach($business->documents as $doc)
                        <div class="flex justify-between items-center p-3.5 border border-border rounded-[8px] bg-surface-subtle">
                            <div>
                                <strong class="text-[14px] text-ink">{{ $doc->title }}</strong>
                                <div class="text-[12px] text-muted">{{ $doc->document_type }} · {{ pt_status($doc->verification_status) }}</div>
                            </div>
                            <a class="btn btn-secondary btn-sm" href="{{ route('documents.public.download', $doc) }}">{{ __('common.download') }}</a>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-[14px] text-muted">{{ __('exporter.certs_fallback') }}</p>
            @endif
        </div>

        <aside class="card p-6 mb-0 h-fit">
            <h3 class="text-[20px] font-bold text-ink mb-4">{{ __('exporter.business_info') }}</h3>
            <div class="divide-y divide-border text-[13px]">
                <div class="py-2.5 flex justify-between gap-3"><span class="text-muted">{{ __('exporter.verification_status') }}</span><strong class="text-status-success">{{ __('common.verified_admin') }}</strong></div>
                <div class="py-2.5 flex justify-between gap-3"><span class="text-muted">{{ __('exporter.legal_number') }}</span><strong class="font-mono-num text-ink">{{ $business->legal_number ?? __('exporter.verified_label') }}</strong></div>
                <div class="py-2.5 flex justify-between gap-3"><span class="text-muted">{{ __('exporter.country') }}</span><strong class="text-ink">{{ $business->country }}</strong></div>
                <div class="py-2.5 flex justify-between gap-3"><span class="text-muted">{{ __('exporter.business_email') }}</span><strong class="text-ink">{{ $business->business_email ?? '-' }}</strong></div>
                <div class="py-2.5 flex justify-between gap-3"><span class="text-muted">{{ __('exporter.business_phone') }}</span><strong class="font-mono-num text-ink">{{ $business->business_phone ?? '-' }}</strong></div>
                @if($business->website)
                    <div class="py-2.5 flex justify-between gap-3"><span class="text-muted">{{ __('exporter.website') }}</span><a class="text-link text-[13px]" href="{{ $business->website }}" target="_blank" rel="noopener">{{ $business->website }}</a></div>
                @endif
                <div class="py-2.5 flex justify-between gap-3"><span class="text-muted">{{ __('exporter.address') }}</span><strong class="text-right max-w-[210px] text-ink">{{ $business->address }}</strong></div>
            </div>
        </aside>
    </section>

    <section class="pt-4 pb-10">
        <div class="section-top">
            <div>
                <p class="eyebrow">{{ __('nav.products') }}</p>
                <h2 class="section-title">{{ __('exporter.catalog_title', ['name' => $business->business_name]) }}</h2>
            </div>
        </div>
        @if($products->isNotEmpty())
            <div class="product-grid">
                @foreach($products as $product)
                    <article class="product-card">
                        <a class="product-image" href="{{ route('products.show', $product) }}">
                            <img src="{{ $product->image_url }}" alt="{{ $product->name }}">
                        </a>
                        <div class="product-body">
                            <p class="product-category">{{ $product->category?->name }}</p>
                            <h3 class="product-name">{{ $product->name }}</h3>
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
            <x-empty-state :title="__('exporter.no_active_products')" :description="__('exporter.no_active_products_desc')" />
        @endif
    </section>
</main>
>>>>>>> e97a005 (update penampilan)
@endsection
