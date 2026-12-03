<!doctype html>
<html lang="{{ pt_locale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
<<<<<<< HEAD
    <title>{{ $title ?? 'Workspace' }} | PalmTrade</title>
    <style>
        :root {
            --forest:#123C2E; --green:#1D5B43; --sage:#A8B8A0; --ivory:#F7F5EF; --white:#fff;
            --ink:#202923; --muted:#68736B; --line:#E4E7DF; --brass:#B89455;
            --serif: Georgia, 'Times New Roman', serif;
            --sans: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: var(--sans); background: var(--ivory); color: var(--ink); line-height: 1.5; font-size: 14px; }
        a { color: inherit; text-decoration: none; }
        button, input, select, textarea { font: inherit; }
<<<<<<< HEAD
        .dashboard-container { display: grid; grid-template-columns: 268px 1fr; min-height: 100vh; }

        .sidebar { background: var(--forest); color: white; display: flex; flex-direction: column; border-right: 1px solid rgba(255,255,255,0.08); }
        .sidebar-brand { padding: 22px 20px; border-bottom: 1px solid rgba(255,255,255,0.1); display: flex; align-items: center; justify-content: space-between; gap: 10px; }
        .brand-link { display: inline-flex; gap: 8px; align-items: center; font-size: 18px; font-weight: 800; color: white; }
        .brand-link span { color: var(--brass); font-weight: 400; }
        .brand-pill { font-size: 10px; background: rgba(184, 148, 85, 0.22); color: var(--brass); padding: 3px 8px; border-radius: 9999px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.08em; }
        .sidebar-nav { padding: 18px 14px; flex: 1; display: flex; flex-direction: column; gap: 4px; overflow-y: auto; }
        .nav-section-title { font-size: 10px; font-weight: 800; letter-spacing: 0.12em; text-transform: uppercase; color: var(--sage); padding: 10px 12px 6px; }
        .nav-item { display: flex; align-items: center; justify-content: space-between; gap: 10px; padding: 9px 13px; border-radius: 6px; font-size: 13px; font-weight: 600; color: rgba(255,255,255,0.78); transition: background 0.15s ease, color 0.15s ease; }
        .nav-item:hover { background: rgba(255,255,255,0.08); color: white; }
        .nav-item.active { background: var(--green); color: white; box-shadow: 0 2px 8px rgba(0,0,0,0.14); }
        .sidebar-user { padding: 18px; border-top: 1px solid rgba(255,255,255,0.1); background: rgba(0,0,0,0.16); display: flex; align-items: center; justify-content: space-between; gap: 10px; }
=======
        .dashboard-container { display: grid; grid-template-columns: 268px 1fr; min-height: 100vh; align-items: start; }

        .sidebar { background: var(--forest); color: white; display: flex; flex-direction: column; border-right: 1px solid rgba(255,255,255,0.08); position: sticky; top: 0; height: 100vh; overflow: hidden; z-index: 30; }
        .sidebar-brand { padding: 22px 20px; border-bottom: 1px solid rgba(255,255,255,0.1); display: flex; align-items: center; justify-content: space-between; gap: 10px; flex-shrink: 0; }
        .brand-link { display: inline-flex; gap: 8px; align-items: center; font-size: 18px; font-weight: 800; color: white; }
        .brand-link span { color: var(--brass); font-weight: 400; }
        .brand-pill { font-size: 10px; background: rgba(184, 148, 85, 0.22); color: var(--brass); padding: 3px 8px; border-radius: 9999px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.08em; }
        .sidebar-nav { padding: 18px 14px; flex: 1; display: flex; flex-direction: column; gap: 4px; overflow-y: auto; overscroll-behavior: contain; }
        .nav-section-title { font-size: 10px; font-weight: 800; letter-spacing: 0.12em; text-transform: uppercase; color: var(--sage); padding: 10px 12px 6px; }
        .nav-item { display: flex; align-items: center; justify-content: space-between; gap: 10px; padding: 9px 13px; border-radius: 6px; font-size: 13px; font-weight: 600; color: rgba(255,255,255,0.78); transition: background 0.15s ease, color 0.15s ease; flex-shrink: 0; }
        .nav-item:hover { background: rgba(255,255,255,0.08); color: white; }
        .nav-item.active { background: var(--green); color: white; box-shadow: 0 2px 8px rgba(0,0,0,0.14); }
        .nav-badge { background: var(--brass); color: white; font-size: 10px; font-weight: 800; min-width: 20px; height: 20px; padding: 0 6px; border-radius: 9999px; display: inline-flex; align-items: center; justify-content: center; }
        .sidebar-user { padding: 18px; border-top: 1px solid rgba(255,255,255,0.1); background: rgba(0,0,0,0.16); display: flex; align-items: center; justify-content: space-between; gap: 10px; flex-shrink: 0; }
        .sidebar-backdrop { display: none; position: fixed; inset: 0; background: rgba(10, 24, 18, 0.45); z-index: 35; }
        .sidebar-backdrop.is-open { display: block; }
>>>>>>> 5b37df9 (Perbaikan)
        .user-meta { min-width: 0; }
        .user-meta strong { display: block; font-size: 13px; color: white; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .user-meta span { display: block; font-size: 11px; color: var(--sage); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }

        .main-content { display: flex; flex-direction: column; min-width: 0; }
        .topbar { background: white; border-bottom: 1px solid var(--line); padding: 14px 32px; display: flex; align-items: center; justify-content: space-between; gap: 16px; position: sticky; top: 0; z-index: 10; }
        .topbar-left { display: flex; align-items: center; gap: 12px; }
        .mobile-nav-btn { display: none; border: 1px solid var(--line); background: white; color: var(--forest); padding: 6px 10px; border-radius: 5px; cursor: pointer; font-weight: 700; }
        .breadcrumb { font-size: 12px; color: var(--muted); display: flex; gap: 8px; align-items: center; }
        .breadcrumb a:hover { color: var(--green); }
        .content-body { padding: 30px 32px; flex: 1; }

        .page-header { display: flex; justify-content: space-between; align-items: flex-end; gap: 16px; margin-bottom: 24px; flex-wrap: wrap; }
        .page-title { font-family: var(--serif); font-size: 30px; font-weight: 400; color: var(--forest); line-height: 1.1; }
        .page-subtitle { color: var(--muted); font-size: 13px; margin-top: 6px; }

        .alert { padding: 14px 18px; border-radius: 6px; margin-bottom: 22px; font-size: 13px; display: flex; align-items: center; justify-content: space-between; gap: 12px; }
        .alert-success { background: #e8f5e9; border: 1px solid #c8e6c9; color: #1b5e20; }
        .alert-danger { background: #ffebee; border: 1px solid #ffcdd2; color: #b71c1c; }
        .alert-warning { background: #fff8e1; border: 1px solid #ffe082; color: #795500; }

        .btn { display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 9px 16px; border-radius: 5px; font-size: 13px; font-weight: 700; cursor: pointer; border: 1px solid transparent; transition: all 0.15s ease; text-decoration: none; white-space: nowrap; }
        .btn-primary { background: var(--green); color: white; }
        .btn-primary:hover { background: var(--forest); }
        .btn-secondary { background: white; border-color: var(--line); color: var(--forest); }
        .btn-secondary:hover { background: #f8f8f5; }
        .btn-brass { background: var(--brass); color: white; }
        .btn-danger { background: #c62828; color: white; }
        .btn-sm { padding: 6px 12px; font-size: 12px; }

        .card { background: white; border: 1px solid var(--line); border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.03); margin-bottom: 22px; overflow: hidden; }
        .card-header { padding: 16px 22px; border-bottom: 1px solid var(--line); display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; }
        .card-title { font-size: 15px; font-weight: 700; color: var(--forest); }
        .card-body { padding: 22px; }

        .table-responsive { width: 100%; overflow-x: auto; }
        .table { width: 100%; border-collapse: collapse; text-align: left; font-size: 13px; }
        .table th, .table td { padding: 13px 18px; border-bottom: 1px solid var(--line); vertical-align: middle; }
        .table th { background: #fafaf7; font-size: 11px; text-transform: uppercase; letter-spacing: 0.08em; color: var(--muted); font-weight: 700; }
        .table tbody tr:hover { background: #fcfcfa; }

        .form-group { margin-bottom: 16px; }
        .form-label { display: block; font-size: 12px; font-weight: 700; color: var(--forest); margin-bottom: 6px; }
        .form-input, .form-select, .form-textarea { width: 100%; padding: 10px 13px; border: 1px solid var(--line); border-radius: 5px; font-size: 13px; outline: none; background: white; color: var(--ink); }
        .form-textarea { min-height: 92px; resize: vertical; }
        .form-input:focus, .form-select:focus, .form-textarea:focus { border-color: var(--green); box-shadow: 0 0 0 3px rgba(29, 91, 67, 0.1); }
        .form-error { font-size: 11px; color: #c62828; margin-top: 4px; display: block; }

        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .grid-3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 18px; }
        .grid-4 { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; }

        .stat-card { background: white; border: 1px solid var(--line); border-radius: 8px; padding: 18px 20px; }
        .stat-card .val { font-size: 30px; font-family: var(--serif); color: var(--forest); margin: 6px 0 2px; font-weight: 400; line-height: 1.1; }
        .stat-card .lbl { font-size: 11px; color: var(--muted); text-transform: uppercase; letter-spacing: 0.06em; font-weight: 700; }

        .pagination-wrap { padding: 16px 22px; display: flex; justify-content: center; gap: 6px; flex-wrap: wrap; }
        .pagination-wrap a, .pagination-wrap span { display: inline-grid; min-width: 34px; height: 34px; padding: 0 10px; place-items: center; border: 1px solid var(--line); border-radius: 4px; background: white; font-size: 12px; color: var(--forest); }
        .pagination-wrap .active { background: var(--green); color: white; border-color: var(--green); }

        @media (max-width: 980px) {
            .dashboard-container { grid-template-columns: 1fr; }
<<<<<<< HEAD
            .sidebar { position: fixed; inset: 0 auto 0 0; width: 270px; z-index: 40; transform: translateX(-100%); transition: transform 0.2s ease; }
=======
            .sidebar { position: fixed; inset: 0 auto 0 0; width: 270px; height: 100vh; z-index: 40; transform: translateX(-100%); transition: transform 0.2s ease; }
>>>>>>> 5b37df9 (Perbaikan)
            .sidebar.is-open { transform: translateX(0); }
            .mobile-nav-btn { display: inline-flex; }
            .grid-2, .grid-3, .grid-4 { grid-template-columns: 1fr; }
            .content-body { padding: 20px; }
            .topbar { padding: 14px 20px; }
        }
    </style>
=======
    <title>{{ $title ?? __('nav.dashboard') }} | {{ __('common.app_name') }}</title>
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
    <div class="sidebar-backdrop" id="sidebarBackdrop" onclick="toggleMobileSidebar(false)"></div>
    <div class="dashboard-container">
        <aside class="sidebar" id="dashboardSidebar">
            <div class="sidebar-brand">
                <a href="{{ route('home') }}" class="brand-link">Palm<span>Trade</span></a>
                <span class="brand-pill">
<<<<<<< HEAD
                    @if(auth()->user()->isAdmin()) Admin
                    @elseif(auth()->user()->isExporter()) Exporter
                    @else Buyer
=======
                    @if(auth()->user()->isAdmin()) {{ __('common.role_admin') }}
                    @elseif(auth()->user()->isExporter()) {{ __('common.role_exporter') }}
                    @else {{ __('common.role_buyer') }}
>>>>>>> e97a005 (update penampilan)
                    @endif
                </span>
            </div>

            <nav class="sidebar-nav">
                @if(auth()->user()->isExporter())
<<<<<<< HEAD
                    <span class="nav-section-title">Exporter Workspace</span>
<<<<<<< HEAD
                    <a href="{{ route('exporter.dashboard') }}" class="nav-item {{ request()->routeIs('exporter.dashboard') ? 'active' : '' }}">Dashboard</a>
                    <a href="{{ route('exporter.profile') }}" class="nav-item {{ request()->routeIs('exporter.profile') ? 'active' : '' }}">Company Profile</a>
                    <a href="{{ route('exporter.products.index') }}" class="nav-item {{ request()->routeIs('exporter.products.*') ? 'active' : '' }}">Products</a>
                    <a href="{{ route('exporter.documents.index') }}" class="nav-item {{ request()->routeIs('exporter.documents.*') ? 'active' : '' }}">Documents</a>
                    <a href="{{ route('exporter.inquiries.index') }}" class="nav-item {{ request()->routeIs('exporter.inquiries.*') && !request()->boolean('negotiations') ? 'active' : '' }}">Inquiries</a>
                    <a href="{{ route('exporter.inquiries.index', ['negotiations' => 1]) }}" class="nav-item {{ request()->routeIs('exporter.inquiries.*') && request()->boolean('negotiations') ? 'active' : '' }}">Quotations &amp; Negotiations</a>
                    <a href="{{ route('exporter.orders.index') }}" class="nav-item {{ request()->routeIs('exporter.orders.*') ? 'active' : '' }}">Orders</a>
                    <a href="{{ route('exporter.payments.index') }}" class="nav-item {{ request()->routeIs('exporter.payments.*') ? 'active' : '' }}">Payments</a>
                    <a href="{{ route('exporter.trackings.index') }}" class="nav-item {{ request()->routeIs('exporter.trackings.*') ? 'active' : '' }}">Export Tracking</a>
                    <a href="{{ route('exporter.profile') }}#settings" class="nav-item">Settings</a>
                @elseif(auth()->user()->isBuyer())
                    <span class="nav-section-title">Buyer Workspace</span>
                    <a href="{{ route('buyer.dashboard') }}" class="nav-item {{ request()->routeIs('buyer.dashboard') ? 'active' : '' }}">Dashboard</a>
                    <a href="{{ route('buyer.profile') }}" class="nav-item {{ request()->routeIs('buyer.profile') ? 'active' : '' }}">Company Profile</a>
                    <a href="{{ route('products.index') }}" class="nav-item">Browse Products ↗</a>
                    <a href="{{ route('buyer.inquiries.index') }}" class="nav-item {{ request()->routeIs('buyer.inquiries.*') ? 'active' : '' }}">My Inquiries</a>
                    <a href="{{ route('buyer.quotations.index') }}" class="nav-item {{ request()->routeIs('buyer.quotations.*') ? 'active' : '' }}">Quotations</a>
                    <a href="{{ route('buyer.orders.index') }}" class="nav-item {{ request()->routeIs('buyer.orders.*') ? 'active' : '' }}">My Orders</a>
                    <a href="{{ route('buyer.payments.index') }}" class="nav-item {{ request()->routeIs('buyer.payments.*') ? 'active' : '' }}">Payments</a>
                    <a href="{{ route('buyer.trackings.index') }}" class="nav-item {{ request()->routeIs('buyer.trackings.*') ? 'active' : '' }}">Shipment Tracking</a>
                    <a href="{{ route('buyer.profile') }}#settings" class="nav-item">Settings</a>
                @else
                    <span class="nav-section-title">Admin Governance</span>
                    <a href="{{ route('admin.dashboard') }}" class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Dashboard</a>
                    <a href="{{ route('admin.users.index') }}" class="nav-item {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">User Management</a>
                    <a href="{{ route('admin.exporters.index') }}" class="nav-item {{ request()->routeIs('admin.exporters.*') ? 'active' : '' }}">Exporter Verification</a>
                    <a href="{{ route('admin.products.index') }}" class="nav-item {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">Product Management</a>
                    <a href="{{ route('admin.categories.index') }}" class="nav-item {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">Category Management</a>
                    <a href="{{ route('admin.documents.index') }}" class="nav-item {{ request()->routeIs('admin.documents.*') ? 'active' : '' }}">Document Verification</a>
                    <a href="{{ route('admin.orders.index') }}" class="nav-item {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">Order Management</a>
                    <a href="{{ route('admin.payments.index') }}" class="nav-item {{ request()->routeIs('admin.payments.*') ? 'active' : '' }}">Payment Verification</a>
                    <a href="{{ route('admin.bank-accounts.index') }}" class="nav-item {{ request()->routeIs('admin.bank-accounts.*') ? 'active' : '' }}">Bank Account Settings</a>
                    <a href="{{ route('admin.reports.index') }}" class="nav-item {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">Reports</a>
                    <a href="{{ route('admin.logs.index') }}" class="nav-item {{ request()->routeIs('admin.logs.*') ? 'active' : '' }}">Activity Logs</a>
                    <a href="{{ route('admin.profile') }}" class="nav-item {{ request()->routeIs('admin.profile') ? 'active' : '' }}">Settings</a>
=======
                    <a href="{{ route('exporter.dashboard') }}" class="nav-item {{ request()->routeIs('exporter.dashboard') ? 'active' : '' }}"><span>Dashboard</span></a>
                    <a href="{{ route('exporter.profile') }}" class="nav-item {{ request()->routeIs('exporter.profile') ? 'active' : '' }}"><span>Company Profile</span></a>
                    <a href="{{ route('exporter.products.index') }}" class="nav-item {{ request()->routeIs('exporter.products.*') ? 'active' : '' }}"><span>Products</span></a>
                    <a href="{{ route('exporter.documents.index') }}" class="nav-item {{ request()->routeIs('exporter.documents.*') ? 'active' : '' }}"><span>Documents</span></a>
                    <a href="{{ route('exporter.inquiries.index') }}" class="nav-item {{ request()->routeIs('exporter.inquiries.*') && !request()->boolean('negotiations') ? 'active' : '' }}">
                        <span>Inquiries</span>
                        @if(($sidebarBadges['pending_inquiries'] ?? 0) > 0)<span class="nav-badge">{{ $sidebarBadges['pending_inquiries'] }}</span>@endif
                    </a>
                    <a href="{{ route('exporter.inquiries.index', ['negotiations' => 1]) }}" class="nav-item {{ request()->routeIs('exporter.inquiries.*') && request()->boolean('negotiations') ? 'active' : '' }}">
                        <span>Quotations &amp; Negotiations</span>
                        @if(($sidebarBadges['active_negotiations'] ?? 0) > 0)<span class="nav-badge">{{ $sidebarBadges['active_negotiations'] }}</span>@endif
                    </a>
                    <a href="{{ route('exporter.orders.index') }}" class="nav-item {{ request()->routeIs('exporter.orders.*') ? 'active' : '' }}">
                        <span>Orders</span>
                        @if(($sidebarBadges['active_orders'] ?? 0) > 0)<span class="nav-badge">{{ $sidebarBadges['active_orders'] }}</span>@endif
                    </a>
                    <a href="{{ route('exporter.payments.index') }}" class="nav-item {{ request()->routeIs('exporter.payments.*') ? 'active' : '' }}"><span>Payments</span></a>
                    <a href="{{ route('exporter.trackings.index') }}" class="nav-item {{ request()->routeIs('exporter.trackings.*') ? 'active' : '' }}"><span>Export Tracking</span></a>
                    <a href="{{ route('exporter.profile') }}#settings" class="nav-item"><span>Settings</span></a>
                @elseif(auth()->user()->isBuyer())
                    <span class="nav-section-title">Buyer Workspace</span>
                    <a href="{{ route('buyer.dashboard') }}" class="nav-item {{ request()->routeIs('buyer.dashboard') ? 'active' : '' }}"><span>Dashboard</span></a>
                    <a href="{{ route('buyer.profile') }}" class="nav-item {{ request()->routeIs('buyer.profile') ? 'active' : '' }}"><span>Company Profile</span></a>
                    <a href="{{ route('products.index') }}" class="nav-item"><span>Browse Products ↗</span></a>
                    <a href="{{ route('buyer.inquiries.index') }}" class="nav-item {{ request()->routeIs('buyer.inquiries.*') ? 'active' : '' }}"><span>My Inquiries</span></a>
                    <a href="{{ route('buyer.quotations.index') }}" class="nav-item {{ request()->routeIs('buyer.quotations.*') ? 'active' : '' }}">
                        <span>Quotations</span>
                        @if(($sidebarBadges['open_quotations'] ?? 0) > 0)<span class="nav-badge">{{ $sidebarBadges['open_quotations'] }}</span>@endif
                    </a>
                    <a href="{{ route('buyer.orders.index') }}" class="nav-item {{ request()->routeIs('buyer.orders.*') ? 'active' : '' }}">
                        <span>My Orders</span>
                        @if(($sidebarBadges['pending_payment_orders'] ?? 0) > 0)<span class="nav-badge">{{ $sidebarBadges['pending_payment_orders'] }}</span>@endif
                    </a>
                    <a href="{{ route('buyer.payments.index') }}" class="nav-item {{ request()->routeIs('buyer.payments.*') ? 'active' : '' }}"><span>Payments</span></a>
                    <a href="{{ route('buyer.trackings.index') }}" class="nav-item {{ request()->routeIs('buyer.trackings.*') ? 'active' : '' }}"><span>Shipment Tracking</span></a>
                    <a href="{{ route('buyer.profile') }}#settings" class="nav-item"><span>Settings</span></a>
                @else
                    <span class="nav-section-title">Admin Governance</span>
                    <a href="{{ route('admin.dashboard') }}" class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><span>Dashboard</span></a>
                    <a href="{{ route('admin.users.index') }}" class="nav-item {{ request()->routeIs('admin.users.*') ? 'active' : '' }}"><span>User Management</span></a>
                    <a href="{{ route('admin.exporters.index') }}" class="nav-item {{ request()->routeIs('admin.exporters.*') ? 'active' : '' }}">
                        <span>Exporter Verification</span>
                        @if(($sidebarBadges['pending_exporters'] ?? 0) > 0)<span class="nav-badge">{{ $sidebarBadges['pending_exporters'] }}</span>@endif
                    </a>
                    <a href="{{ route('admin.products.index') }}" class="nav-item {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
                        <span>Product Management</span>
                        @if(($sidebarBadges['pending_products'] ?? 0) > 0)<span class="nav-badge">{{ $sidebarBadges['pending_products'] }}</span>@endif
                    </a>
                    <a href="{{ route('admin.categories.index') }}" class="nav-item {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}"><span>Category Management</span></a>
                    <a href="{{ route('admin.documents.index') }}" class="nav-item {{ request()->routeIs('admin.documents.*') ? 'active' : '' }}">
                        <span>Document Verification</span>
                        @if(($sidebarBadges['pending_documents'] ?? 0) > 0)<span class="nav-badge">{{ $sidebarBadges['pending_documents'] }}</span>@endif
                    </a>
                    <a href="{{ route('admin.orders.index') }}" class="nav-item {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}"><span>Order Management</span></a>
                    <a href="{{ route('admin.payments.index') }}" class="nav-item {{ request()->routeIs('admin.payments.*') ? 'active' : '' }}">
                        <span>Payment Verification</span>
                        @if(($sidebarBadges['pending_payments'] ?? 0) > 0)<span class="nav-badge">{{ $sidebarBadges['pending_payments'] }}</span>@endif
                    </a>
                    <a href="{{ route('admin.bank-accounts.index') }}" class="nav-item {{ request()->routeIs('admin.bank-accounts.*') ? 'active' : '' }}"><span>Bank Account Settings</span></a>
                    <a href="{{ route('admin.reports.index') }}" class="nav-item {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}"><span>Reports</span></a>
                    <a href="{{ route('admin.logs.index') }}" class="nav-item {{ request()->routeIs('admin.logs.*') ? 'active' : '' }}"><span>Activity Logs</span></a>
                    <a href="{{ route('admin.profile') }}" class="nav-item {{ request()->routeIs('admin.profile') ? 'active' : '' }}"><span>Settings</span></a>
>>>>>>> 5b37df9 (Perbaikan)
                @endif
                <div style="margin-top:auto"></div>
                <a href="{{ route('home') }}" class="nav-item" target="_blank">Public Website ↗</a>
=======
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
>>>>>>> e97a005 (update penampilan)
            </nav>

            <div class="sidebar-user">
                <div class="user-meta">
                    <strong>{{ auth()->user()->name }}</strong>
                    <span>{{ auth()->user()->business?->business_name ?? auth()->user()->company_name ?? auth()->user()->email }}</span>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
<<<<<<< HEAD
                    <button type="submit" class="btn btn-secondary btn-sm" style="background:transparent;border-color:rgba(255,255,255,0.24);color:white">Keluar</button>
=======
                    <button type="submit" class="btn btn-ghost-light btn-sm">{{ __('common.logout') }}</button>
>>>>>>> e97a005 (update penampilan)
                </form>
            </div>
        </aside>

        <main class="main-content">
            <header class="topbar">
                <div class="topbar-left">
<<<<<<< HEAD
<<<<<<< HEAD
                    <button type="button" class="mobile-nav-btn" onclick="document.getElementById('dashboardSidebar').classList.toggle('is-open')">☰ Menu</button>
=======
                    <button type="button" class="mobile-nav-btn" onclick="toggleMobileSidebar()">☰ Menu</button>
>>>>>>> 5b37df9 (Perbaikan)
                    <div class="breadcrumb">
                        <a href="{{ route('home') }}">PalmTrade</a>
                        <span>/</span>
                        <span>{{ $breadcrumb ?? 'Workspace' }}</span>
                    </div>
                </div>
                <div style="font-size:12px;color:var(--muted);">
                    Role: <strong style="color:var(--forest);text-transform:capitalize;">{{ auth()->user()->role }}</strong>
=======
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
>>>>>>> e97a005 (update penampilan)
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
<<<<<<< HEAD
=======

    <x-toast />

>>>>>>> e97a005 (update penampilan)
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
