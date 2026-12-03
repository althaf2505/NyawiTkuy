@extends('layouts.dashboard', ['title' => __('nav.document_verification'), 'breadcrumb' => __('common.role_admin').' / '.__('nav.documents')])

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">{{ __('nav.document_verification') }}</h1>
            <p class="page-subtitle">{{ __('admin.dashboard_subtitle') }}</p>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <form method="GET" class="flex gap-2 flex-wrap">
                <select class="form-select max-w-[180px]" name="status">
                    <option value="">{{ __('buyer.all_statuses') }}</option>
                    <option value="pending" @selected($status === 'pending')>{{ pt_status('pending') }}</option>
                    <option value="approved" @selected($status === 'approved')>{{ pt_status('approved') }}</option>
                    <option value="rejected" @selected($status === 'rejected')>{{ pt_status('rejected') }}</option>
                </select>
                <select class="form-select max-w-[180px]" name="scope">
                    <option value="">{{ __('common.all') }}</option>
                    <option value="business" @selected($scope === 'business')>{{ __('nav.exporters') }}</option>
                    <option value="product" @selected($scope === 'product')>{{ __('nav.products') }}</option>
                </select>
                <button type="submit" class="btn btn-primary btn-sm">{{ __('common.filter') }}</button>
            </form>
        </div>
        <div class="table-responsive">
            <table class="table">
                <thead><tr><th>{{ __('nav.documents') }}</th><th>{{ __('nav.exporters') }} / {{ __('rfq.product') }}</th><th>{{ __('common.status') }}</th><th>{{ __('common.actions') }}</th></tr></thead>
                <tbody>
                    @forelse($documents as $doc)
                        <tr>
                            <td>
                                <strong>{{ $doc->title }}</strong>
                                <div class="text-[12px] text-muted">{{ $doc->document_type }} {{ $doc->is_public ? '· '.__('exporter.doc_public_badge') : '' }}</div>
                            </td>
                            <td>
                                @if($doc->product)
                                    <a href="{{ route('admin.products.show', $doc->product) }}" class="text-primary-700 font-semibold hover:underline">{{ $doc->product->name }}</a>
                                    <div class="text-[12px] text-muted">{{ $doc->product->exporter->business_name }}</div>
                                @elseif($doc->business)
                                    <a href="{{ route('admin.exporters.show', $doc->business) }}" class="text-primary-700 font-semibold hover:underline">{{ $doc->business->business_name }}</a>
                                @endif
                            </td>
                            <td><x-status-badge :status="$doc->verification_status" /></td>
                            <td>
                                <div class="flex gap-2 flex-wrap items-center">
                                    <a href="{{ route('admin.documents.download', $doc) }}" class="btn btn-secondary btn-sm">{{ __('common.download') }}</a>
                                    @if($doc->verification_status === 'pending')
                                        <form method="POST" action="{{ route('admin.documents.verify', $doc) }}" class="flex gap-2 items-center">
                                            @csrf
                                            <input type="hidden" name="action" value="approve">
                                            <label class="text-[12px] flex gap-1.5 items-center cursor-pointer">
                                                <input type="checkbox" name="is_public" value="1" @checked($doc->is_public) class="w-4 h-4 accent-primary-700"> {{ __('exporter.doc_public_badge') }}
                                            </label>
                                            <button type="submit" class="btn btn-primary btn-sm">{{ __('common.approve') }}</button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.documents.verify', $doc) }}" class="flex gap-1.5">
                                            @csrf
                                            <input type="hidden" name="action" value="reject">
                                            <input class="form-input !min-h-[34px] !py-1 !text-[12px] !w-36" name="rejection_reason" placeholder="{{ __('payment.rejection_reason') }}" required>
                                            <button type="submit" class="btn btn-danger btn-sm">{{ __('common.reject') }}</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted">{{ __('common.no_records') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($documents->hasPages())
            <div class="pagination-wrap">{{ $documents->links() }}</div>
        @endif
    </div>
@endsection
