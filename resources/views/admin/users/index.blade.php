@extends('layouts.dashboard', ['title' => __('nav.user_management'), 'breadcrumb' => __('common.role_admin').' / '.__('nav.user_management')])

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">{{ __('nav.user_management') }}</h1>
            <p class="page-subtitle">{{ __('admin.dashboard_subtitle') }}</p>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <form method="GET" class="flex gap-2 flex-wrap w-full">
                <input class="form-input max-w-[250px]" type="search" name="q" value="{{ $search }}" placeholder="{{ __('common.search') }}...">
                <select class="form-select max-w-[160px]" name="role">
                    <option value="">{{ __('common.all') }}</option>
                    <option value="exporter" @selected($role === 'exporter')>{{ __('common.role_exporter') }}</option>
                    <option value="buyer" @selected($role === 'buyer')>{{ __('common.role_buyer') }}</option>
                    <option value="admin" @selected($role === 'admin')>{{ __('common.role_admin') }}</option>
                </select>
                <select class="form-select max-w-[160px]" name="status">
                    <option value="">{{ __('buyer.all_statuses') }}</option>
                    @foreach(['pending', 'approved', 'rejected', 'suspended'] as $st)
                        <option value="{{ $st }}" @selected($status === $st)>{{ pt_status($st) }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-primary btn-sm">{{ __('common.filter') }}</button>
            </form>
        </div>
        <div class="table-responsive">
            <table class="table">
                <thead><tr><th>{{ __('auth.email') }}</th><th>{{ __('common.role_label') }}</th><th>{{ __('public.contact_company') }}</th><th>{{ __('common.status') }}</th><th>{{ __('common.actions') }}</th></tr></thead>
                <tbody>
                    @foreach($users as $u)
                        <tr>
                            <td><strong>{{ $u->name }}</strong><div class="text-[12px] text-muted">{{ $u->email }}</div></td>
                            <td><span class="badge badge-primary uppercase">{{ $u->role }}</span></td>
                            <td>
                                <strong>{{ $u->business?->business_name ?? $u->company_name ?? '-' }}</strong>
                                <div class="text-[12px] text-muted">
                                    {{ $u->country }}
                                    @if($u->isExporter() && $u->business)
                                        · <a href="{{ route('admin.exporters.show', $u->business) }}" class="text-primary-700 font-semibold hover:underline">{{ pt_status($u->business->verification_status) }}</a>
                                        · <a href="{{ route('admin.orders.index', ['exporter_id' => $u->business->id]) }}" class="text-primary-700 hover:underline">{{ pt_number($u->business->orders_count) }} {{ __('nav.orders') }}</a>
                                    @elseif($u->isBuyer())
                                        · {{ pt_number($u->inquiries_count) }} RFQ · <a href="{{ route('admin.orders.index', ['buyer_id' => $u->id]) }}" class="text-primary-700 font-semibold hover:underline">{{ pt_number($u->orders_count) }} {{ __('nav.orders') }}</a>
                                    @endif
                                </div>
                            </td>
                            <td><x-status-badge :status="$u->status" /></td>
                            <td>
                                @if(! $u->isAdmin())
                                    <form method="POST" action="{{ route('admin.users.status', $u) }}" class="flex gap-2 items-center">
                                        @csrf
                                        @method('PATCH')
                                        <select class="form-select !min-h-[34px] !py-1 !text-[12px] !w-auto" name="status">
                                            @foreach(['approved', 'pending', 'rejected', 'suspended'] as $st)
                                                <option value="{{ $st }}" @selected($u->status === $st)>{{ pt_status($st) }}</option>
                                            @endforeach
                                        </select>
                                        <button type="submit" class="btn btn-secondary btn-sm">{{ __('common.save') }}</button>
                                    </form>
                                @else
                                    <span class="text-[12px] text-muted">{{ __('common.role_admin') }}</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if($users->hasPages())
            <div class="pagination-wrap">{{ $users->links() }}</div>
        @endif
    </div>
@endsection
