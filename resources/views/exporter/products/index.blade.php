@extends('layouts.dashboard', ['title' => __('nav.my_products'), 'breadcrumb' => __('common.role_exporter').' / '.__('nav.my_products')])

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">{{ __('nav.my_products') }}</h1>
            <p class="page-subtitle">{{ __('exporter.dashboard_subtitle') }}</p>
        </div>
        @if($business->isApproved())
            <a href="{{ route('exporter.products.create') }}" class="btn btn-primary">{{ __('product.add_title') }}</a>
        @endif
    </div>

    @if(! $business->isApproved())
        <div class="alert alert-warning">
            <span>{{ __('exporter.unverified_block') }} ({{ pt_status($business->verification_status) }})</span>
        </div>
    @endif

    <div class="card">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>{{ __('product.name') }} &amp; {{ __('product.sku') }}</th>
                        <th>{{ __('product.category') }}</th>
                        <th>{{ __('product.indicative_price') }}</th>
                        <th>{{ __('product.moq') }}</th>
                        <th>{{ __('exporter.verification_status') }}</th>
                        <th>{{ __('common.status') }}</th>
                        <th>{{ __('common.actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                        <tr>
                            <td>
                                <strong>{{ $product->name }}</strong>
                                <div class="font-mono-num text-[11px] text-muted">{{ $product->sku }} · {{ $product->origin_country }}</div>
                                @if($product->rejection_reason)
                                    <div class="text-[11px] text-status-danger">{{ $product->rejection_reason }}</div>
                                @endif
                            </td>
                            <td>{{ $product->category?->name }}</td>
                            <td class="font-mono-num font-semibold">{{ pt_money($product->price, $product->currency, $product->price_unit) }}</td>
                            <td class="font-mono-num">{{ pt_number($product->moq) }} {{ $product->price_unit }}</td>
                            <td><x-status-badge :status="$product->verification_status" /></td>
                            <td><x-status-badge :status="$product->status" /></td>
                            <td>
                                <div class="flex gap-2 flex-wrap">
                                    <a href="{{ route('exporter.products.edit', $product) }}" class="btn btn-secondary btn-sm">{{ __('common.edit') }}</a>
                                    @if($product->verification_status === 'approved')
                                        <form method="POST" action="{{ route('exporter.products.toggle', $product) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-secondary btn-sm">{{ $product->status === 'approved' ? __('product.toggle_inactive') : __('product.toggle_active') }}</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted">{{ __('common.no_records') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($products->hasPages())
            <div class="pagination-wrap">{{ $products->links() }}</div>
        @endif
    </div>
@endsection
