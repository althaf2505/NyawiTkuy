@extends('layouts.public')

@section('content')
<<<<<<< HEAD
<style>
    .process-list{display:grid;grid-template-columns:repeat(2,1fr);gap:1px;background:var(--line);border:1px solid var(--line)}
    .process-list article{padding:31px;background:white}
    .process-list strong{display:block;margin-bottom:10px;color:var(--brass);font:400 30px var(--serif)}
    .process-list h2{margin:0 0 8px;color:var(--forest);font-size:17px}
    .process-list p{margin:0;color:var(--muted);font-size:13px;line-height:1.7}
    @media(max-width:620px){.process-list{grid-template-columns:1fr}}
</style>
<main>
    <section class="page-hero">
        <div class="container">
            <p class="eyebrow" style="color:#d9bd8b">Export Process</p>
            <h1>8 Tahapan Perdagangan &amp; Ekspor Kelapa Sawit di PalmTrade.</h1>
            <p>Alur transaksi B2B dirancang terstruktur mulai dari penemuan produk dan perusahaan eksportir hingga penyelesaian pengiriman kargo di pelabuhan tujuan.</p>
=======
<main>
    <section class="page-hero">
        <div class="container-shell">
            <p class="eyebrow">{{ __('public.process_eyebrow') }}</p>
            <h1>{{ __('public.process_hero_title') }}</h1>
            <p>{{ __('public.process_hero_desc') }}</p>
>>>>>>> e97a005 (update penampilan)
        </div>
    </section>

    <section class="section">
<<<<<<< HEAD
        <div class="container">
            <div class="process-list">
                <article><strong>01</strong><h2>Find Products</h2><p>Buyer menjelajahi katalog produk dari berbagai eksportir terverifikasi dengan filter kategori, perusahaan, negara asal, dan harga indikatif.</p></article>
                <article><strong>02</strong><h2>Send Inquiry</h2><p>Buyer login atau mendaftar, lalu mengirimkan Request for Quotation (RFQ) langsung kepada perusahaan eksportir pemilik produk pilihan.</p></article>
                <article><strong>03</strong><h2>Receive Quotation</h2><p>Eksportir meninjau kebutuhan volume dan pelabuhan tujuan, lalu menerbitkan Quotation resmi beserta Incoterms dan syarat pembayaran.</p></article>
                <article><strong>04</strong><h2>Negotiate</h2><p>Buyer dan Eksportir melakukan negosiasi harga dan kuantitas secara bertahap dengan riwayat versi penawaran yang tercatat rapi.</p></article>
                <article><strong>05</strong><h2>Confirm Order</h2><p>Ketika quotation atau counter-offer disetujui, sistem otomatis menerbitkan Order unik dan Invoice berdasarkan harga kesepakatan final.</p></article>
                <article><strong>06</strong><h2>Make Payment</h2><p>Buyer melakukan transfer bank manual ke rekening tujuan resmi yang dikelola Admin dan mengunggah bukti transfer untuk diverifikasi Admin.</p></article>
                <article><strong>07</strong><h2>Export Processing</h2><p>Setelah pembayaran terverifikasi Admin, Eksportir memproses kargo dan mengunggah dokumen ekspor (Bill of Lading, Commercial Invoice, Packing List, COO).</p></article>
                <article><strong>08</strong><h2>Shipment Tracking</h2><p>Eksportir memperbarui lokasi dan status pengapalan secara berkala hingga kargo diterima dan pesanan dinyatakan selesai.</p></article>
=======
        <div class="container-shell">
            <div class="grid-2">
                @for($i = 1; $i <= 8; $i++)
                    <article class="card p-7 mb-0">
                        <span class="font-mono-num text-[24px] font-bold text-accent-500 block mb-2">{{ str_pad((string) $i, 2, '0', STR_PAD_LEFT) }}</span>
                        <h2 class="text-[18px] font-bold text-ink mb-2">{{ __("public.process_step_{$i}_title") }}</h2>
                        <p class="text-[14px] text-muted leading-[1.7] m-0">{{ __("public.process_step_{$i}_desc") }}</p>
                    </article>
                @endfor
>>>>>>> e97a005 (update penampilan)
            </div>
        </div>
    </section>
</main>
@endsection
