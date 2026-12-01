@extends('layouts.public')

@section('content')
    <style>
        .catalog { padding:50px 0 90px; }
        .catalog-top { display:flex; align-items:end; justify-content:space-between; gap:24px; margin-bottom:30px; flex-wrap:wrap; }
        .catalog-title { margin:10px 0 0; color:var(--forest); font-family:var(--serif); font-size:48px; font-weight:400; letter-spacing:-.04em; }
        .catalog-copy { max-width:420px; margin:0; color:var(--muted); font-size:13px; line-height:1.75; }
        .filters { display:grid; grid-template-columns:1.5fr 1fr 1fr 1fr .8fr .8fr 1fr auto; gap:8px; padding:14px; margin-bottom:26px; border:1px solid var(--line); background:white; border-radius:4px; }
        .filters input,.filters select { min-width:0; height:42px; padding:0 11px; border:1px solid var(--line); border-radius:4px; outline:0; color:var(--ink); background:white; font-size:12px; }
        .filters input:focus,.filters select:focus { border-color:var(--green); }
        .filters button { height:42px; padding:0 16px; border:0; border-radius:4px; color:white; background:var(--green); font-size:12px; font-weight:700; cursor:pointer; }
        .catalog-result { display:flex; align-items:center; justify-content:space-between; margin-bottom:18px; color:var(--muted); font-size:12px; }
        .clear { color:var(--green); font-weight:800; }
        .pagination { display:flex; flex-wrap:wrap; gap:6px; justify-content:center; margin-top:38px; }
        .pagination a,.pagination span { display:grid; min-width:36px; height:36px; place-items:center; border:1px solid var(--line); background:white; color:var(--forest); font-size:12px; border-radius:4px; }
        .pagination .active { color:white; background:var(--green); border-color:var(--green); }
        @media(max-width:1050px) { .filters { grid-template-columns:1fr 1fr 1fr; } .filters input[name="q"] { grid-column:1/-1; } }
        @media(max-width:580px) { .filters { grid-template-columns:1fr; } .catalog-title { font-size:38px; } }
    </style>

    <main class="container catalog">
        <div class="catalog-top">
            <div>
                <p class="eyebrow">B2B Multi-Exporter Catalog</p>
                <h1 class="catalog-title">Katalog Produk Sawit</h1>
            </div>
            <p class="catalog-copy">Menampilkan produk aktif dari perusahaan eksportir terverifikasi. Harga yang tampil adalah harga indikatif; harga final disepakati melalui Quotation &amp; Negosiasi.</p>
        </div>

        <form class="filters" method="GET" action="{{ route('products.index') }}">
            <input type="search" name="q" value="{{ $filters['search'] }}" placeholder="Cari produk, SKU, atau eksportir...">
            <select name="category" aria-label="Kategori">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->slug }}" @selected($filters['category'] === $cat->slug || $filters['category'] === $cat->name)>{{ $cat->name }}</option>
                @endforeach
            </select>
            <select name="exporter" aria-label="Perusahaan Eksportir">
                <option value="">Semua Eksportir</option>
                @foreach($exporters as $exp)
                    <option value="{{ $exp->id }}" @selected((string)$filters['exporter'] === (string)$exp->id)>{{ $exp->business_name }}</option>
                @endforeach
            </select>
            <select name="origin" aria-label="Negara Asal">
                <option value="">Semua Asal</option>
                @foreach($origins as $orig)
                    <option value="{{ $orig }}" @selected($filters['origin'] === $orig)>{{ $orig }}</option>
                @endforeach
            </select>
            <input type="number" step="0.01" name="min_price" value="{{ $filters['min_price'] }}" placeholder="Min Harga">
            <input type="number" step="0.01" name="max_price" value="{{ $filters['max_price'] }}" placeholder="Max Harga">
            <select name="sort" aria-label="Urutkan">
                <option value="newest" @selected($filters['sort'] === 'newest')>Terbaru</option>
                <option value="name" @selected($filters['sort'] === 'name')>Nama A–Z</option>
                <option value="price_asc" @selected($filters['sort'] === 'price_asc')>Harga Terendah</option>
                <option value="price_desc" @selected($filters['sort'] === 'price_desc')>Harga Tertinggi</option>
            </select>
            <button type="submit">Filter</button>
        </form>

        <div class="catalog-result">
            <span>Menampilkan {{ $products->total() }} produk disetujui</span>
            @if(collect($filters)->filter(fn($v, $k) => $k !== 'sort' && filled($v))->isNotEmpty())
                <a class="clear" href="{{ route('products.index') }}">Reset Filter</a>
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
                            <p class="product-category">{{ $product->category?->name ?? 'Palm Oil' }} · {{ $product->origin_country }}</p>
                            <h2 class="product-name">{{ $product->name }}</h2>
                            <div class="product-exporter">
                                <a href="{{ route('exporters.show', $product->exporter) }}">{{ $product->exporter->business_name }}</a>
                                <span class="verified-pill">✓ Verified</span>
                            </div>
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
            <x-empty-state
                title="Produk tidak ditemukan"
                description="Silakan ubah kata kunci pencarian atau reset filter kategori dan eksportir."
                :actionUrl="route('products.index')"
                actionLabel="Lihat Semua Produk"
            />
        @endif

        @if($products->hasPages())
            <nav class="pagination" aria-label="Navigasi Halaman">
                @foreach($products->getUrlRange(max(1, $products->currentPage() - 2), min($products->lastPage(), $products->currentPage() + 2)) as $page => $url)
                    <a @class(['active' => $page === $products->currentPage()]) href="{{ $url }}">{{ $page }}</a>
                @endforeach
            </nav>
        @endif
    </main>
@endsection
