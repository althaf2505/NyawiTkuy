@extends('layouts.public')

@section('content')
<main class="container-shell min-h-[calc(100vh-140px)] grid place-items-center py-10">
    <section class="card w-full max-w-[440px] p-7 sm:p-8 mb-0">
        <p class="eyebrow">{{ __('auth.login_eyebrow') }}</p>
        <h1 class="mt-2 text-[28px] font-bold tracking-[-0.02em] text-ink">{{ __('auth.login_title') }}</h1>
        <p class="mt-1.5 mb-6 text-[14px] text-muted">{{ __('auth.login_subtitle') }}</p>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif

        <form class="space-y-4" method="POST" action="{{ route('login') }}">
            @csrf
            <div class="form-group mb-0">
                <label class="form-label">{{ __('auth.email') }}</label>
                <input class="form-input" type="email" name="email" value="{{ old('email') }}" autocomplete="email" placeholder="nama@perusahaan.com" required autofocus>
            </div>
            <div class="form-group mb-0">
                <label class="form-label">{{ __('auth.password') }}</label>
                <input class="form-input" type="password" name="password" autocomplete="current-password" placeholder="••••••••" required>
            </div>
            <label class="flex items-center gap-2 text-[13px] text-muted cursor-pointer">
                <input type="checkbox" name="remember" value="1" class="w-4 h-4 accent-primary-700">
                <span>{{ __('auth.remember') }}</span>
            </label>
            <button class="btn btn-primary w-full" type="submit">{{ __('auth.login_btn') }}</button>
        </form>

        <div class="mt-6 pt-4 border-t border-border text-[13px] text-muted leading-[1.75]">
            {{ __('auth.no_account') }}<br>
            <a class="text-link" href="{{ route('register', request()->only('redirect_to')) }}">{{ __('auth.register_buyer_link') }}</a> ·
            <a class="text-link" href="{{ route('register.exporter') }}">{{ __('auth.register_exporter_link') }}</a>
        </div>
    </section>
</main>
@endsection
