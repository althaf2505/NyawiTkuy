@extends('layouts.dashboard', ['title' => __('nav.product_management'), 'breadcrumb' => __('common.role_admin').' / '.__('nav.products')])

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">{{ __('nav.product_management') }}</h1>
            <p class="page-subtitle">{{ __('admin.dashboard_subtitle') }}</p>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <form method="GET" class="flex gap-2 flex-wrap w-full">
                <input class="form-input max-w-[240px]" type="search" name="q" value="{{ $search }}" placeholder="{{ __('product.search_placeholder') }}">
                <select class="form-select max-w-[190px]" name="category_id">
                    <option value="">{{ __('product.all_categories') }}</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" @selected((string)$categoryId === (string)$cat->id)>{{ $cat->name }}</option>
                    @endforeach
                </select>
                <select class="form-select max-w-[170px]" name="verification">
                    <option value="">{{ __('buyer.all_statuses') }}</option>
                    @foreach(['pending', 'approved', 'rejected'] as $st)
                        <option value="{{ $st }}" @selected($verification === $st)>{{ pt_status($st) }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-primary btn-sm">{{ __('common.filter') }}</button>
            </form>
        </div>
        <div class="table-responsive">
            <table class="table">
                <thead><tr><th>{{ __('rfq.product') }}</th><th>{{ __('nav.exporters') }}</th><th>{{ __('product.category') }}</th><th>{{ __('product.indicative_price') }}</th><th>{{ __('common.status') }}</th><th>{{ __('common.actions') }}</th></tr></thead>
                <tbody>
                    @forelse($products as $prod)
                        <tr>
                            <td><strong>{{ $prod->name }}</strong><div class="font-mono-num text-[11px] text-muted">{{ $prod->sku }}</div></td>
                            <td>
                                <a href="{{ route('admin.exporters.show', $prod->exporter) }}" class="text-primary-700 font-semibold hover:underline">{{ $prod->exporter->business_name }}</a>
                                <div class="text-[11px] text-muted">{{ pt_status($prod->exporter->verification_status) }}</div>
                            </td>
                            <td>{{ $prod->category?->name }}</td>
                            <td class="font-mono-num">{{ pt_money($prod->price, $prod->currency, $prod->price_unit) }}</td>
                            <td>
                                <div class="flex gap-1.5 flex-wrap">
                                    <x-status-badge :status="$prod->verification_status" />
                                    @if($prod->status === 'inactive')<x-status-badge status="inactive" />@endif
                                </div>
                            </td>
                            <td>
                                <div class="flex gap-2 flex-wrap">
                                    <a href="{{ route('admin.products.show', $prod) }}" class="btn btn-primary btn-sm">{{ __('common.view') }}</a>
                                    <form method="POST" action="{{ route('admin.products.destroy', $prod) }}" onsubmit="return confirm('{{ __('common.confirm_delete') }}')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">{{ __('common.delete') }}</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted">{{ __('common.no_records') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($products->hasPages())
            <div class="pagination-wrap">{{ $products->links() }}</div>
        @endif
    </div>
@endsection
