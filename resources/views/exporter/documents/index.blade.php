@extends('layouts.dashboard', ['title' => __('nav.documents'), 'breadcrumb' => __('common.role_exporter').' / '.__('nav.documents')])

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">{{ __('nav.documents') }}</h1>
            <p class="page-subtitle">{{ __('exporter.docs_subtitle') }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-[1fr_1.6fr] gap-5">
        <div class="card">
            <div class="card-header"><h2 class="card-title">{{ __('order.upload_doc') }}</h2></div>
            <div class="card-body">
                <form method="POST" action="{{ route('exporter.documents.store') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group">
                        <label class="form-label">{{ __('exporter.doc_scope') }} *</label>
                        <select class="form-select" name="scope" id="docScope" onchange="document.getElementById('productSelectWrap').style.display = this.value === 'product' ? 'block' : 'none'">
                            <option value="business">{{ $business->business_name }}</option>
                            <option value="product">{{ __('rfq.product') }}</option>
                        </select>
                    </div>
                    <div class="form-group hidden" id="productSelectWrap">
                        <label class="form-label">{{ __('rfq.product') }}</label>
                        <select class="form-select" name="product_id">
                            <option value="">-- {{ __('rfq.product') }} --</option>
                            @foreach($products as $prod)
                                <option value="{{ $prod->id }}">{{ $prod->name }} ({{ $prod->sku }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">{{ __('order.doc_type') }} *</label>
                        <select class="form-select" name="document_type" required>
                            <option value="NIB">NIB</option>
                            <option value="SIUP">SIUP</option>
                            <option value="NPWP">NPWP</option>
                            <option value="Export License">Export License / ET-CPO</option>
                            <option value="COA">Certificate of Analysis (COA)</option>
                            <option value="RSPO">RSPO / ISPO</option>
                            <option value="MSDS">MSDS / TDS</option>
                            <option value="Halal">Halal</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">{{ __('order.doc_title') }} *</label>
                        <input class="form-input" name="title" required placeholder="RSPO Certificate 2026">
                    </div>
                    <div class="form-group">
                        <label class="form-label">{{ __('common.notes') }} ({{ __('common.optional') }})</label>
                        <textarea class="form-textarea" name="notes"></textarea>
                    </div>
                    <div class="form-group">
                        <label class="flex items-center gap-2 text-[13px] text-ink font-semibold cursor-pointer">
                            <input type="checkbox" name="is_public" value="1" class="w-4 h-4 accent-primary-700">
                            <span>{{ __('exporter.doc_is_public') }}</span>
                        </label>
                    </div>
                    <div class="form-group">
                        <label class="form-label">{{ __('order.doc_file') }} (PDF, JPG, PNG) *</label>
                        <input class="form-input py-2" type="file" name="document_file" accept=".pdf,.jpg,.jpeg,.png" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-full">{{ __('common.upload') }}</button>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><h2 class="card-title">{{ __('nav.documents') }}</h2></div>
            <div class="table-responsive">
                <table class="table">
                    <thead><tr><th>{{ __('order.doc_title') }}</th><th>{{ __('order.doc_type') }}</th><th>{{ __('common.status') }}</th><th>{{ __('common.actions') }}</th></tr></thead>
                    <tbody>
                        @forelse($documents as $doc)
                            <tr>
                                <td>
                                    <strong>{{ $doc->title }}</strong>
                                    @if($doc->is_public)<div class="text-[11px] text-status-success">{{ __('exporter.doc_public_badge') }}</div>@endif
                                    @if($doc->rejection_reason)<div class="text-[11px] text-status-danger">{{ $doc->rejection_reason }}</div>@endif
                                </td>
                                <td>
                                    {{ $doc->document_type }}
                                    <div class="text-[11px] text-muted">{{ $doc->product ? $doc->product->name : $business->business_name }}</div>
                                </td>
                                <td><x-status-badge :status="$doc->verification_status" /></td>
                                <td>
                                    <div class="flex gap-2">
                                        <a href="{{ route('exporter.documents.download', $doc) }}" class="btn btn-secondary btn-sm">{{ __('common.download') }}</a>
                                        <form method="POST" action="{{ route('exporter.documents.destroy', $doc) }}" onsubmit="return confirm('{{ __('common.confirm_delete') }}')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">{{ __('common.delete') }}</button>
                                        </form>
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
    </div>
@endsection
