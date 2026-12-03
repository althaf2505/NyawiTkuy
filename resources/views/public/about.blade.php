@extends('layouts.public')

@section('content')
<main>
    <section class="page-hero">
<<<<<<< HEAD
        <div class="container">
            <p class="eyebrow" style="color:#d9bd8b">About PalmTrade</p>
            <h1>Platform Marketplace B2B Ekspor Kelapa Sawit Multi-Eksportir Indonesia.</h1>
            <p>PalmTrade menghubungkan banyak perusahaan eksportir kelapa sawit terverifikasi di Indonesia dengan pembeli dan importir global melalui tata kelola perdagangan digital yang aman, terstruktur, dan akuntabel.</p>
=======
        <div class="container-shell">
            <p class="eyebrow">{{ __('public.about_eyebrow') }}</p>
            <h1>{{ __('public.about_hero_title') }}</h1>
            <p>{{ __('public.about_hero_desc') }}</p>
>>>>>>> e97a005 (update penampilan)
        </div>
    </section>

    <section class="section">
<<<<<<< HEAD
        <div class="container" style="display:grid;grid-template-columns:1fr 1fr;gap:48px;align-items:start;">
            <div>
                <p class="eyebrow">Profil &amp; Visi Misi</p>
                <h2 class="section-title">Infrastruktur Perdagangan Komoditas Terpusat.</h2>
                <p class="section-copy">PalmTrade tidak membatasi perdagangan pada satu penjual tunggal. Setiap produsen, refinery, dan eksportir sawit Indonesia dapat mendaftar, menjalani verifikasi legalitas oleh Admin, dan menawarkan komoditas mereka secara independen kepada buyer dunia.</p>
            </div>
            <div style="display:grid;gap:16px;">
                <div style="background:white;border:1px solid var(--line);padding:24px;border-radius:4px;">
                    <h3 style="margin:0 0 8px;color:var(--forest);font-size:16px;">Visi Platform</h3>
                    <p style="margin:0;color:var(--muted);font-size:13px;line-height:1.7;">Menjadi gerbang perdagangan B2B ekspor kelapa sawit Indonesia yang paling terpercaya, transparan, dan terstandardisasi di pasar internasional.</p>
                </div>
                <div style="background:white;border:1px solid var(--line);padding:24px;border-radius:4px;">
                    <h3 style="margin:0 0 8px;color:var(--forest);font-size:16px;">Misi Utama</h3>
                    <p style="margin:0;color:var(--muted);font-size:13px;line-height:1.7;">Memverifikasi legalitas eksportir secara ketat, menjaga transparansi harga indikatif &amp; negosiasi RFQ, mengamankan verifikasi pembayaran transfer manual, dan menyediakan pelacakan pengapalan hingga pelabuhan tujuan.</p>
                </div>
                <div style="background:white;border:1px solid var(--line);padding:24px;border-radius:4px;">
                    <h3 style="margin:0 0 8px;color:var(--forest);font-size:16px;">Keunggulan Tata Kelola</h3>
                    <p style="margin:0;color:var(--muted);font-size:13px;line-height:1.7;">Pemisahan hak akses tegas antara Exporter, Buyer, dan Admin—termasuk kontrol verifikasi dokumen legalitas, persetujuan produk, dan validasi bukti transfer bank.</p>
=======
        <div class="container-shell grid grid-cols-1 lg:grid-cols-2 gap-12 items-start">
            <div>
                <p class="eyebrow">{{ __('public.about_profile_eyebrow') }}</p>
                <h2 class="section-title">{{ __('public.about_profile_title') }}</h2>
                <p class="section-copy">{{ __('public.about_profile_desc') }}</p>
            </div>
            <div class="space-y-4">
                <div class="card p-6 mb-0">
                    <h3 class="text-[17px] font-bold text-ink mb-2">{{ __('public.about_vision_title') }}</h3>
                    <p class="text-[14px] text-muted leading-[1.7] m-0">{{ __('public.about_vision_desc') }}</p>
                </div>
                <div class="card p-6 mb-0">
                    <h3 class="text-[17px] font-bold text-ink mb-2">{{ __('public.about_mission_title') }}</h3>
                    <p class="text-[14px] text-muted leading-[1.7] m-0">{{ __('public.about_mission_desc') }}</p>
                </div>
                <div class="card p-6 mb-0">
                    <h3 class="text-[17px] font-bold text-ink mb-2">{{ __('public.about_gov_title') }}</h3>
                    <p class="text-[14px] text-muted leading-[1.7] m-0">{{ __('public.about_gov_desc') }}</p>
>>>>>>> e97a005 (update penampilan)
                </div>
            </div>
        </div>
    </section>
</main>
@endsection
