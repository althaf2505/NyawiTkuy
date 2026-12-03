<!doctype html>
<html lang="{{ pt_locale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? __('common.app_name').' | '.__('common.tagline') }}</title>
    @if (file_exists(public_path('build/fonts-manifest.json')))
        @fonts
    @endif
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    @stack('styles')
</head>
<body>
    <header class="site-header" data-header>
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
                    @endauth
                </div>
            </nav>
        </div>
    </header>

    @yield('content')

    <x-toast />

    <footer class="site-footer">
        <div class="container-shell footer-grid">
            <div>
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
        </div>
    </footer>

    <script>
        const toggle = document.querySelector('[data-menu-toggle]');
        const menu = document.querySelector('[data-menu]');
        toggle?.addEventListener('click', () => {
            const open = menu.classList.toggle('is-open');
            toggle.setAttribute('aria-expanded', String(open));
        });
    </script>
    @stack('scripts')
</body>
</html>
