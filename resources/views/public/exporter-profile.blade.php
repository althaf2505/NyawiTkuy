@extends('layouts.public')

@section('content')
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
@endsection
