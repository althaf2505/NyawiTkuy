@extends('layouts.public')

@section('content')
<main class="container-shell grid place-items-center py-12">
    <section class="card w-full max-w-[680px] p-8 mb-0">
        <p class="eyebrow">{{ __('auth.register_buyer_eyebrow') }}</p>
        <h1 class="mt-2 text-[28px] font-bold tracking-[-0.02em] text-ink">{{ __('auth.register_buyer_title') }}</h1>
        <p class="mt-1.5 mb-6 text-[14px] text-muted leading-[1.65]">{{ __('auth.register_buyer_desc') }}</p>

        <form class="grid grid-cols-1 sm:grid-cols-2 gap-4" method="POST" action="{{ route('register') }}">
            @csrf
            <input type="hidden" name="redirect_to" value="{{ old('redirect_to', request()->query('redirect_to')) }}">
            <div>
                <label class="form-label">{{ __('auth.pic_name') }}</label>
                <input class="form-input" name="name" value="{{ old('name') }}" required placeholder="John Doe">
                @error('name')<small class="form-error">{{ $message }}</small>@enderror
            </div>
            <div>
                <label class="form-label">{{ __('auth.business_email_req') }}</label>
                <input class="form-input" type="email" name="email" value="{{ old('email') }}" required placeholder="procurement@company.com">
                @error('email')<small class="form-error">{{ $message }}</small>@enderror
            </div>
            <div>
                <label class="form-label">{{ __('auth.importer_company') }}</label>
                <input class="form-input" name="company_name" value="{{ old('company_name') }}" required placeholder="Global Oils Pte Ltd">
                @error('company_name')<small class="form-error">{{ $message }}</small>@enderror
            </div>
            <div>
                <label class="form-label">{{ __('auth.country_req') }}</label>
                <input class="form-input" name="country" value="{{ old('country') }}" required placeholder="Singapore, India, Netherlands...">
                @error('country')<small class="form-error">{{ $message }}</small>@enderror
            </div>
            <div>
                <label class="form-label">{{ __('auth.phone_req') }}</label>
                <input class="form-input" name="phone" value="{{ old('phone') }}" required placeholder="+65 8123 4567">
                @error('phone')<small class="form-error">{{ $message }}</small>@enderror
            </div>
            <div>
                <label class="form-label">{{ __('auth.password_req') }}</label>
                <input class="form-input" type="password" name="password" required placeholder="••••••••">
                @error('password')<small class="form-error">{{ $message }}</small>@enderror
            </div>
            <div class="sm:col-span-2">
                <label class="form-label">{{ __('auth.password_confirm_req') }}</label>
                <input class="form-input" type="password" name="password_confirmation" required placeholder="••••••••">
            </div>
            <div class="sm:col-span-2">
                <label class="form-label">{{ __('auth.company_address_opt') }}</label>
                <textarea class="form-textarea" name="business_address" placeholder="{{ __('exporter.address') }}...">{{ old('business_address') }}</textarea>
            </div>
            <div class="sm:col-span-2 pt-2">
                <button class="btn btn-primary w-full" type="submit">{{ __('auth.register_buyer_btn') }}</button>
            </div>
        </form>

        <div class="mt-5 pt-4 border-t border-border text-[13px] text-muted">
            {{ __('auth.have_account') }} <a class="text-link" href="{{ route('login', request()->only('redirect_to')) }}">{{ __('auth.login_here') }}</a> ·
            {{ __('auth.sell_as_exporter') }} <a class="text-link" href="{{ route('register.exporter') }}">{{ __('auth.register_exporter_link') }}</a>
        </div>
    </section>
</main>
@endsection
