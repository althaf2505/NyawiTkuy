@extends('layouts.public')

@section('content')
    <style>
        .dir-wrap { padding:50px 0 90px; }
        .dir-filters { display:grid; grid-template-columns:1.6fr 1fr auto; gap:10px; padding:14px; background:white; border:1px solid var(--line); border-radius:4px; margin-bottom:28px; }
        .dir-filters input,.dir-filters select { height:42px; padding:0 12px; border:1px solid var(--line); border-radius:4px; font-size:13px; }
        .dir-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:20px; }
        .dir-card { background:white; border:1px solid var(--line); border-radius:4px; padding:24px; display:flex; flex-direction:column; gap:12px; }
        .dir-head { display:flex; align-items:center; gap:14px; }
        .dir-logo { width:52px; height:52px; border-radius:4px; background:var(--forest); color:white; display:grid; place-items:center; font-weight:800; font-size:16px; overflow:hidden; flex-shrink:0; }
        .dir-logo img { width:100%; height:100%; object-fit:cover; }
        @media(max-width:900px) { .dir-grid { grid-template-columns:1fr 1fr; } .dir-filters { grid-template-columns:1fr; } }
        @media(max-width:580px) { .dir-grid { grid-template-columns:1fr; } }
    </style>

    <section class="page-hero">
        <div class="container">
            <p class="eyebrow" style="color:#d9bd8b">Verified Indonesian Exporters</p>
            <h1>Direktori Perusahaan Eksportir Kelapa Sawit.</h1>
            <p>Telusuri profil perusahaan eksportir resmi yang telah lolos verifikasi legalitas oleh Admin PalmTrade. Pilih perusahaan untuk melihat produk dan mengajukan RFQ secara langsung.</p>
        </div>
    </section>

    <main class="container dir-wrap">
        <form class="dir-filters" method="GET" action="{{ route('exporters.index') }}">
            <input type="search" name="q" value="{{ $search }}" placeholder="Cari nama perusahaan eksportir atau jenis usaha...">
            <select name="country">
                <option value="">Semua Negara</option>
                @foreach($countries as $c)
                    <option value="{{ $c }}" @selected($country === $c)>{{ $c }}</option>
                @endforeach
            </select>
            <button type="submit" class="button button-primary">Cari Eksportir</button>
        </form>

        @if($exporters->isNotEmpty())
            <div class="dir-grid">
                @foreach($exporters as $exp)
                    <article class="dir-card">
                        <div class="dir-head">
                            <div class="dir-logo">
                                @if($exp->logo_url)
                                    <img src="{{ $exp->logo_url }}" alt="{{ $exp->business_name }}">
                                @else
                                    {{ strtoupper(substr($exp->business_name, 0, 2)) }}
                                @endif
                            </div>
                            <div>
                                <span class="verified-pill">✓ Verified Exporter</span>
                                <h2 style="margin:4px 0 0;font-family:var(--serif);font-size:21px;font-weight:400;color:var(--forest);">{{ $exp->business_name }}</h2>
                            </div>
                        </div>
                        <div style="font-size:12px;color:var(--muted);">
                            <strong>{{ $exp->country }}</strong> · {{ $exp->business_type }}
                            <div style="margin-top:4px;">{{ \Illuminate\Support\Str::limit($exp->address, 70) }}</div>
                        </div>
                        <p style="margin:0;font-size:13px;color:var(--muted);line-height:1.6;flex:1;">{{ \Illuminate\Support\Str::limit($exp->description, 115) }}</p>
                        <div style="display:flex;justify-content:space-between;align-items:center;padding-top:14px;border-top:1px solid var(--line);">
                            <span style="font-size:12px;font-weight:700;color:var(--forest);">{{ $exp->products_count }} Produk Aktif</span>
                            <a class="button button-quiet" style="min-height:36px;font-size:12px;" href="{{ route('exporters.show', $exp) }}">View Company →</a>
                        </div>
                    </article>
                @endforeach
            </div>
        @else
            <x-empty-state title="Eksportir tidak ditemukan" description="Coba kata kunci pencarian lainnya." :actionUrl="route('exporters.index')" actionLabel="Lihat Semua Eksportir" />
        @endif
    </main>
@endsection
