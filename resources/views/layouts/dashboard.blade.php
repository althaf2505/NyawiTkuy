<!doctype html>
<html lang="{{ pt_locale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? __('nav.dashboard') }} | {{ __('common.app_name') }}</title>
    @if (file_exists(public_path('build/fonts-manifest.json')))
        @fonts
    @endif
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    @stack('styles')
</head>
<body>
    <div class="sidebar-backdrop" id="sidebarBackdrop" onclick="toggleMobileSidebar(false)"></div>
    <div class="dashboard-container">
        <aside class="sidebar" id="dashboardSidebar">
            <div class="sidebar-brand">
                <a href="{{ route('home') }}" class="brand-link">Palm<span>Trade</span></a>
                <span class="brand-pill">
                    @if(auth()->user()->isAdmin()) {{ __('common.role_admin') }}
                    @elseif(auth()->user()->isExporter()) {{ __('common.role_exporter') }}
                    @else {{ __('common.role_buyer') }}
                    @endif
                </span>
            </div>

            <nav class="sidebar-nav">
                @if(auth()->user()->isExporter())
                    <span class="nav-section-title">{{ __('nav.exporter_workspace') }}</span>
                    <a href="{{ route('exporter.dashboard') }}" class="nav-item {{ request()->routeIs('exporter.dashboard') ? 'active' : '' }}"><span>{{ __('nav.dashboard') }}</span></a>
                    <a href="{{ route('exporter.products.index') }}" class="nav-item {{ request()->routeIs('exporter.products.*') ? 'active' : '' }}"><span>{{ __('nav.my_products') }}</span></a>
                    <a href="{{ route('exporter.documents.index') }}" class="nav-item {{ request()->routeIs('exporter.documents.*') ? 'active' : '' }}"><span>{{ __('nav.documents') }}</span></a>
                    <a href="{{ route('exporter.inquiries.index') }}" class="nav-item {{ request()->routeIs('exporter.inquiries.*') && !request()->boolean('negotiations') ? 'active' : '' }}">
                        <span>{{ __('nav.inquiries') }}</span>
                        @if(($sidebarBadges['pending_inquiries'] ?? 0) > 0)<span class="nav-badge">{{ $sidebarBadges['pending_inquiries'] }}</span>@endif
                    </a>
                    <a href="{{ route('exporter.inquiries.index', ['negotiations' => 1]) }}" class="nav-item {{ request()->routeIs('exporter.inquiries.*') && request()->boolean('negotiations') ? 'active' : '' }}">
                        <span>{{ __('nav.quotations_negotiations') }}</span>
                        @if(($sidebarBadges['active_negotiations'] ?? 0) > 0)<span class="nav-badge">{{ $sidebarBadges['active_negotiations'] }}</span>@endif
                    </a>
                    <a href="{{ route('exporter.orders.index') }}" class="nav-item {{ request()->routeIs('exporter.orders.*') ? 'active' : '' }}">
                        <span>{{ __('nav.orders') }}</span>
                        @if(($sidebarBadges['active_orders'] ?? 0) > 0)<span class="nav-badge">{{ $sidebarBadges['active_orders'] }}</span>@endif
                    </a>
                    <a href="{{ route('exporter.payments.index') }}" class="nav-item {{ request()->routeIs('exporter.payments.*') ? 'active' : '' }}"><span>{{ __('nav.payments') }}</span></a>
                    <a href="{{ route('exporter.trackings.index') }}" class="nav-item {{ request()->routeIs('exporter.trackings.*') ? 'active' : '' }}"><span>{{ __('nav.export_tracking') }}</span></a>
                    <a href="{{ route('exporter.settings') }}" class="nav-item {{ request()->routeIs('exporter.settings', 'exporter.profile') ? 'active' : '' }}"><span>{{ __('nav.settings') }}</span></a>
                @elseif(auth()->user()->isBuyer())
                    <span class="nav-section-title">{{ __('nav.buyer_workspace') }}</span>
                    <a href="{{ route('buyer.dashboard') }}" class="nav-item {{ request()->routeIs('buyer.dashboard') ? 'active' : '' }}"><span>{{ __('nav.dashboard') }}</span></a>
                    <a href="{{ route('buyer.inquiries.index') }}" class="nav-item {{ request()->routeIs('buyer.inquiries.*') ? 'active' : '' }}"><span>{{ __('nav.my_inquiries') }}</span></a>
                    <a href="{{ route('buyer.quotations.index') }}" class="nav-item {{ request()->routeIs('buyer.quotations.*') ? 'active' : '' }}">
                        <span>{{ __('nav.quotations') }}</span>
                        @if(($sidebarBadges['open_quotations'] ?? 0) > 0)<span class="nav-badge">{{ $sidebarBadges['open_quotations'] }}</span>@endif
                    </a>
                    <a href="{{ route('buyer.orders.index') }}" class="nav-item {{ request()->routeIs('buyer.orders.*') ? 'active' : '' }}">
                        <span>{{ __('nav.my_orders') }}</span>
                        @if(($sidebarBadges['pending_payment_orders'] ?? 0) > 0)<span class="nav-badge">{{ $sidebarBadges['pending_payment_orders'] }}</span>@endif
                    </a>
                    <a href="{{ route('buyer.payments.index') }}" class="nav-item {{ request()->routeIs('buyer.payments.*') ? 'active' : '' }}"><span>{{ __('nav.payments') }}</span></a>
                    <a href="{{ route('buyer.trackings.index') }}" class="nav-item {{ request()->routeIs('buyer.trackings.*') ? 'active' : '' }}"><span>{{ __('nav.shipment_tracking') }}</span></a>
                    <a href="{{ route('buyer.settings') }}" class="nav-item {{ request()->routeIs('buyer.settings', 'buyer.profile') ? 'active' : '' }}"><span>{{ __('nav.settings') }}</span></a>
                @else
                    <span class="nav-section-title">{{ __('nav.admin_governance') }}</span>
                    <a href="{{ route('admin.dashboard') }}" class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><span>{{ __('nav.dashboard') }}</span></a>
                    <a href="{{ route('admin.users.index') }}" class="nav-item {{ request()->routeIs('admin.users.*') ? 'active' : '' }}"><span>{{ __('nav.user_management') }}</span></a>
                    <a href="{{ route('admin.exporters.index') }}" class="nav-item {{ request()->routeIs('admin.exporters.*') ? 'active' : '' }}">
                        <span>{{ __('nav.exporter_verification') }}</span>
                        @if(($sidebarBadges['pending_exporters'] ?? 0) > 0)<span class="nav-badge">{{ $sidebarBadges['pending_exporters'] }}</span>@endif
                    </a>
                    <a href="{{ route('admin.products.index') }}" class="nav-item {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
                        <span>{{ __('nav.product_management') }}</span>
                        @if(($sidebarBadges['pending_products'] ?? 0) > 0)<span class="nav-badge">{{ $sidebarBadges['pending_products'] }}</span>@endif
                    </a>
                    <a href="{{ route('admin.categories.index') }}" class="nav-item {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}"><span>{{ __('nav.category_management') }}</span></a>
                    <a href="{{ route('admin.documents.index') }}" class="nav-item {{ request()->routeIs('admin.documents.*') ? 'active' : '' }}">
                        <span>{{ __('nav.document_verification') }}</span>
                        @if(($sidebarBadges['pending_documents'] ?? 0) > 0)<span class="nav-badge">{{ $sidebarBadges['pending_documents'] }}</span>@endif
                    </a>
                    <a href="{{ route('admin.orders.index') }}" class="nav-item {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}"><span>{{ __('nav.order_management') }}</span></a>
                    <a href="{{ route('admin.payments.index') }}" class="nav-item {{ request()->routeIs('admin.payments.*') ? 'active' : '' }}">
                        <span>{{ __('nav.payment_verification') }}</span>
                        @if(($sidebarBadges['pending_payments'] ?? 0) > 0)<span class="nav-badge">{{ $sidebarBadges['pending_payments'] }}</span>@endif
                    </a>
                    <a href="{{ route('admin.bank-accounts.index') }}" class="nav-item {{ request()->routeIs('admin.bank-accounts.*') ? 'active' : '' }}"><span>{{ __('nav.bank_accounts') }}</span></a>
                    <a href="{{ route('admin.reports.index') }}" class="nav-item {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}"><span>{{ __('nav.reports') }}</span></a>
                    <a href="{{ route('admin.logs.index') }}" class="nav-item {{ request()->routeIs('admin.logs.*') ? 'active' : '' }}"><span>{{ __('nav.activity_logs') }}</span></a>
                    <a href="{{ route('admin.profile') }}" class="nav-item {{ request()->routeIs('admin.profile') ? 'active' : '' }}"><span>{{ __('nav.settings') }}</span></a>
                @endif
                <div class="mt-auto"></div>
                <a href="{{ route('home') }}" class="nav-item" target="_blank">{{ __('common.public_site') }}</a>
            </nav>

            <div class="sidebar-user">
                <div class="user-meta">
                    <strong>{{ auth()->user()->name }}</strong>
                    <span>{{ auth()->user()->business?->business_name ?? auth()->user()->company_name ?? auth()->user()->email }}</span>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-ghost-light btn-sm">{{ __('common.logout') }}</button>
                </form>
            </div>
        </aside>

        <main class="main-content">
            <header class="topbar">
                <div class="topbar-left">
                    <button type="button" class="mobile-nav-btn" onclick="toggleMobileSidebar()">{{ __('nav.menu') }}</button>
                    <div class="breadcrumb">
                        <a href="{{ route('home') }}">{{ __('common.app_name') }}</a>
                        <span>/</span>
                        <span>{{ $breadcrumb ?? __('nav.dashboard') }}</span>
                    </div>
                </div>
                <div class="topbar-right">
                    <x-lang-toggle variant="light" />
                    <div class="text-[13px] text-muted">
                        {{ __('common.role_label') }}:
                        <strong class="text-ink">
                            @if(auth()->user()->isAdmin()) {{ __('common.role_admin') }}
                            @elseif(auth()->user()->isExporter()) {{ __('common.role_exporter') }}
                            @else {{ __('common.role_buyer') }}
                            @endif
                        </strong>
                    </div>
                </div>
            </header>

            <div class="content-body">
                @if(session('success'))
                    <div class="alert alert-success">
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if(session('error') || $errors->any())
                    <div class="alert alert-danger">
                        <span>{{ session('error') ?? $errors->first() }}</span>
                    </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>

    <x-toast />

    <script>
        function toggleMobileSidebar(force) {
            const sidebar = document.getElementById('dashboardSidebar');
            const backdrop = document.getElementById('sidebarBackdrop');
            const open = typeof force === 'boolean' ? force : !sidebar.classList.contains('is-open');
            sidebar.classList.toggle('is-open', open);
            backdrop?.classList.toggle('is-open', open);
        }
    </script>
    @stack('scripts')
</body>
</html>
