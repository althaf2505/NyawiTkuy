@extends('layouts.public')

@section('content')
<main class="container-shell py-14 grid grid-cols-1 lg:grid-cols-[0.9fr_1.1fr] gap-12">
    <div>
        <p class="eyebrow">{{ __('public.contact_eyebrow') }}</p>
        <h1 class="section-title">{{ __('public.contact_title') }}</h1>
        <p class="section-copy">{{ __('public.contact_desc') }}</p>
        <div class="mt-6 p-5 border-l-4 border-accent-500 bg-primary-100 rounded-[8px] text-[13px] text-ink leading-[1.7]">
            <strong>{{ __('public.contact_desk') }}</strong><br>
            {{ __('public.contact_address') }}<br>
            <span class="font-mono-num">trade@palmtrade.id · +62 21 5098 4410</span>
        </div>
    </div>

    <div>
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif
        <form class="card p-7 mb-0 space-y-4" method="POST" action="{{ route('contact.store') }}">
            @csrf
            <div class="form-group mb-0">
                <label class="form-label">{{ __('public.contact_name') }}</label>
                <input class="form-input" name="name" value="{{ old('name') }}" required placeholder="{{ __('public.contact_name_ph') }}">
            </div>
            <div class="form-group mb-0">
                <label class="form-label">{{ __('public.contact_email') }}</label>
                <input class="form-input" type="email" name="email" value="{{ old('email') }}" required placeholder="{{ __('public.contact_email_ph') }}">
            </div>
            <div class="form-group mb-0">
                <label class="form-label">{{ __('public.contact_company') }}</label>
                <input class="form-input" name="company_name" value="{{ old('company_name') }}" placeholder="{{ __('public.contact_company_ph') }}">
            </div>
            <div class="form-group mb-0">
                <label class="form-label">{{ __('public.contact_country') }}</label>
                <input class="form-input" name="country" value="{{ old('country') }}" placeholder="{{ __('public.contact_country_ph') }}">
            </div>
            <div class="form-group mb-0">
                <label class="form-label">{{ __('public.contact_subject') }}</label>
                <input class="form-input" name="subject" value="{{ old('subject') }}" placeholder="{{ __('public.contact_subject_ph') }}">
            </div>
            <div class="form-group mb-0">
                <label class="form-label">{{ __('public.contact_message') }}</label>
                <textarea class="form-textarea" name="message" required placeholder="{{ __('public.contact_message_ph') }}">{{ old('message') }}</textarea>
            </div>
            <button class="btn btn-primary w-full" type="submit">{{ __('public.contact_submit') }}</button>
        </form>
    </div>
</main>
@endsection
