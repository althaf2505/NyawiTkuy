@extends('layouts.dashboard', ['title' => __('nav.reports'), 'breadcrumb' => __('common.role_admin').' / '.__('nav.reports')])

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">{{ __('nav.reports') }}</h1>
            <p class="page-subtitle">{{ __('admin.dashboard_subtitle') }}</p>
        </div>
        <a href="{{ route('admin.reports.export') }}" class="btn btn-primary">{{ __('admin.export_csv') }}</a>
    </div>

    <div class="grid-2 mb-6">
        <div class="stat-card">
            <div class="lbl">{{ __('admin.stat_orders') }}</div>
            @forelse($orderTotalsByCurrency as $row)
                <div class="val !text-[22px]">{{ pt_money($row->total_amount, $row->currency) }} <span class="text-[12px] text-muted font-sans font-normal">({{ pt_number($row->orders_count) }})</span></div>
            @empty
                <div class="val !text-[22px]">0</div>
            @endforelse
        </div>
        <div class="stat-card">
            <div class="lbl">{{ __('admin.stat_verified_pay') }}</div>
            @forelse($verifiedPaymentsByCurrency as $row)
                <div class="val !text-[22px]">{{ pt_money($row->total_amount, $row->currency) }} <span class="text-[12px] text-muted font-sans font-normal">({{ pt_number($row->payments_count) }})</span></div>
            @empty
                <div class="val !text-[22px]">0</div>
            @endforelse
        </div>
    </div>

    <div class="grid-2">
        <div class="card">
            <div class="card-header"><h2 class="card-title">{{ __('nav.orders') }}</h2></div>
            <div class="table-responsive">
                <table class="table">
                    <thead><tr><th>{{ __('common.status') }}</th><th>{{ __('admin.stat_orders') }}</th><th>{{ __('order.total_price') }}</th></tr></thead>
                    <tbody>
                        @foreach($ordersByStatus as $row)
                            <tr>
                                <td><a href="{{ route('admin.orders.index', ['status' => $row->status]) }}"><x-status-badge :status="$row->status" /></a></td>
                                <td class="font-mono-num">{{ pt_number($row->count) }}</td>
                                <td class="font-mono-num">{{ pt_money($row->total_amount, $row->currency) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><h2 class="card-title">{{ __('nav.exporters') }}</h2></div>
            <div class="table-responsive">
                <table class="table">
                    <thead><tr><th>{{ __('product.exporter_company') }}</th><th>{{ __('admin.stat_orders') }}</th><th>{{ __('order.total_price') }}</th></tr></thead>
                    <tbody>
                        @foreach($topExporters as $exp)
                            <tr>
                                <td>
                                    @if($exp->exporter)
                                        <a href="{{ route('admin.exporters.show', $exp->exporter) }}" class="text-primary-700 font-semibold hover:underline">{{ $exp->exporter->business_name }}</a>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="font-mono-num">{{ pt_number($exp->orders_count) }}</td>
                                <td class="font-mono-num">{{ pt_money($exp->total_value, $exp->currency) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header"><h2 class="card-title">{{ __('nav.contact') }}</h2></div>
        <div class="table-responsive">
            <table class="table">
                <thead><tr><th>{{ __('auth.email') }}</th><th>{{ __('public.contact_company') }}</th><th>{{ __('public.contact_message') }}</th><th>{{ __('common.status') }}</th></tr></thead>
                <tbody>
                    @forelse($contactMessages as $msg)
                        <tr>
                            <td><strong>{{ $msg->name }}</strong><div class="text-[11px] text-muted">{{ $msg->email }}</div><div class="font-mono-num text-[11px] text-muted">{{ pt_datetime($msg->created_at) }}</div></td>
                            <td>{{ $msg->company_name ?? '-' }}<div class="text-[11px] text-muted">{{ $msg->country }}</div></td>
                            <td><strong>{{ $msg->subject ?? __('nav.contact') }}</strong><div class="text-[12px] text-muted">{{ $msg->message }}</div></td>
                            <td>
                                <form method="POST" action="{{ route('admin.reports.contact-status', $msg) }}" class="flex gap-2 items-center">
                                    @csrf
                                    @method('PATCH')
                                    <select class="form-select !min-h-[34px] !py-1 !text-[12px] !w-auto" name="status">
                                        @foreach(['new', 'reviewed', 'resolved'] as $st)
                                            <option value="{{ $st }}" @selected($msg->status === $st)>{{ pt_status($st) }}</option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="btn btn-secondary btn-sm">{{ __('common.update') }}</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted">{{ __('common.no_records') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
