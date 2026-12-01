@extends('layouts.public')

@section('content')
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
                </div>
            </div>
        </section>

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
                </div>
                <div class="product-grid">
                    @forelse($featuredProducts as $product)
                        <article class="product-card">
                            <a class="product-image" href="{{ route('products.show', $product) }}">
                                <img src="{{ $product->image_url }}" alt="{{ $product->name }}">
                            </a>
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
                </div>
            </div>
        </section>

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
@endsection
