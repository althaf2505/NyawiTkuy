@extends('layouts.dashboard', ['title' => __('nav.settings'), 'breadcrumb' => __('common.role_buyer').' / '.__('nav.settings')])

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">{{ __('buyer.settings_title') }}</h1>
            <p class="page-subtitle">{{ __('buyer.settings_subtitle') }}</p>
        </div>
    </div>

    <div class="grid-2">
        <div class="card">
            <div class="card-header"><h2 class="card-title">{{ __('exporter.profile_eyebrow') }} &amp; {{ __('common.role_buyer') }}</h2></div>
            <div class="card-body">
                <form method="POST" action="{{ route('buyer.profile.update') }}">
                    @csrf
                    @method('PUT')
                    <div class="form-group">
                        <label class="form-label">{{ __('auth.pic_name') }}</label>
                        <input class="form-input" name="name" value="{{ old('name', $user->name) }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">{{ __('auth.email') }}</label>
                        <input class="form-input bg-surface-subtle" value="{{ $user->email }}" disabled>
                    </div>
                    <div class="form-group">
                        <label class="form-label">{{ __('auth.importer_company') }}</label>
                        <input class="form-input" name="company_name" value="{{ old('company_name', $user->company_name) }}" required>
                    </div>
                    <div class="grid-2">
                        <div class="form-group">
                            <label class="form-label">{{ __('auth.country_req') }}</label>
                            <input class="form-input" name="country" value="{{ old('country', $user->country) }}" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">{{ __('auth.phone_req') }}</label>
                            <input class="form-input" name="phone" value="{{ old('phone', $user->phone) }}" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">{{ __('exporter.address') }}</label>
                        <textarea class="form-textarea" name="business_address">{{ old('business_address', $user->business_address) }}</textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">{{ __('buyer.save_profile_btn') }}</button>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><h2 class="card-title">{{ __('buyer.security_password') }}</h2></div>
            <div class="card-body">
                <form method="POST" action="{{ route('buyer.profile.password') }}">
                    @csrf
                    @method('PUT')
                    <div class="form-group">
                        <label class="form-label">{{ __('buyer.current_password') }}</label>
                        <input class="form-input" type="password" name="current_password" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">{{ __('buyer.new_password') }}</label>
                        <input class="form-input" type="password" name="password" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">{{ __('buyer.confirm_new_password') }}</label>
                        <input class="form-input" type="password" name="password_confirmation" required>
                    </div>
                    <button type="submit" class="btn btn-secondary">{{ __('buyer.update_password_btn') }}</button>
                </form>
            </div>
        </div>
    </div>
@endsection
