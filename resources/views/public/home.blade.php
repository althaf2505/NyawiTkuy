@extends('layouts.public')

@section('content')
<<<<<<< HEAD
    <style>
        .hero { position:relative; min-height:600px; display:flex; align-items:end; overflow:hidden; color:white; background:var(--forest); }
        .hero-media { position:absolute; inset:0; background:linear-gradient(90deg,rgb(10 42 30 / .9) 0%,rgb(10 42 30 / .72) 52%,rgb(10 42 30 / .24) 100%),url('{{ asset('images/why-palm-plantation.jpg') }}') center/cover; }
        .hero .container { position:relative; padding-bottom:76px; padding-top:84px; }
        .hero-label { display:inline-flex; gap:9px; align-items:center; padding:8px 12px; border:1px solid rgb(255 255 255 / .28); color:rgb(255 255 255 / .88); font-size:10px; letter-spacing:.12em; text-transform:uppercase; }
        .hero-label i { width:6px; height:6px; border-radius:50%; background:var(--brass); }
        .hero h1 { max-width:800px; margin:20px 0; font-family:var(--serif); font-size:clamp(44px,6.5vw,76px); font-weight:400; letter-spacing:-.05em; line-height:.96; }
        .hero-copy { max-width:600px; margin:0 0 28px; color:rgb(255 255 255 / .82); font-size:16px; line-height:1.75; }
        .hero-actions { display:flex; flex-wrap:wrap; gap:12px; }
        .stats-bar { display:grid; grid-template-columns:repeat(4,1fr); background:white; border:1px solid var(--line); margin-top:-36px; position:relative; z-index:3; box-shadow:0 12px 30px rgb(18 60 46 / .07); }
        .stat-box { padding:24px 26px; border-right:1px solid var(--line); }
        .stat-box:last-child { border-right:0; }
        .stat-box strong { display:block; font-family:var(--serif); font-size:34px; font-weight:400; color:var(--forest); line-height:1.1; }
        .stat-box span { font-size:11px; color:var(--muted); text-transform:uppercase; letter-spacing:.08em; font-weight:700; }
        .overview { display:grid; grid-template-columns:1fr 1.2fr; gap:64px; padding:92px 0; }
        .capabilities { display:grid; grid-template-columns:1fr 1fr; border-top:1px solid var(--line); border-left:1px solid var(--line); }
        .capability { padding:24px; border-right:1px solid var(--line); border-bottom:1px solid var(--line); background:white; }
        .capability h3 { margin:14px 0 6px; color:var(--forest); font-size:14px; }
        .capability p { margin:0; color:var(--muted); font-size:12px; line-height:1.65; }
        .product-section { background:#eff2ec; }
        .exporter-grid { display:grid; grid-template-columns:repeat(4,1fr); gap:18px; }
        .exporter-card { background:white; border:1px solid var(--line); padding:22px; border-radius:4px; display:flex; flex-direction:column; gap:10px; }
        .exporter-avatar { width:44px; height:44px; border-radius:4px; background:var(--forest); color:white; display:grid; place-items:center; font-weight:800; font-size:14px; overflow:hidden; }
        .exporter-avatar img { width:100%; height:100%; object-fit:cover; }
        .exporter-card h3 { margin:0; font-family:var(--serif); font-size:20px; font-weight:400; color:var(--forest); }
        .exporter-card p { margin:0; font-size:12px; color:var(--muted); line-height:1.6; flex:1; }
        .steps { display:grid; grid-template-columns:repeat(4,1fr); gap:1px; background:var(--line); border:1px solid var(--line); margin-top:34px; }
        .step { background:white; padding:26px; }
        .step-num { color:var(--brass); font-family:var(--serif); font-size:24px; margin:0 0 10px; }
        .step h3 { margin:0 0 6px; color:var(--forest); font-size:14px; }
        .step p { margin:0; color:var(--muted); font-size:12px; line-height:1.6; }
        .dual-cta { display:grid; grid-template-columns:1fr 1fr; gap:20px; margin-top:70px; }
        .cta-panel { padding:46px; border-radius:4px; }
        .cta-buyer { background:var(--forest); color:white; }
        .cta-exporter { background:var(--brass); color:white; }
        .cta-panel h2 { font-family:var(--serif); font-size:32px; font-weight:400; margin:10px 0 12px; line-height:1.1; }
        .cta-panel p { font-size:13px; opacity:.86; line-height:1.7; margin:0 0 22px; }
        @media (max-width:960px) { .stats-bar,.exporter-grid,.steps { grid-template-columns:1fr 1fr; } .overview,.dual-cta { grid-template-columns:1fr; } }
        @media (max-width:540px) { .stats-bar,.exporter-grid,.steps,.capabilities { grid-template-columns:1fr; } .stat-box { border-right:0; border-bottom:1px solid var(--line); } }
    </style>

    <main>
        <section class="hero">
            <div class="hero-media"></div>
            <div class="container reveal">
                <span class="hero-label"><i></i> Multi-Exporter B2B Palm Oil Marketplace · Indonesia</span>
                <h1>Pasar Ekspor Kelapa Sawit Indonesia.<br>Terverifikasi &amp; Terintegrasi.</h1>
                <p class="hero-copy">PalmTrade mempertemukan perusahaan eksportir kelapa sawit terkemuka di Indonesia dengan pembeli internasional dalam satu platform terstruktur—dari katalog, RFQ, negosiasi harga, hingga verifikasi pembayaran dan pelacakan pengapalan.</p>
                <div class="hero-actions">
                    <a class="button button-brass" href="{{ route('products.index') }}">Explore Products ↗</a>
                    <a class="button button-ghost" href="{{ route('register.exporter') }}">Become an Exporter</a>
=======
@php
    $fallbackBoard = collect([
        [
            'name' => 'Crude Palm Oil (CPO) Grade A',
            'sku' => 'PLM-CPO-001',
            'hs_code' => '1511.10.00',
            'port' => 'Panjang, ID',
            'price' => 885.00,
            'currency' => 'USD',
            'unit' => 'MT',
            'moq' => 100,
            'updated_at' => now(),
            'url' => route('products.index'),
        ],
        [
            'name' => 'RBD Palm Oil',
            'sku' => 'SIMP-RPO-001',
            'hs_code' => '1511.90.40',
            'port' => 'Tanjung Priok, ID',
            'price' => 945.00,
            'currency' => 'USD',
            'unit' => 'MT',
            'moq' => 100,
            'updated_at' => now(),
            'url' => route('products.index'),
        ],
        [
            'name' => 'RBD Palm Olein CP8',
            'sku' => 'BM-RPO-002',
            'hs_code' => '1511.90.36',
            'port' => 'Belawan, ID',
            'price' => 935.00,
            'currency' => 'USD',
            'unit' => 'MT',
            'moq' => 80,
            'updated_at' => now(),
            'url' => route('products.index'),
        ],
        [
            'name' => 'Sumatra Crude Palm Oil (CPO)',
            'sku' => 'BM-CPO-001',
            'hs_code' => '1511.10.00',
            'port' => 'Belawan, ID',
            'price' => 875.00,
            'currency' => 'USD',
            'unit' => 'MT',
            'moq' => 150,
            'updated_at' => now(),
            'url' => route('products.index'),
        ],
        [
            'name' => 'Indonesian Palm Kernel (PK)',
            'sku' => 'PLM-PK-002',
            'hs_code' => '1207.10.10',
            'port' => 'Panjang, ID',
            'price' => 540.00,
            'currency' => 'USD',
            'unit' => 'MT',
            'moq' => 50,
            'updated_at' => now(),
            'url' => route('products.index'),
        ],
    ]);

    $boardRows = $priceBoardRows->isNotEmpty() ? $priceBoardRows : $fallbackBoard;
@endphp

<main class="bg-bg text-ink">
    {{-- 1. HERO LEBAR PENUH DENGAN OVERLAY HIJAU GELAP --}}
    <section class="relative overflow-hidden bg-primary-900 text-white">
        <div
            class="absolute inset-0 bg-cover bg-center"
            style="background-image: linear-gradient(95deg, var(--color-overlay-dark) 0%, var(--color-overlay-mid) 50%, var(--color-overlay-soft) 100%), url('{{ asset('images/hero-palm-tanker-sunset.jpg') }}');"
            aria-hidden="true"
        ></div>

        <div class="container-shell relative z-10 pt-16 pb-28 sm:pt-20 sm:pb-32 lg:pt-24 lg:pb-36">
            <div class="max-w-[680px]">
                <h1 class="text-[36px] sm:text-[48px] lg:text-[56px] font-bold leading-[1.08] tracking-[-0.025em] text-white">
                    <span class="block">{{ __('landing.hero_line_1') }}</span>
                    <span class="block mt-1">
                        <span>{{ __('landing.hero_line_2_prefix') }}</span>
                        <span class="text-accent-500">{{ __('landing.hero_line_2_accent') }}</span>
                    </span>
                </h1>

                <p class="mt-5 text-[15px] sm:text-[16px] leading-[1.68] text-white/85 max-w-[580px]">
                    {{ __('landing.hero_subtitle') }}
                </p>

                <div class="mt-8 flex flex-wrap items-center gap-5">
                    <a href="{{ route('products.index') }}" class="btn btn-primary">
                        {{ __('landing.hero_cta_primary') }}
                    </a>
                    <a href="{{ route('register.exporter') }}" class="btn btn-accent">
                        {{ __('landing.hero_cta_secondary') }}
                    </a>
>>>>>>> e97a005 (update penampilan)
                </div>
            </div>
        </div>
    </section>

<<<<<<< HEAD
        <div class="container">
            <section class="stats-bar reveal">
                <div class="stat-box">
                    <strong>{{ $stats['exporters'] }}</strong>
                    <span>Verified Exporters</span>
                </div>
                <div class="stat-box">
                    <strong>{{ $stats['products'] }}</strong>
                    <span>Approved Products</span>
                </div>
                <div class="stat-box">
                    <strong>{{ $stats['categories'] }}</strong>
                    <span>Commodity Categories</span>
                </div>
                <div class="stat-box">
                    <strong>{{ $stats['orders'] }}</strong>
                    <span>Trade Orders</span>
                </div>
            </section>
        </div>

        <section class="container overview reveal">
            <div>
                <p class="eyebrow">Platform Overview</p>
                <h2 class="section-title">Satu katalog terpusat, banyak perusahaan eksportir resmi.</h2>
                <p class="section-copy">Setiap perusahaan eksportir memiliki profil legalitas, dokumen sertifikasi, dan lini produk sendiri. Buyer memilih eksportir secara langsung dan mengajukan Request for Quotation (RFQ) tanpa percampuran transaksi antarperusahaan.</p>
            </div>
            <div class="capabilities">
                <article class="capability">
                    <h3>Multi-Exporter Verification</h3>
                    <p>Setiap eksportir melewati pemeriksaan NIB, SIUP, dan dokumen legalitas oleh Admin sebelum produk dipublikasikan.</p>
                </article>
                <article class="capability">
                    <h3>Direct RFQ &amp; Negotiation</h3>
                    <p>Harga katalog bersifat indikatif. Harga kontrak final dirumuskan melalui quotation dan negosiasi dua arah.</p>
                </article>
                <article class="capability">
                    <h3>Admin Payment Verification</h3>
                    <p>Pembayaran transfer bank manual diverifikasi secara ketat oleh Admin dengan bukti transfer sebelum ekspor diproses.</p>
                </article>
                <article class="capability">
                    <h3>End-to-End Export Tracking</h3>
                    <p>Eksportir mengunggah dokumen B/L, COO, dan memperbarui status pengapalan hingga kargo tiba di pelabuhan tujuan.</p>
                </article>
            </div>
        </section>

        <section class="section product-section">
            <div class="container reveal">
                <div class="section-top">
                    <div>
                        <p class="eyebrow">Featured Products</p>
                        <h2 class="section-title">Komoditas sawit dari eksportir terverifikasi.</h2>
                    </div>
                    <a class="text-link" href="{{ route('products.index') }}">Lihat Semua Produk →</a>
=======
    {{-- 2. STRIP FITUR HIJAU GELAP MELAYANG DI TEPI BAWAH HERO (4 KOLOM) --}}
    <section class="relative z-20 -mt-14 sm:-mt-16" aria-label="{{ __('landing.feat_1_title') }}">
        <div class="container-shell">
            <div class="bg-primary-900 text-white rounded-[12px] border border-white/15 shadow-[var(--shadow-md)] grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 divide-y sm:divide-y-0 lg:divide-x divide-white/15">
                <div class="p-6 flex items-start gap-4 sm:border-b sm:border-r lg:border-b-0 lg:border-r-0 border-white/15">
                    <span class="shrink-0 mt-0.5 text-accent-500" aria-hidden="true">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none">
                            <path d="M12 3 4.5 6v5.5c0 4.6 3.2 8.7 7.5 9.8 4.3-1.1 7.5-5.2 7.5-9.8V6L12 3Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>
                            <path d="m9 12 2 2 4-4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                    <div>
                        <h2 class="text-[15px] font-semibold text-white">{{ __('landing.feat_1_title') }}</h2>
                        <p class="mt-1 text-[13px] leading-[1.55] text-white/75">{{ __('landing.feat_1_desc') }}</p>
                    </div>
>>>>>>> e97a005 (update penampilan)
                </div>

                <div class="p-6 flex items-start gap-4 sm:border-b lg:border-b-0 border-white/15">
                    <span class="shrink-0 mt-0.5 text-accent-500" aria-hidden="true">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none">
                            <path d="M4 17V7a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2Z" stroke="currentColor" stroke-width="1.5"/>
                            <path d="M8 14.5 11 11.5l2.5 2L17 9.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                    <div>
                        <h2 class="text-[15px] font-semibold text-white">{{ __('landing.feat_2_title') }}</h2>
                        <p class="mt-1 text-[13px] leading-[1.55] text-white/75">{{ __('landing.feat_2_desc') }}</p>
                    </div>
                </div>

                <div class="p-6 flex items-start gap-4 sm:border-r lg:border-r-0 border-white/15">
                    <span class="shrink-0 mt-0.5 text-accent-500" aria-hidden="true">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none">
                            <rect x="3" y="5" width="18" height="14" rx="2" stroke="currentColor" stroke-width="1.5"/>
                            <path d="M3 9.5h18M7 14.5h4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                        </svg>
                    </span>
                    <div>
                        <h2 class="text-[15px] font-semibold text-white">{{ __('landing.feat_3_title') }}</h2>
                        <p class="mt-1 text-[13px] leading-[1.55] text-white/75">{{ __('landing.feat_3_desc') }}</p>
                    </div>
                </div>

                <div class="p-6 flex items-start gap-4">
                    <span class="shrink-0 mt-0.5 text-accent-500" aria-hidden="true">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none">
                            <path d="M3 16.5h18M5 16.5l1.5-5.5h11l1.5 5.5" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>
                            <path d="M9 11V6.5h6V11M4 19.5c2 0 3-.8 4-.8s2 .8 4 .8 3-.8 4-.8 2 .8 4 .8" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                        </svg>
                    </span>
                    <div>
                        <h2 class="text-[15px] font-semibold text-white">{{ __('landing.feat_4_title') }}</h2>
                        <p class="mt-1 text-[13px] leading-[1.55] text-white/75">{{ __('landing.feat_4_desc') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 3. PAPAN HARGA INDIKATIF --}}
    <section class="pt-10 pb-8">
        <div class="container-shell">
            <div class="card mb-0">
                <div class="card-header bg-surface-subtle">
                    <div class="flex items-center gap-2.5">
                        <span class="inline-block w-2 h-2 rounded-full bg-status-success" aria-hidden="true"></span>
                        <h2 class="card-title">{{ __('landing.board_title') }}</h2>
                    </div>
                    <div class="flex items-center gap-4 text-[12px] text-muted">
                        <span class="font-mono-num font-medium">{{ __('landing.board_basis') }}</span>
                        <a href="{{ route('products.index') }}" class="text-link text-[13px]">{{ __('landing.board_more') }}</a>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>{{ __('landing.board_col_product') }}</th>
                                <th>{{ __('landing.board_col_port') }}</th>
                                <th class="text-right">{{ __('landing.board_col_price') }}</th>
                                <th class="text-right">{{ __('landing.board_col_moq') }}</th>
                                <th class="text-right">{{ __('landing.board_col_update') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($boardRows as $row)
                                <tr>
                                    <td>
                                        <a href="{{ $row['url'] }}" class="font-semibold text-ink hover:text-primary-700 transition-colors">
                                            {{ $row['name'] }}
                                        </a>
                                        <span class="ml-2 font-mono-num text-[11px] text-muted">HS {{ $row['hs_code'] }}</span>
                                    </td>
                                    <td class="text-muted whitespace-nowrap">{{ $row['port'] }}</td>
                                    <td class="text-right font-mono-num font-semibold text-ink whitespace-nowrap">
                                        {{ pt_money($row['price'], $row['currency']) }}
                                    </td>
                                    <td class="text-right font-mono-num text-muted whitespace-nowrap">
                                        {{ pt_number($row['moq']) }} {{ $row['unit'] }}
                                    </td>
                                    <td class="text-right font-mono-num text-[13px] text-muted whitespace-nowrap">
                                        {{ pt_date($row['updated_at']) }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>

    {{-- 4. TENTANG KAMI (TEKS KIRI + 3 FOTO KANAN) --}}
    <section class="py-12 lg:py-16 bg-surface border-y border-border">
        <div class="container-shell grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
            <div class="lg:col-span-5">
                <h2 class="text-[28px] lg:text-[34px] font-bold tracking-[-0.02em] leading-[1.2] text-ink">
                    {{ __('landing.about_title') }}
                </h2>
                <p class="mt-4 text-[15px] sm:text-[16px] leading-[1.7] text-muted">
                    {{ __('landing.about_p1') }}
                </p>
                <p class="mt-3 text-[15px] leading-[1.7] text-muted">
                    {{ __('landing.about_p2') }}
                </p>
                <div class="mt-7">
                    <a href="{{ route('export-process') }}" class="btn btn-primary">
                        {{ __('landing.about_cta') }}
                    </a>
                </div>
            </div>

            <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-3 gap-5">
                <article>
                    <div class="aspect-[4/3] rounded-[10px] overflow-hidden border border-border bg-primary-100">
                        <img
                            src="{{ asset('images/about-palm-estate.jpg') }}"
                            alt="{{ __('landing.about_card_1_title') }}"
                            class="w-full h-full object-cover"
                            loading="lazy"
                        >
                    </div>
                    <h3 class="mt-3.5 text-[16px] font-bold text-ink">{{ __('landing.about_card_1_title') }}</h3>
                    <p class="mt-1 text-[14px] leading-[1.55] text-muted">{{ __('landing.about_card_1_desc') }}</p>
                </article>

                <article>
                    <div class="aspect-[4/3] rounded-[10px] overflow-hidden border border-border bg-primary-100">
                        <img
                            src="{{ asset('images/about-refinery-tanks.jpg') }}"
                            alt="{{ __('landing.about_card_2_title') }}"
                            class="w-full h-full object-cover"
                            loading="lazy"
                        >
                    </div>
                    <h3 class="mt-3.5 text-[16px] font-bold text-ink">{{ __('landing.about_card_2_title') }}</h3>
                    <p class="mt-1 text-[14px] leading-[1.55] text-muted">{{ __('landing.about_card_2_desc') }}</p>
                </article>

                <article>
                    <div class="aspect-[4/3] rounded-[10px] overflow-hidden border border-border bg-primary-100">
                        <img
                            src="{{ asset('images/about-export-port.jpg') }}"
                            alt="{{ __('landing.about_card_3_title') }}"
                            class="w-full h-full object-cover"
                            loading="lazy"
                        >
                    </div>
                    <h3 class="mt-3.5 text-[16px] font-bold text-ink">{{ __('landing.about_card_3_title') }}</h3>
                    <p class="mt-1 text-[14px] leading-[1.55] text-muted">{{ __('landing.about_card_3_desc') }}</p>
                </article>
            </div>
        </div>
    </section>

    {{-- 5. KATALOG PRODUK: KARTU HORIZONTAL 2-KOLOM FOTO UNIK --}}
    <section class="py-14 lg:py-18">
        <div class="container-shell">
            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4 mb-8">
                <div>
                    <h2 class="text-[28px] lg:text-[34px] font-bold tracking-[-0.02em] text-ink">
                        {{ __('landing.catalog_title') }}
                    </h2>
                    <p class="mt-1.5 text-[15px] text-muted">
                        {{ __('landing.catalog_subtitle') }}
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    <div class="inline-flex border border-border bg-surface rounded-[8px] p-1" role="tablist" aria-label="{{ __('nav.products') }}">
                        <button type="button" class="catalog-filter-btn px-3 py-1.5 text-[13px] font-semibold rounded-[6px] bg-primary-700 text-white cursor-pointer" data-filter="all">{{ __('common.all') }}</button>
                        <button type="button" class="catalog-filter-btn px-3 py-1.5 text-[13px] font-semibold rounded-[6px] text-muted hover:text-ink cursor-pointer" data-filter="crude palm oil">CPO</button>
                        <button type="button" class="catalog-filter-btn px-3 py-1.5 text-[13px] font-semibold rounded-[6px] text-muted hover:text-ink cursor-pointer" data-filter="refined palm oil">RBD Olein</button>
                        <button type="button" class="catalog-filter-btn px-3 py-1.5 text-[13px] font-semibold rounded-[6px] text-muted hover:text-ink cursor-pointer" data-filter="palm kernel">Palm Kernel</button>
                    </div>
                    <a href="{{ route('products.index') }}" class="text-link">{{ __('landing.catalog_all') }}</a>
                </div>
            </div>

            @if($catalogRows->isNotEmpty())
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    @foreach($catalogRows as $item)
                        @php
                            $product = $item['product'];
                            $catName = strtolower($product->category?->name ?? 'crude palm oil');
                            $rfqUrl = auth()->check() && auth()->user()->isBuyer()
                                ? route('buyer.inquiries.create', ['product_id' => $product->id])
                                : route('login', ['redirect_to' => '/buyer/inquiries/create?product_id=' . $product->id]);
                        @endphp
                        <article class="catalog-row bg-surface border border-border rounded-[12px] shadow-[var(--shadow-sm)] overflow-hidden flex flex-col sm:flex-row hover:border-primary-500 transition-colors" data-category="{{ $catName }}">
                            <a href="{{ route('products.show', $product) }}" class="sm:w-48 lg:w-52 h-52 sm:h-auto shrink-0 bg-primary-100 block overflow-hidden">
                                <img
                                    src="{{ $item['image_url'] }}"
                                    alt="{{ $product->name }}"
                                    class="w-full h-full object-cover"
                                    loading="lazy"
                                >
                            </a>
<<<<<<< HEAD
                            <div class="product-body">
                                <p class="product-category">{{ $product->category?->name ?? 'Palm Oil' }}</p>
                                <h3 class="product-name">{{ $product->name }}</h3>
                                <div class="product-exporter">
                                    <span>{{ $product->exporter->business_name }}</span>
                                    <span class="verified-pill">✓ Verified</span>
                                </div>
                                <p class="product-desc">{{ \Illuminate\Support\Str::limit($product->description, 96) }}</p>
                                <div class="product-bottom">
                                    <span class="product-meta">
                                        Indicative · MOQ {{ rtrim(rtrim(number_format((float) $product->moq, 2), '0'), '.') }} {{ $product->price_unit }}
                                        <strong>{{ $product->formatted_price }} / {{ $product->price_unit }}</strong>
                                    </span>
                                    <a class="text-link" href="{{ route('products.show', $product) }}">View Details →</a>
                                </div>
                            </div>
                        </article>
                    @empty
                        <div class="product-card" style="grid-column:1/-1;padding:36px;">
                            <h3 class="product-name">Produk belum tersedia</h3>
                            <p class="product-desc">Belum ada produk yang disetujui Admin untuk tampil di katalog.</p>
                        </div>
                    @endforelse
=======

                            <div class="p-5 flex-1 flex flex-col justify-between">
                                <div>
                                    <div class="flex items-center justify-between gap-2 text-[12px]">
                                        <span class="font-semibold text-primary-700 uppercase tracking-wider">{{ $product->category?->name }}</span>
                                        <span class="font-mono-num text-muted">{{ $item['port'] }}</span>
                                    </div>

                                    <h3 class="mt-1.5 text-[18px] font-bold text-ink leading-snug">
                                        <a href="{{ route('products.show', $product) }}" class="hover:text-primary-700 transition-colors">
                                            {{ $product->name }}
                                        </a>
                                    </h3>

                                    <div class="mt-2 flex flex-wrap items-center gap-2">
                                        <a href="{{ route('exporters.show', $product->exporter) }}" class="text-[13px] font-semibold text-ink hover:text-primary-700">
                                            {{ $product->exporter->business_name }}
                                        </a>
                                        <div class="doc-tooltip-wrap">
                                            <button type="button" class="verified-pill doc-tooltip-trigger" aria-label="{{ $item['tooltip'] }}">
                                                <svg width="11" height="11" viewBox="0 0 12 12" fill="none" aria-hidden="true">
                                                    <path d="M2.5 6.2 4.8 8.5 9.5 3.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                                                </svg>
                                                <span>{{ __('common.verified') }}</span>
                                            </button>
                                            <div class="doc-tooltip-box" role="tooltip">
                                                {{ $item['tooltip'] }}
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mt-3 flex flex-wrap gap-1.5">
                                        @foreach($item['specs_list'] as $specLine)
                                            <span class="px-2 py-1 bg-surface-subtle border border-border text-ink rounded-[6px] font-mono-num text-[11px]">
                                                {{ $specLine }}
                                            </span>
                                        @endforeach
                                    </div>
                                </div>

                                <div class="mt-4 pt-3.5 border-t border-border flex flex-wrap items-center justify-between gap-3">
                                    <div>
                                        <div class="font-mono-num text-[16px] font-bold text-primary-900">
                                            {{ pt_money($product->price, $product->currency, $product->price_unit) }}
                                        </div>
                                        <div class="font-mono-num text-[12px] text-muted">
                                            {{ __('product.moq') }}: {{ pt_number($product->moq) }} {{ $product->price_unit }}
                                        </div>
                                    </div>

                                    <div class="flex items-center gap-3">
                                        <a href="{{ route('products.show', $product) }}" class="text-[13px] font-semibold text-muted hover:text-ink underline underline-offset-2">
                                            {{ __('common.detail') }}
                                        </a>
                                        <a href="{{ $rfqUrl }}" class="btn btn-primary btn-sm">
                                            {{ __('product.request_rfq') }}
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                <x-empty-state :title="__('product.not_found_title')" :description="__('product.not_found_desc')" />
            @endif
        </div>
    </section>

    {{-- 6. EKSPORTIR TERVERIFIKASI (KARTU HORIZONTAL + MONOGRAM UNIK) --}}
    @if($exporterRows->isNotEmpty())
        <section class="py-12 lg:py-16 bg-surface border-y border-border">
            <div class="container-shell">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-7">
                    <div>
                        <h2 class="text-[28px] lg:text-[32px] font-bold tracking-[-0.02em] text-ink">
                            {{ __('landing.exporters_title') }}
                        </h2>
                        <p class="mt-1.5 text-[15px] text-muted">
                            {{ __('landing.exporters_subtitle') }}
                        </p>
                    </div>
                    <a href="{{ route('exporters.index') }}" class="text-link shrink-0">{{ __('landing.exporters_all') }}</a>
                </div>

                <div class="space-y-3.5">
                    @foreach($exporterRows as $expRow)
                        @php $exporter = $expRow['exporter']; @endphp
                        <article class="bg-bg border border-border rounded-[10px] px-5 py-4 grid grid-cols-1 md:grid-cols-[auto_1.5fr_1fr_1.3fr_auto] items-start md:items-center gap-4 hover:border-primary-500 transition-colors">
                            <div class="w-12 h-12 rounded-[8px] bg-primary-900 text-accent-500 font-mono-num text-[15px] font-bold flex items-center justify-center shrink-0 overflow-hidden">
                                @if($exporter->logo_url)
                                    <img src="{{ $exporter->logo_url }}" alt="{{ $exporter->business_name }}" class="w-full h-full object-cover">
                                @else
                                    {{ $expRow['monogram'] }}
                                @endif
                            </div>

                            <div>
                                <div class="flex flex-wrap items-center gap-2">
                                    <a href="{{ route('exporters.show', $exporter) }}" class="text-[17px] font-bold text-ink hover:text-primary-700 transition-colors">
                                        {{ $exporter->business_name }}
                                    </a>
                                    <span class="badge badge-success">{{ __('common.verified') }}</span>
                                </div>
                                <p class="mt-0.5 text-[13px] text-muted">{{ $exporter->business_type }} · {{ \Illuminate\Support\Str::limit($exporter->address, 65) }}</p>
                            </div>

                            <div class="text-[13px]">
                                <div class="font-semibold text-ink">{{ $expRow['port'] }}</div>
                                <div class="mt-0.5 font-mono-num text-[12px] text-muted">
                                    {{ __('common.active_products_count', ['count' => pt_number($exporter->products_count)]) }}
                                </div>
                            </div>

                            <div class="flex flex-wrap items-center gap-1.5">
                                @foreach($expRow['verified_docs'] as $docTag)
                                    <span class="badge badge-primary font-mono-num">
                                        {{ $docTag }}
                                    </span>
                                @endforeach
                            </div>

                            <div class="md:text-right">
                                <a href="{{ route('exporters.show', $exporter) }}" class="text-link text-[14px]">
                                    {{ __('landing.view_profile') }}
                                </a>
                            </div>
                        </article>
                    @endforeach
>>>>>>> e97a005 (update penampilan)
                </div>
            </div>
        </section>
    @endif

<<<<<<< HEAD
        <section class="section">
            <div class="container reveal">
                <div class="section-top">
                    <div>
                        <p class="eyebrow">Featured Exporters</p>
                        <h2 class="section-title">Perusahaan eksportir kelapa sawit terverifikasi.</h2>
                    </div>
                    <a class="text-link" href="{{ route('exporters.index') }}">Direktori Eksportir →</a>
                </div>
                <div class="exporter-grid">
                    @foreach($featuredExporters as $exporter)
                        <article class="exporter-card">
                            <div class="exporter-avatar">
                                @if($exporter->logo_url)
                                    <img src="{{ $exporter->logo_url }}" alt="{{ $exporter->business_name }}">
                                @else
                                    {{ strtoupper(substr($exporter->business_name, 0, 2)) }}
                                @endif
                            </div>
                            <span class="verified-pill" style="align-self:flex-start;">✓ Verified Exporter</span>
                            <h3>{{ $exporter->business_name }}</h3>
                            <p>{{ $exporter->country }} · {{ $exporter->products_count }} Produk Aktif</p>
                            <p>{{ \Illuminate\Support\Str::limit($exporter->description ?? $exporter->address, 90) }}</p>
                            <a class="text-link" href="{{ route('exporters.show', $exporter) }}">View Company →</a>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="section product-section">
            <div class="container reveal">
                <p class="eyebrow">Export Process</p>
                <h2 class="section-title">8 Tahapan Perdagangan B2B di PalmTrade</h2>
                <div class="steps">
                    <article class="step"><p class="step-num">01</p><h3>Find Products</h3><p>Telusuri katalog produk atau pilih perusahaan eksportir terverifikasi.</p></article>
                    <article class="step"><p class="step-num">02</p><h3>Send Inquiry</h3><p>Ajukan RFQ langsung ke perusahaan eksportir pemilik produk.</p></article>
                    <article class="step"><p class="step-num">03</p><h3>Receive Quotation</h3><p>Eksportir menerbitkan penawaran harga, Incoterms, dan syarat bayar.</p></article>
                    <article class="step"><p class="step-num">04</p><h3>Negotiate</h3><p>Lakukan negosiasi harga dan volume hingga tercapai kesepakatan.</p></article>
                    <article class="step"><p class="step-num">05</p><h3>Confirm Order</h3><p>Sistem menerbitkan nomor Order unik dan Invoice resmi.</p></article>
                    <article class="step"><p class="step-num">06</p><h3>Make Payment</h3><p>Transfer manual ke rekening resmi dan unggah bukti untuk verifikasi Admin.</p></article>
                    <article class="step"><p class="step-num">07</p><h3>Export Processing</h3><p>Eksportir memproses kargo dan mengunggah dokumen ekspor (B/L, COO).</p></article>
                    <article class="step"><p class="step-num">08</p><h3>Shipment Tracking</h3><p>Pantau progres pengiriman kapal hingga pesanan selesai.</p></article>
                </div>

                <div class="dual-cta">
                    <div class="cta-panel cta-buyer">
                        <p class="eyebrow" style="color:#d9bd8b;">Untuk Importir &amp; Buyer</p>
                        <h2>Mulai Pengadaan Sawit dari Eksportir Resmi Indonesia.</h2>
                        <p>Daftarkan akun Buyer Anda untuk mengirim RFQ, bernegosiasi langsung dengan eksportir, dan memantau pelayaran kargo.</p>
                        <a class="button button-brass" href="{{ route('register') }}">Daftar Sebagai Buyer →</a>
                    </div>
                    <div class="cta-panel cta-exporter">
                        <p class="eyebrow" style="color:#fff;">Untuk Perusahaan Eksportir</p>
                        <h2>Perluas Jangkauan Ekspor Perusahaan Anda ke Pasar Global.</h2>
                        <p>Daftarkan perusahaan eksportir Anda, unggah dokumen legalitas, tampilkan produk di katalog utama, dan kelola ekspor secara digital.</p>
                        <a class="button" style="background:white;color:var(--forest);" href="{{ route('register.exporter') }}">Gabung Sebagai Eksportir →</a>
                    </div>
                </div>
            </div>
        </section>
    </main>
=======
    {{-- 7. PROSES 8 TAHAP: GARIS WAKTU HORIZONTAL BERSAMBUNG --}}
    <section class="py-16 lg:py-20">
        <div class="container-shell">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-10">
                <div>
                    <h2 class="text-[28px] lg:text-[34px] font-bold tracking-[-0.02em] text-ink">
                        {{ __('landing.flow_title') }}
                    </h2>
                    <p class="mt-1.5 text-[15px] text-muted max-w-[640px]">
                        {{ __('landing.flow_subtitle') }}
                    </p>
                </div>
                <a href="{{ route('export-process') }}" class="text-link shrink-0">{{ __('landing.flow_link') }}</a>
            </div>

            <div class="hidden lg:block relative">
                <div class="absolute top-[17px] left-[24px] right-[24px] h-[2px] bg-border" aria-hidden="true"></div>
                <ol class="grid grid-cols-8 gap-3.5 relative">
                    @for($idx = 0; $idx < 8; $idx++)
                        <li class="flex flex-col">
                            <div class="mb-3">
                                <span class="relative z-10 inline-flex items-center justify-center w-[36px] h-[36px] bg-primary-900 text-accent-500 font-mono-num text-[13px] font-bold rounded-[8px]">
                                    {{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}
                                </span>
                            </div>
                            <h3 class="text-[14px] font-bold text-ink leading-snug">{{ __("landing.step_{$idx}_title") }}</h3>
                            <p class="mt-1 text-[13px] leading-[1.5] text-muted flex-1">{{ __("landing.step_{$idx}_desc") }}</p>
                            <div class="mt-3 pt-2 border-t border-border">
                                <span class="badge badge-neutral font-mono-num">{{ __("landing.step_{$idx}_doc") }}</span>
                            </div>
                        </li>
                    @endfor
                </ol>
            </div>

            <ol class="lg:hidden relative border-l-2 border-border ml-4 pl-6 space-y-6">
                @for($idx = 0; $idx < 8; $idx++)
                    <li class="relative">
                        <span class="absolute -left-[43px] top-0 inline-flex items-center justify-center w-[34px] h-[34px] bg-primary-900 text-accent-500 font-mono-num text-[12px] font-bold rounded-[8px]">
                            {{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}
                        </span>
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <h3 class="text-[15px] font-bold text-ink">{{ __("landing.step_{$idx}_title") }}</h3>
                            <span class="badge badge-neutral font-mono-num">{{ __("landing.step_{$idx}_doc") }}</span>
                        </div>
                        <p class="mt-1 text-[14px] text-muted">{{ __("landing.step_{$idx}_desc") }}</p>
                    </li>
                @endfor
            </ol>
        </div>
    </section>

    {{-- 8. CTA GANDA BUYER / EKSPORTIR DALAM SATU BLOK HIJAU GELAP LEBAR --}}
    <section class="pb-16">
        <div class="container-shell">
            <div class="bg-primary-900 text-white rounded-[12px] shadow-[var(--shadow-sm)] grid grid-cols-1 md:grid-cols-2 divide-y md:divide-y-0 md:divide-x divide-white/15">
                <div class="p-8 lg:p-11 flex flex-col justify-between">
                    <div>
                        <p class="text-[12px] font-bold uppercase tracking-wider text-accent-500">
                            {{ __('landing.cta_buyer_label') }}
                        </p>
                        <h2 class="mt-2.5 text-[24px] lg:text-[28px] font-bold leading-[1.2] text-white">
                            {{ __('landing.cta_buyer_title') }}
                        </h2>
                        <p class="mt-3 text-[15px] text-white/80 leading-[1.65] max-w-[440px]">
                            {{ __('landing.cta_buyer_copy') }}
                        </p>
                    </div>
                    <div class="mt-7">
                        <a href="{{ route('register') }}" class="btn btn-primary">
                            {{ __('landing.cta_buyer_btn') }}
                        </a>
                    </div>
                </div>

                <div class="p-8 lg:p-11 flex flex-col justify-between">
                    <div>
                        <p class="text-[12px] font-bold uppercase tracking-wider text-accent-500">
                            {{ __('landing.cta_exp_label') }}
                        </p>
                        <h2 class="mt-2.5 text-[24px] lg:text-[28px] font-bold leading-[1.2] text-white">
                            {{ __('landing.cta_exp_title') }}
                        </h2>
                        <p class="mt-3 text-[15px] text-white/80 leading-[1.65] max-w-[440px]">
                            {{ __('landing.cta_exp_copy') }}
                        </p>
                    </div>
                    <div class="mt-7">
                        <a href="{{ route('register.exporter') }}" class="btn btn-accent">
                            {{ __('landing.cta_exp_btn') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
>>>>>>> e97a005 (update penampilan)
@endsection

@push('scripts')
<script>
    document.querySelectorAll('.catalog-filter-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
            const filter = btn.getAttribute('data-filter');
            document.querySelectorAll('.catalog-filter-btn').forEach((b) => {
                const isSelected = b === btn;
                b.classList.toggle('bg-primary-700', isSelected);
                b.classList.toggle('text-white', isSelected);
                b.classList.toggle('text-muted', !isSelected);
            });
            document.querySelectorAll('.catalog-row').forEach((row) => {
                const cat = row.getAttribute('data-category') || '';
                const show = filter === 'all' || cat.includes(filter);
                row.style.display = show ? '' : 'none';
            });
        });
    });
</script>
@endpush
