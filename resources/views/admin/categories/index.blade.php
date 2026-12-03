@extends('layouts.dashboard', ['title' => __('nav.category_management'), 'breadcrumb' => __('common.role_admin').' / '.__('nav.category_management')])

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">{{ __('nav.category_management') }}</h1>
            <p class="page-subtitle">{{ __('admin.dashboard_subtitle') }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-[1fr_1.6fr] gap-5">
        <div class="card h-fit">
            <div class="card-header"><h2 class="card-title">{{ __('common.create') }} {{ __('product.category') }}</h2></div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.categories.store') }}">
                    @csrf
                    <div class="form-group">
                        <label class="form-label">{{ __('product.category') }} *</label>
                        <input class="form-input" name="name" required placeholder="Palm Fatty Acid Distillate (PFAD)">
                    </div>
                    <div class="form-group">
                        <label class="form-label">{{ __('product.description') }}</label>
                        <textarea class="form-textarea" name="description"></textarea>
                    </div>
                    <div class="form-group">
                        <label class="flex items-center gap-2 text-[13px] font-semibold text-ink cursor-pointer">
                            <input type="checkbox" name="is_active" value="1" checked class="w-4 h-4 accent-primary-700">
                            <span>{{ pt_status('active') }}</span>
                        </label>
                    </div>
                    <button type="submit" class="btn btn-primary w-full">{{ __('common.save') }}</button>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><h2 class="card-title">{{ __('nav.category_management') }}</h2></div>
            <div class="table-responsive">
                <table class="table">
                    <thead><tr><th>{{ __('product.category') }}</th><th>{{ __('nav.products') }}</th><th>{{ __('common.actions') }}</th></tr></thead>
                    <tbody>
                        @foreach($categories as $cat)
                            <tr>
                                <td>
                                    <strong>{{ $cat->name }}</strong>
                                    <div class="text-[12px] text-muted">{{ $cat->description }}</div>
                                </td>
                                <td>
                                    <a href="{{ route('admin.products.index', ['category_id' => $cat->id]) }}" class="font-mono-num text-primary-700 font-semibold hover:underline">
                                        {{ pt_number($cat->approved_products_count) }} / {{ pt_number($cat->products_count) }}
                                    </a>
                                </td>
                                <td>
                                    <div class="flex gap-2 flex-wrap items-center">
                                        <form method="POST" action="{{ route('admin.categories.update', $cat) }}" class="flex gap-2 flex-wrap items-center">
                                            @csrf
                                            @method('PUT')
                                            <input class="form-input !min-h-[34px] !py-1 !text-[12px] !max-w-[160px]" name="name" value="{{ $cat->name }}" required>
                                            <input type="hidden" name="description" value="{{ $cat->description }}">
                                            <label class="text-[12px] flex gap-1.5 items-center cursor-pointer">
                                                <input type="checkbox" name="is_active" value="1" @checked($cat->is_active) class="w-4 h-4 accent-primary-700"> {{ pt_status('active') }}
                                            </label>
                                            <button type="submit" class="btn btn-secondary btn-sm">{{ __('common.update') }}</button>
                                        </form>
                                        @if($cat->products_count === 0)
                                            <form method="POST" action="{{ route('admin.categories.destroy', $cat) }}" onsubmit="return confirm('{{ __('common.confirm_delete') }}')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">{{ __('common.delete') }}</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
