@extends('layouts.public')

@section('content')
<<<<<<< HEAD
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
=======
<section class="page-hero">
    <div class="container-shell">
        <p class="eyebrow">{{ __('exporter.dir_eyebrow') }}</p>
        <h1>{{ __('exporter.dir_title') }}</h1>
        <p>{{ __('exporter.dir_desc') }}</p>
    </div>
</section>

<main class="container-shell py-12 pb-20">
    <form class="card p-4 grid grid-cols-1 md:grid-cols-[1.6fr_1fr_auto] gap-3 items-center mb-7" method="GET" action="{{ route('exporters.index') }}">
        <input class="form-input" type="search" name="q" value="{{ $search }}" placeholder="{{ __('exporter.search_placeholder') }}">
        <select class="form-select" name="country">
            <option value="">{{ __('exporter.all_countries') }}</option>
            @foreach($countries as $c)
                <option value="{{ $c }}" @selected($country === $c)>{{ $c }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-primary">{{ __('exporter.search_btn') }}</button>
    </form>

    @if($exporters->isNotEmpty())
        <div class="grid-3">
            @foreach($exporters as $exp)
                @php
                    $words = preg_split('/\s+/', trim($exp->business_name)) ?: [];
                    $ignored = ['pt', 'cv', 'ud', 'pd', 'tbk', 'tbk.', 'ltd', 'pte', 'inc', 'corp'];
                    $core = array_values(array_filter($words, fn (string $w) => ! in_array(strtolower(rtrim($w, '.,')), $ignored, true)));
                    $src = count($core) >= 1 ? $core : $words;
                    $monogram = count($src) >= 2 ? strtoupper(substr($src[0], 0, 1).substr($src[1], 0, 1)) : strtoupper(substr($src[0] ?? 'EX', 0, 2));
                @endphp
                <article class="card p-6 mb-0 flex flex-col gap-3">
                    <div class="flex items-center gap-3.5">
                        <div class="w-12 h-12 rounded-[8px] bg-primary-900 text-accent-500 font-mono-num font-bold text-[15px] grid place-items-center overflow-hidden shrink-0">
                            @if($exp->logo_url)
                                <img src="{{ $exp->logo_url }}" alt="{{ $exp->business_name }}" class="w-full h-full object-cover">
                            @else
                                {{ $monogram }}
                            @endif
                        </div>
                        <div>
                            <span class="verified-pill">{{ __('common.verified') }}</span>
                            <h2 class="mt-1 text-[18px] font-bold text-ink leading-snug">{{ $exp->business_name }}</h2>
                        </div>
                    </div>
                    <div class="text-[13px] text-muted">
                        <strong class="text-ink">{{ $exp->country }}</strong> · {{ $exp->business_type }}
                        <div class="mt-1">{{ \Illuminate\Support\Str::limit($exp->address, 70) }}</div>
                    </div>
                    <p class="text-[14px] text-muted leading-[1.6] flex-1">{{ \Illuminate\Support\Str::limit($exp->description, 115) }}</p>
                    <div class="flex justify-between items-center pt-3.5 border-t border-border">
                        <span class="font-mono-num text-[13px] font-semibold text-primary-900">{{ __('common.active_products_count', ['count' => pt_number($exp->products_count)]) }}</span>
                        <a class="btn btn-secondary btn-sm" href="{{ route('exporters.show', $exp) }}">{{ __('landing.view_profile') }}</a>
                    </div>
                </article>
            @endforeach
        </div>
    @else
        <x-empty-state :title="__('exporter.not_found_title')" :description="__('exporter.not_found_desc')" :actionUrl="route('exporters.index')" :actionLabel="__('exporter.view_all')" />
    @endif
</main>
>>>>>>> e97a005 (update penampilan)
@endsection
