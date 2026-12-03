@extends('layouts.dashboard', ['title' => __('nav.settings'), 'breadcrumb' => __('common.role_exporter').' / '.__('nav.settings')])

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">{{ __('exporter.settings_title') }}</h1>
            <p class="page-subtitle">{{ __('exporter.dashboard_subtitle') }}</p>
        </div>
        <x-status-badge :status="$business->verification_status" />
    </div>

    @if($business->verification_status === 'rejected')
        <div class="alert alert-danger">
            <div>
                <strong>{{ __('payment.rejection_reason') }}:</strong> {{ $business->rejection_reason }}
            </div>
            <form method="POST" action="{{ route('exporter.profile.resubmit') }}">
                @csrf
                <button type="submit" class="btn btn-primary btn-sm">{{ __('exporter.resubmit_btn') }}</button>
            </form>
        </div>
    @endif

    <div class="grid-2">
        <div class="card">
            <div class="card-header"><h2 class="card-title">{{ __('exporter.profile_eyebrow') }}</h2></div>
            <div class="card-body">
                <form method="POST" action="{{ route('exporter.profile.update') }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="grid-2">
                        <div class="form-group">
                            <label class="form-label">{{ __('auth.pic_name') }}</label>
                            <input class="form-input" name="name" value="{{ old('name', $user->name) }}" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">{{ __('auth.phone_req') }}</label>
                            <input class="form-input" name="phone" value="{{ old('phone', $user->phone) }}" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">{{ __('auth.company_name_req') }}</label>
                        <input class="form-input" name="business_name" value="{{ old('business_name', $business->business_name) }}" required>
                    </div>
                    <div class="grid-2">
                        <div class="form-group">
                            <label class="form-label">{{ __('auth.business_type_req') }}</label>
                            <input class="form-input" name="business_type" value="{{ old('business_type', $business->business_type) }}" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">{{ __('auth.legal_number_req') }}</label>
                            <input class="form-input font-mono-num" name="legal_number" value="{{ old('legal_number', $business->legal_number) }}" required>
                        </div>
                    </div>
                    <div class="grid-2">
                        <div class="form-group">
                            <label class="form-label">{{ __('auth.country_req') }}</label>
                            <input class="form-input" name="country" value="{{ old('country', $business->country) }}" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">{{ __('auth.public_email') }}</label>
                            <input class="form-input" type="email" name="business_email" value="{{ old('business_email', $business->business_email) }}">
                        </div>
                    </div>
                    <div class="grid-2">
                        <div class="form-group">
                            <label class="form-label">{{ __('auth.public_phone') }}</label>
                            <input class="form-input" name="business_phone" value="{{ old('business_phone', $business->business_phone) }}">
                        </div>
                        <div class="form-group">
                            <label class="form-label">{{ __('auth.company_website') }}</label>
                            <input class="form-input" type="url" name="website" value="{{ old('website', $business->website) }}">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">{{ __('auth.company_address_req') }}</label>
                        <textarea class="form-textarea" name="address" required>{{ old('address', $business->address) }}</textarea>
                    </div>
                    <div class="form-group">
                        <label class="form-label">{{ __('auth.company_desc') }}</label>
                        <textarea class="form-textarea" name="description">{{ old('description', $business->description) }}</textarea>
                    </div>
                    <div class="form-group">
                        <label class="form-label">{{ __('exporter.logo_label') }}</label>
                        <input class="form-input py-2" type="file" name="logo" accept=".jpg,.jpeg,.png,.webp">
                    </div>
                    <button type="submit" class="btn btn-primary">{{ __('buyer.save_profile_btn') }}</button>
                </form>
            </div>
        </div>

        <div>
            <div class="card">
                <div class="card-header"><h2 class="card-title">{{ __('exporter.business_info') }}</h2></div>
                <div class="card-body">
                    <p class="mb-2.5">{{ __('common.status') }}: <x-status-badge :status="$business->verification_status" /></p>
                    @if($business->verified_at)
                        <p class="font-mono-num text-[12px] text-muted">{{ pt_datetime($business->verified_at) }} · {{ $business->verifier?->name ?? __('common.role_admin') }}</p>
                    @endif
                    <p class="text-[13px] text-muted mt-3">{{ __('exporter.certs_fallback') }}</p>
                    <a href="{{ route('exporter.documents.index') }}" class="btn btn-secondary btn-sm mt-3">{{ __('nav.documents') }}</a>
                </div>
            </div>

            <div class="card">
                <div class="card-header"><h2 class="card-title">{{ __('buyer.security_password') }}</h2></div>
                <div class="card-body">
                    <form method="POST" action="{{ route('exporter.profile.password') }}">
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
    </div>
@endsection
