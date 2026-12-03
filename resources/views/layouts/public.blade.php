<!doctype html>
<html lang="{{ pt_locale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
<<<<<<< HEAD
    <meta name="theme-color" content="#123C2E">
    <title>{{ $title ?? 'PalmTrade | Platform Ekspor Kelapa Sawit B2B Indonesia' }}</title>
    <style>
        :root { --forest:#123C2E; --green:#1D5B43; --sage:#A8B8A0; --ivory:#F7F5EF; --white:#fff; --ink:#202923; --muted:#68736B; --line:#E4E7DF; --brass:#B89455; --serif: Georgia, 'Times New Roman', serif; --sans: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; }
        * { box-sizing:border-box; } html { scroll-behavior:smooth; } body { margin:0; color:var(--ink); background:var(--ivory); font-family:var(--sans); line-height:1.5; } a { color:inherit; text-decoration:none; } button,input,select,textarea { font:inherit; } .container { width:min(1180px, calc(100% - 48px)); margin:auto; } .sr-only { position:absolute; width:1px; height:1px; padding:0; margin:-1px; overflow:hidden; clip:rect(0,0,0,0); white-space:nowrap; border:0; } .eyebrow { display:flex; gap:9px; align-items:center; color:var(--brass); font-size:11px; font-weight:800; letter-spacing:.15em; text-transform:uppercase; } .eyebrow::before { content:''; width:26px; height:1px; background:currentColor; }
        .button { min-height:44px; display:inline-flex; gap:8px; align-items:center; justify-content:center; padding:0 18px; border:1px solid transparent; border-radius:5px; font-size:13px; font-weight:750; transition:transform .18s ease, background .18s ease, border-color .18s ease; cursor:pointer; white-space:nowrap; } .button:hover { transform:translateY(-2px); } .button-primary { color:white; background:var(--green); } .button-primary:hover { background:var(--forest); } .button-brass { color:white; background:var(--brass); } .button-ghost { border-color:rgb(255 255 255 / .4); color:white; } .button-quiet { border-color:var(--line); color:var(--forest); background:white; }
        .site-header { position:sticky; top:0; z-index:20; border-bottom:1px solid var(--line); background:rgb(247 245 239 / .96); backdrop-filter:blur(12px); transition:box-shadow .25s ease; } .site-header.is-scrolled { box-shadow:0 3px 18px rgb(20 45 34 / .06); } .nav-inner { min-height:74px; display:flex; align-items:center; justify-content:space-between; gap:20px; } .brand { display:inline-flex; gap:10px; align-items:center; color:var(--forest); font-size:17px; font-weight:800; letter-spacing:-.04em; flex-shrink:0; } .brand-mark { position:relative; display:grid; width:33px; height:39px; place-items:center; overflow:hidden; color:white; background:var(--forest); clip-path:polygon(50% 0,100% 22%,100% 78%,50% 100%,0 78%,0 22%); font-size:11px; letter-spacing:-.08em; } .brand span:last-child { color:var(--brass); font-weight:500; } .nav-links { display:flex; align-items:center; gap:20px; color:#4d5d54; font-size:12px; font-weight:700; } .nav-links a:not(.button) { transition:color .18s ease; white-space:nowrap; } .nav-links a:not(.button):hover,.nav-links a[aria-current=page] { color:var(--green); } .nav-actions { display:flex; align-items:center; gap:10px; } .menu-toggle { display:none; width:42px; height:42px; border:1px solid var(--line); border-radius:5px; background:white; color:var(--forest); cursor:pointer; }
        .page-hero { padding:72px 0 58px; background:var(--forest); color:white; } .page-hero h1 { max-width:760px; margin:14px 0 13px; font-family:var(--serif); font-size:clamp(38px,5.5vw,66px); font-weight:400; letter-spacing:-.05em; line-height:1.02; } .page-hero p { max-width:640px; margin:0; color:rgb(255 255 255 / .76); font-size:16px; line-height:1.75; }
        .section { padding:88px 0; } .section-top { display:flex; justify-content:space-between; align-items:end; gap:35px; margin-bottom:35px; } .section-title { max-width:700px; margin:12px 0 0; color:var(--forest); font-family:var(--serif); font-size:clamp(30px,4vw,48px); font-weight:400; letter-spacing:-.04em; line-height:1.06; } .section-copy { max-width:480px; margin:13px 0 0; color:var(--muted); font-size:14px; line-height:1.8; }
        .product-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:20px; } .product-card { overflow:hidden; background:white; border:1px solid var(--line); border-radius:4px; transition:transform .25s ease,box-shadow .25s ease; display:flex; flex-direction:column; } .product-card:hover { transform:translateY(-4px); box-shadow:0 17px 35px rgb(18 60 46 / .09); } .product-image { position:relative; display:block; height:245px; overflow:hidden; background:#dfe7dc; } .product-image img { width:100%; height:100%; object-fit:cover; transition:transform .45s ease; } .product-card:hover .product-image img { transform:scale(1.04); } .product-body { padding:22px; flex:1; display:flex; flex-direction:column; } .product-category { margin:0 0 6px; color:var(--brass); font-size:10px; font-weight:800; letter-spacing:.13em; text-transform:uppercase; } .product-name { margin:0; color:var(--forest); font-family:var(--serif); font-size:23px; font-weight:400; letter-spacing:-.03em; line-height:1.2; } .product-exporter { margin:6px 0 10px; font-size:12px; color:var(--green); font-weight:700; display:flex; align-items:center; gap:6px; } .verified-pill { display:inline-flex; align-items:center; gap:3px; padding:2px 7px; border-radius:99px; background:#e8f5e9; color:#1b5e20; font-size:10px; font-weight:700; } .product-desc { margin:0 0 18px; color:var(--muted); font-size:13px; line-height:1.65; flex:1; } .product-bottom { display:flex; align-items:center; justify-content:space-between; gap:12px; padding-top:15px; border-top:1px solid var(--line); } .product-meta { color:var(--muted); font-size:11px; } .product-meta strong { display:block; margin-top:2px; color:var(--ink); font-size:13px; } .text-link { color:var(--green); font-size:12px; font-weight:800; }
        .alert-banner { padding:14px 18px; border-radius:4px; margin:18px 0; font-size:13px; } .alert-success { background:#e8f5e9; border:1px solid #c8e6c9; color:#1b5e20; } .alert-danger { background:#ffebee; border:1px solid #ffcdd2; color:#b71c1c; }
        .site-footer { margin-top:80px; color:#dae5dd; background:var(--forest); } .footer-grid { display:grid; grid-template-columns:1.6fr repeat(3,1fr); gap:42px; padding:65px 0 52px; } .footer-brand { color:white; } .footer-copy { max-width:290px; margin:17px 0 0; color:rgb(255 255 255 / .64); font-size:12px; line-height:1.75; } .footer-heading { margin:4px 0 16px; color:var(--brass); font-size:10px; letter-spacing:.14em; text-transform:uppercase; } .footer-list { display:grid; gap:10px; margin:0; padding:0; list-style:none; color:rgb(255 255 255 / .74); font-size:12px; } .footer-list a:hover { color:white; } .footer-bottom { display:flex; justify-content:space-between; gap:20px; padding:18px 0; border-top:1px solid rgb(255 255 255 / .14); color:rgb(255 255 255 / .5); font-size:11px; }
        .reveal { opacity:0; transform:translateY(18px); transition:opacity .55s ease,transform .55s ease; } .reveal.is-visible { opacity:1; transform:none; } @media (prefers-reduced-motion:reduce) { *,*::before,*::after { scroll-behavior:auto!important; transition-duration:.01ms!important; animation-duration:.01ms!important; } .reveal { opacity:1; transform:none; } }
        @media (max-width:960px) { .container { width:min(100% - 32px,1180px); } .nav-inner { min-height:67px; } .menu-toggle { display:grid; place-items:center; } .nav-links { position:absolute; top:67px; left:0; right:0; display:none; padding:18px; border-bottom:1px solid var(--line); background:var(--ivory); align-items:stretch; flex-direction:column; gap:12px; } .nav-links.is-open { display:flex; } .nav-actions { flex-direction:column; align-items:stretch; } .nav-links .button { width:100%; } .product-grid { grid-template-columns:1fr 1fr; } .footer-grid { grid-template-columns:1fr 1fr; gap:30px; } .footer-grid > :first-child { grid-column:1/-1; } }
        @media (max-width:620px) { .page-hero { padding:52px 0 42px; } .section { padding:58px 0; } .section-top { align-items:start; flex-direction:column; gap:16px; } .product-grid { grid-template-columns:1fr; } .footer-grid { grid-template-columns:1fr; } .footer-bottom { align-items:start; flex-direction:column; } }
    </style>
=======
    <title>{{ $title ?? __('common.app_name').' | '.__('common.tagline') }}</title>
    @if (file_exists(public_path('build/fonts-manifest.json')))
        @fonts
    @endif
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
>>>>>>> e97a005 (update penampilan)
    @stack('styles')
</head>
<body>
    <header class="site-header" data-header>
<<<<<<< HEAD
        <div class="container nav-inner">
            <a class="brand" href="{{ route('home') }}" aria-label="Beranda PalmTrade"><span class="brand-mark">PT</span> Palm<span>Trade</span></a>
            <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="main-navigation" data-menu-toggle><span aria-hidden="true">☰</span><span class="sr-only">Buka menu navigasi</span></button>
            <nav class="nav-links" id="main-navigation" aria-label="Navigasi utama" data-menu>
                <a href="{{ route('home') }}" @if(request()->routeIs('home')) aria-current="page" @endif>Home</a>
                <a href="{{ route('products.index') }}" @if(request()->routeIs('products.*')) aria-current="page" @endif>Products</a>
                <a href="{{ route('exporters.index') }}" @if(request()->routeIs('exporters.*')) aria-current="page" @endif>Exporters</a>
                <a href="{{ route('about') }}" @if(request()->routeIs('about')) aria-current="page" @endif>About Us</a>
                <a href="{{ route('export-process') }}" @if(request()->routeIs('export-process')) aria-current="page" @endif>Export Process</a>
                <a href="{{ route('contact') }}" @if(request()->routeIs('contact')) aria-current="page" @endif>Contact</a>
                <div class="nav-actions">
                    @auth
                        @if(auth()->user()->isAdmin())
                            <a class="button button-primary" href="{{ route('admin.dashboard') }}">Admin Console</a>
                        @elseif(auth()->user()->isExporter())
                            <a class="button button-primary" href="{{ route('exporter.dashboard') }}">Exporter Portal</a>
                        @else
                            <a class="button button-primary" href="{{ route('buyer.dashboard') }}">Buyer Portal</a>
                        @endif
                    @else
                        <a class="button button-quiet" href="{{ route('login') }}">Login</a>
                        <a class="button button-primary" href="{{ route('register') }}">Register</a>
=======
        <div class="container-shell nav-inner">
            <a class="brand" href="{{ route('home') }}" aria-label="{{ __('nav.home') }}">
                <span class="brand-mark" aria-hidden="true">
                    <svg width="18" height="18" viewBox="0 0 20 20" fill="none">
                        <path d="M10 17V7" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                        <path d="M10 8C10 5 13.5 3.5 16.5 4.5C15 7.5 12.5 8.5 10 8Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>
                        <path d="M10 8C10 5 6.5 3.5 3.5 4.5C5 7.5 7.5 8.5 10 8Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>
                        <path d="M5 17h10" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                    </svg>
                </span>
                <span>Palm<span class="brand-sub">Trade</span></span>
            </a>

            <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="main-navigation" data-menu-toggle>
                <svg width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                    <path d="M3 5.5h14M3 10h14M3 14.5h14" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                </svg>
                <span class="sr-only">{{ __('nav.open_menu') }}</span>
            </button>

            <nav class="nav-links" id="main-navigation" aria-label="{{ __('nav.home') }}" data-menu>
                <div class="nav-menu-list">
                    <a href="{{ route('home') }}" @if(request()->routeIs('home')) aria-current="page" @endif>{{ __('nav.home') }}</a>
                    <a href="{{ route('about') }}" @if(request()->routeIs('about')) aria-current="page" @endif>{{ __('nav.about') }}</a>
                    <a href="{{ route('products.index') }}" @if(request()->routeIs('products.*')) aria-current="page" @endif>{{ __('nav.products') }}</a>
                    <a href="{{ route('exporters.index') }}" @if(request()->routeIs('exporters.*')) aria-current="page" @endif>{{ __('nav.exporters') }}</a>
                    <a href="{{ route('export-process') }}" @if(request()->routeIs('export-process')) aria-current="page" @endif>{{ __('nav.export_process') }}</a>
                    <a href="{{ route('contact') }}" @if(request()->routeIs('contact')) aria-current="page" @endif>{{ __('nav.contact') }}</a>
                </div>

                <div class="nav-actions">
                    <x-lang-toggle variant="dark" />
                    @auth
                        @if(auth()->user()->isAdmin())
                            <a class="btn btn-primary" href="{{ route('admin.dashboard') }}">{{ __('nav.admin_console') }}</a>
                        @elseif(auth()->user()->isExporter())
                            <a class="btn btn-primary" href="{{ route('exporter.dashboard') }}">{{ __('nav.exporter_portal') }}</a>
                        @else
                            <a class="btn btn-primary" href="{{ route('buyer.inquiries.create') }}">{{ __('nav.request_quote') }}</a>
                        @endif
                    @else
                        <a class="btn btn-ghost-light" href="{{ route('login') }}">{{ __('nav.login') }}</a>
                        <a class="btn btn-primary" href="{{ route('register') }}">{{ __('nav.request_quote') }}</a>
>>>>>>> e97a005 (update penampilan)
                    @endauth
                </div>
            </nav>
        </div>
    </header>

    @yield('content')

<<<<<<< HEAD
=======
    <x-toast />

>>>>>>> e97a005 (update penampilan)
    <footer class="site-footer">
        <div class="container-shell footer-grid">
            <div>
<<<<<<< HEAD
                <a class="brand footer-brand" href="{{ route('home') }}"><span class="brand-mark">PT</span> Palm<span>Trade</span></a>
                <p class="footer-copy">Platform Marketplace B2B Multi-Eksportir untuk komoditas kelapa sawit Indonesia. Menghubungkan eksportir terverifikasi dengan pembeli internasional secara transparan dan terstruktur.</p>
            </div>
            <div>
                <p class="footer-heading">Marketplace</p>
                <ul class="footer-list">
                    <li><a href="{{ route('products.index') }}">Katalog Produk Sawit</a></li>
                    <li><a href="{{ route('exporters.index') }}">Direktori Eksportir Terverifikasi</a></li>
                    <li><a href="{{ route('register') }}">Daftar Sebagai Buyer</a></li>
                    <li><a href="{{ route('register.exporter') }}">Gabung Sebagai Eksportir</a></li>
                </ul>
            </div>
            <div>
                <p class="footer-heading">Informasi</p>
                <ul class="footer-list">
                    <li><a href="{{ route('about') }}">Tentang PalmTrade</a></li>
                    <li><a href="{{ route('export-process') }}">Alur & Regulasi Ekspor</a></li>
                    <li><a href="{{ route('contact') }}">Hubungi Tim PalmTrade</a></li>
                </ul>
            </div>
            <div>
                <p class="footer-heading">Kontak & Dukungan</p>
                <ul class="footer-list">
                    <li>Jakarta & Medan Trade Desk, Indonesia</li>
                    <li>trade@palmtrade.id</li>
                    <li>+62 21 5098 4410</li>
                </ul>
            </div>
        </div>
        <div class="container footer-bottom">
            <span>© {{ now()->year }} PalmTrade — B2B Palm Oil Export Marketplace Platform.</span>
            <span>Multi-Exporter Trade Infrastructure · PostgreSQL Powered</span>
=======
                <a class="brand" href="{{ route('home') }}">
                    <span class="brand-mark" aria-hidden="true">
                        <svg width="18" height="18" viewBox="0 0 20 20" fill="none">
                            <path d="M10 17V7" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                            <path d="M10 8C10 5 13.5 3.5 16.5 4.5C15 7.5 12.5 8.5 10 8Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>
                            <path d="M10 8C10 5 6.5 3.5 3.5 4.5C5 7.5 7.5 8.5 10 8Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>
                            <path d="M5 17h10" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                        </svg>
                    </span>
                    <span>Palm<span class="brand-sub">Trade</span></span>
                </a>
                <p class="footer-copy">{{ __('footer.desc') }}</p>
            </div>
            <div>
                <p class="footer-heading">{{ __('footer.col_market') }}</p>
                <ul class="footer-list">
                    <li><a href="{{ route('products.index') }}">{{ __('footer.link_catalog') }}</a></li>
                    <li><a href="{{ route('exporters.index') }}">{{ __('footer.link_exporters') }}</a></li>
                    <li><a href="{{ route('register') }}">{{ __('footer.link_buyer') }}</a></li>
                    <li><a href="{{ route('register.exporter') }}">{{ __('footer.link_exporter') }}</a></li>
                </ul>
            </div>
            <div>
                <p class="footer-heading">{{ __('footer.col_docs') }}</p>
                <ul class="footer-list">
                    <li><a href="{{ route('about') }}">{{ __('footer.link_about') }}</a></li>
                    <li><a href="{{ route('export-process') }}">{{ __('footer.link_process') }}</a></li>
                    <li><a href="{{ route('contact') }}">{{ __('footer.link_contact') }}</a></li>
                </ul>
            </div>
            <div>
                <p class="footer-heading">{{ __('footer.col_contact') }}</p>
                <ul class="footer-list">
                    <li>Menara Palma Lt. 12, Jakarta Selatan</li>
                    <li>Belawan &amp; Panjang Export Desk</li>
                    <li class="font-mono-num">trade@palmtrade.id</li>
                    <li class="font-mono-num">+62 21 5098 4410</li>
                </ul>
            </div>
        </div>
        <div class="container-shell footer-bottom">
            <span>© {{ now()->year }} {{ __('common.app_name') }} Indonesia. {{ __('footer.legal') }}</span>
            <span class="font-mono-num">{{ __('footer.meta') }}</span>
>>>>>>> e97a005 (update penampilan)
        </div>
    </footer>

    <script>
<<<<<<< HEAD
        const header = document.querySelector('[data-header]');
        const toggle = document.querySelector('[data-menu-toggle]');
        const menu = document.querySelector('[data-menu]');
        const setHeader = () => header?.classList.toggle('is-scrolled', window.scrollY > 8);
        setHeader();
        window.addEventListener('scroll', setHeader, {passive: true});
=======
        const toggle = document.querySelector('[data-menu-toggle]');
        const menu = document.querySelector('[data-menu]');
>>>>>>> e97a005 (update penampilan)
        toggle?.addEventListener('click', () => {
            const open = menu.classList.toggle('is-open');
            toggle.setAttribute('aria-expanded', String(open));
        });
<<<<<<< HEAD
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, {threshold: 0.1});
        document.querySelectorAll('.reveal').forEach((el) => observer.observe(el));
=======
>>>>>>> e97a005 (update penampilan)
    </script>
    @stack('scripts')
</body>
</html>
