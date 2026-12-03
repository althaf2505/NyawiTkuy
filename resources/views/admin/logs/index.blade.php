@extends('layouts.dashboard', ['title' => __('nav.activity_logs'), 'breadcrumb' => __('common.role_admin').' / '.__('nav.activity_logs')])

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">{{ __('nav.activity_logs') }}</h1>
            <p class="page-subtitle">{{ __('admin.dashboard_subtitle') }}</p>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <form method="GET" class="flex gap-2">
                <input class="form-input max-w-[260px]" name="action" value="{{ $action }}" placeholder="{{ __('common.search') }}...">
                <button type="submit" class="btn btn-primary btn-sm">{{ __('common.filter') }}</button>
            </form>
        </div>
        <div class="table-responsive">
            <table class="table">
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
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($logs->hasPages())
            <div class="pagination-wrap">{{ $logs->links() }}</div>
        @endif
    </div>
@endsection
