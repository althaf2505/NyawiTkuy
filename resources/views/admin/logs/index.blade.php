<<<<<<< HEAD
@extends('layouts.dashboard', ['title' => 'Activity Logs', 'breadcrumb' => 'Admin / Activity Logs'])
=======
@extends('layouts.dashboard', ['title' => __('nav.activity_logs'), 'breadcrumb' => __('common.role_admin').' / '.__('nav.activity_logs')])
>>>>>>> e97a005 (update penampilan)

@section('content')
    <div class="page-header">
        <div>
<<<<<<< HEAD
            <h1 class="page-title">Log Aktivitas Platform</h1>
            <p class="page-subtitle">Jejak audit perubahan status, verifikasi eksportir, moderasi produk, transaksi, dan pembayaran.</p>
=======
            <h1 class="page-title">{{ __('nav.activity_logs') }}</h1>
            <p class="page-subtitle">{{ __('admin.dashboard_subtitle') }}</p>
>>>>>>> e97a005 (update penampilan)
        </div>
    </div>

    <div class="card">
        <div class="card-header">
<<<<<<< HEAD
            <form method="GET" style="display:flex;gap:8px;">
                <input class="form-input" style="max-width:260px;" name="action" value="{{ $action }}" placeholder="Filter aksi (misal: payment, exporter)...">
                <button type="submit" class="btn btn-primary btn-sm">Filter</button>
=======
            <form method="GET" class="flex gap-2">
                <input class="form-input max-w-[260px]" name="action" value="{{ $action }}" placeholder="{{ __('common.search') }}...">
                <button type="submit" class="btn btn-primary btn-sm">{{ __('common.filter') }}</button>
>>>>>>> e97a005 (update penampilan)
            </form>
        </div>
        <div class="table-responsive">
            <table class="table">
<<<<<<< HEAD
                <thead><tr><th>Waktu</th><th>Aktor</th><th>Aksi</th><th>Deskripsi</th><th>IP</th></tr></thead>
                <tbody>
                    @forelse($logs as $log)
                        <tr>
                            <td style="white-space:nowrap;">{{ $log->created_at?->format('d M Y H:i') }}</td>
                            <td>{{ $log->user?->name ?? 'System' }}<div style="font-size:11px;color:var(--muted);">{{ $log->user?->role }}</div></td>
                            <td><code>{{ $log->action }}</code></td>
                            <td>{{ $log->description }}</td>
                            <td style="font-size:11px;color:var(--muted);">{{ $log->ip_address }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" style="text-align:center;color:var(--muted);">Belum ada log tercatat.</td></tr>
=======
                <thead><tr><th>{{ __('common.date') }}</th><th>{{ __('common.role_label') }}</th><th>{{ __('common.actions') }}</th><th>{{ __('product.description') }}</th><th>IP</th></tr></thead>
                <tbody>
                    @forelse($logs as $log)
                        <tr>
                            <td class="font-mono-num whitespace-nowrap">{{ pt_datetime($log->created_at) }}</td>
                            <td>{{ $log->user?->name ?? 'System' }}<div class="text-[11px] text-muted">{{ $log->user?->role }}</div></td>
                            <td><code class="font-mono-num text-[12px]">{{ $log->action }}</code></td>
                            <td>{{ $log->description }}</td>
                            <td class="font-mono-num text-[12px] text-muted">{{ $log->ip_address }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted">{{ __('common.no_records') }}</td></tr>
>>>>>>> e97a005 (update penampilan)
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($logs->hasPages())
            <div class="pagination-wrap">{{ $logs->links() }}</div>
        @endif
    </div>
@endsection
