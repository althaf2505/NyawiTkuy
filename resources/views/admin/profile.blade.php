@extends('layouts.dashboard', ['title' => __('nav.settings'), 'breadcrumb' => __('common.role_admin').' / '.__('nav.settings')])

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">{{ __('nav.settings') }}</h1>
            <p class="page-subtitle">{{ __('admin.dashboard_subtitle') }}</p>
        </div>
    </div>

    <div class="grid-2">
        <div class="card">
            <div class="card-header"><h2 class="card-title">{{ __('common.role_admin') }}</h2></div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.profile.update') }}">
                    @csrf
                    @method('PUT')
                    <div class="form-group"><label class="form-label">{{ __('auth.pic_name') }}</label><input class="form-input" name="name" value="{{ old('name', $user->name) }}" required></div>
                    <div class="form-group"><label class="form-label">{{ __('auth.email') }}</label><input class="form-input bg-surface-subtle" value="{{ $user->email }}" disabled></div>
                    <div class="form-group"><label class="form-label">{{ __('public.contact_company') }}</label><input class="form-input" name="company_name" value="{{ old('company_name', $user->company_name) }}"></div>
                    <div class="grid-2">
                        <div class="form-group"><label class="form-label">{{ __('exporter.country') }}</label><input class="form-input" name="country" value="{{ old('country', $user->country) }}"></div>
                        <div class="form-group"><label class="form-label">{{ __('exporter.business_phone') }}</label><input class="form-input" name="phone" value="{{ old('phone', $user->phone) }}"></div>
                    </div>
                    <div class="form-group"><label class="form-label">{{ __('exporter.address') }}</label><textarea class="form-textarea" name="business_address">{{ old('business_address', $user->business_address) }}</textarea></div>
                    <button type="submit" class="btn btn-primary">{{ __('common.save') }}</button>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><h2 class="card-title">{{ __('buyer.security_password') }}</h2></div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.profile.password') }}">
                    @csrf
                    @method('PUT')
                    <div class="form-group"><label class="form-label">{{ __('buyer.current_password') }}</label><input class="form-input" type="password" name="current_password" required></div>
                    <div class="form-group"><label class="form-label">{{ __('buyer.new_password') }}</label><input class="form-input" type="password" name="password" required></div>
                    <div class="form-group"><label class="form-label">{{ __('buyer.confirm_new_password') }}</label><input class="form-input" type="password" name="password_confirmation" required></div>
                    <button type="submit" class="btn btn-secondary">{{ __('buyer.update_password_btn') }}</button>
                </form>
            </div>
        </div>
    </div>
@endsection
