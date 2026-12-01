@extends('layouts.dashboard', ['title' => 'Activity Logs', 'breadcrumb' => 'Admin / Activity Logs'])

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Log Aktivitas Platform</h1>
            <p class="page-subtitle">Jejak audit perubahan status, verifikasi eksportir, moderasi produk, transaksi, dan pembayaran.</p>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <form method="GET" style="display:flex;gap:8px;">
                <input class="form-input" style="max-width:260px;" name="action" value="{{ $action }}" placeholder="Filter aksi (misal: payment, exporter)...">
                <button type="submit" class="btn btn-primary btn-sm">Filter</button>
            </form>
        </div>
        <div class="table-responsive">
            <table class="table">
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
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($logs->hasPages())
            <div class="pagination-wrap">{{ $logs->links() }}</div>
        @endif
    </div>
@endsection
