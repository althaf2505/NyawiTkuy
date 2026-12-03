@extends('layouts.dashboard', ['title' => $product->name, 'breadcrumb' => __('common.role_admin').' / '.__('nav.products').' / '.$product->name])

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">{{ $product->name }}</h1>
            <p class="page-subtitle">
                <a href="{{ route('admin.exporters.show', $product->exporter) }}" class="text-primary-700 font-semibold hover:underline">{{ $product->exporter->business_name }}</a> ·
                <span class="font-mono-num">{{ $product->sku }}</span>
            </p>
        </div>
        <div class="flex gap-2 items-center">
            <x-status-badge :status="$product->verification_status" />
            <a href="{{ route('admin.products.index') }}" class="btn btn-secondary btn-sm">{{ __('common.back') }}</a>
        </div>
    </div>

    <div class="grid-2">
        <div>
            <div class="card">
                <div class="card-header"><h2 class="card-title">{{ __('product.tech_specs') }}</h2></div>
                <div class="card-body space-y-2.5 text-[13px]">
                    <div><strong>{{ __('product.category') }}:</strong> {{ $product->category?->name }} ({{ $product->category?->is_active ? pt_status('active') : pt_status('inactive') }})</div>
                    <div><strong>{{ __('product.indicative_price') }}:</strong> <span class="font-mono-num">{{ pt_money($product->price, $product->currency, $product->price_unit) }}</span></div>
                    <div><strong>{{ __('product.moq') }}:</strong> <span class="font-mono-num">{{ pt_number($product->moq) }} {{ $product->price_unit }}</span></div>
                    <div><strong>{{ __('product.capacity') }}:</strong> <span class="font-mono-num">{{ $product->production_capacity ? pt_number($product->production_capacity) : '-' }} {{ $product->price_unit }}</span></div>
                    <div><strong>{{ __('product.packaging') }}:</strong> {{ $product->packaging ?? '-' }}</div>
                    <div><strong>{{ __('product.origin') }} / {{ __('product.target_countries') }}:</strong> {{ $product->origin_country }} → {{ $product->target_countries ?? __('product.global_export') }}</div>
                    <div><strong>{{ __('product.description') }}:</strong><br>{{ $product->description }}</div>
                </div>
            </div>

            <div class="card">
                <div class="card-header"><h2 class="card-title">{{ __('nav.documents') }}</h2></div>
                <div class="card-body space-y-2.5">
                    @forelse($product->documents as $doc)
                        <div class="border border-border rounded-[8px] p-3">
                            <div class="flex justify-between items-center mb-2">
                                <div>
                                    <strong>{{ $doc->title }}</strong>
                                    <div class="text-[12px] text-muted">{{ $doc->document_type }}</div>
                                </div>
                                <x-status-badge :status="$doc->verification_status" />
                            </div>
                            <div class="flex gap-2 flex-wrap items-center">
                                <a href="{{ route('admin.documents.download', $doc) }}" class="btn btn-secondary btn-sm">{{ __('common.download') }}</a>
                                @if($doc->verification_status === 'pending')
                                    <form method="POST" action="{{ route('admin.documents.verify', $doc) }}">
                                        @csrf
                                        <input type="hidden" name="action" value="approve">
                                        <input type="hidden" name="is_public" value="1">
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
                        </div>
                    @empty
                        <p class="text-[13px] text-muted">{{ __('common.no_records') }}</p>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="card h-fit">
            <div class="card-header"><h2 class="card-title">{{ __('nav.product_management') }}</h2></div>
            <div class="card-body">
                @if($product->rejection_reason)
                    <div class="alert alert-danger mb-4">
                        <span><strong>{{ __('payment.rejection_reason') }}:</strong> {{ $product->rejection_reason }}</span>
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.products.moderate', $product) }}" class="mb-4">
                    @csrf
                    <input type="hidden" name="action" value="approve">
                    <label class="flex items-center gap-2 text-[13px] mb-3 text-ink font-semibold cursor-pointer">
                        <input type="checkbox" name="approve_documents" value="1" checked class="w-4 h-4 accent-primary-700">
                        <span>{{ __('admin.approve_pending_docs') }}</span>
                    </label>
                    <button type="submit" class="btn btn-primary w-full">{{ __('common.approve') }}</button>
                </form>

                <form method="POST" action="{{ route('admin.products.moderate', $product) }}" class="border-t border-border pt-4 mb-4">
                    @csrf
                    <input type="hidden" name="action" value="reject">
                    <div class="form-group">
                        <label class="form-label">{{ __('payment.rejection_reason') }} *</label>
                        <textarea class="form-textarea" name="rejection_reason" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-danger w-full">{{ __('common.reject') }}</button>
                </form>

                <form method="POST" action="{{ route('admin.products.destroy', $product) }}" class="border-t border-border pt-4" onsubmit="return confirm('{{ __('common.confirm_delete') }}')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger w-full">{{ __('common.delete') }}</button>
                </form>
            </div>
        </div>
    </div>
@endsection
