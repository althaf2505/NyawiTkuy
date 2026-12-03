@extends('layouts.public')

@section('content')
<main class="container-shell min-h-[65vh] grid place-items-center py-12">
    <section class="card w-full max-w-[540px] p-8 mb-0">
        <p class="eyebrow">{{ __('auth.verify_eyebrow') }}</p>
        <h1 class="mt-2 text-[28px] font-bold text-ink">{{ __('auth.verify_title') }}</h1>
        <p class="mt-2 mb-5 text-[14px] text-muted leading-[1.65]">
            {{ __('auth.verify_desc', ['email' => auth()->user()->email]) }}
        </p>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if($localVerifyUrl)
            <div class="p-4 rounded-[8px] bg-primary-100 border border-border mb-5">
                <strong class="text-[13px] text-primary-900 block mb-1">{{ __('auth.verify_local_title') }}</strong>
                <p class="text-[13px] text-muted mb-3">{{ __('auth.verify_local_desc') }}</p>
                <a href="{{ $localVerifyUrl }}" class="btn btn-primary w-full">{{ __('auth.verify_now_btn') }}</a>
            </div>
        @endif

        <div class="flex flex-wrap gap-3">
            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <button type="submit" class="btn btn-secondary">{{ __('auth.resend_verify_btn') }}</button>
            </form>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-secondary">{{ __('common.logout') }}</button>
            </form>
        </div>
    </section>
</main>
@endsection
