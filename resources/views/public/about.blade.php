@extends('layouts.public')

@section('content')
<main>
    <section class="page-hero">
        <div class="container-shell">
            <p class="eyebrow">{{ __('public.about_eyebrow') }}</p>
            <h1>{{ __('public.about_hero_title') }}</h1>
            <p>{{ __('public.about_hero_desc') }}</p>
        </div>
    </section>

    <section class="section">
        <div class="container-shell grid grid-cols-1 lg:grid-cols-2 gap-12 items-start">
            <div>
                <p class="eyebrow">{{ __('public.about_profile_eyebrow') }}</p>
                <h2 class="section-title">{{ __('public.about_profile_title') }}</h2>
                <p class="section-copy">{{ __('public.about_profile_desc') }}</p>
            </div>
            <div class="space-y-4">
                <div class="card p-6 mb-0">
                    <h3 class="text-[17px] font-bold text-ink mb-2">{{ __('public.about_vision_title') }}</h3>
                    <p class="text-[14px] text-muted leading-[1.7] m-0">{{ __('public.about_vision_desc') }}</p>
                </div>
                <div class="card p-6 mb-0">
                    <h3 class="text-[17px] font-bold text-ink mb-2">{{ __('public.about_mission_title') }}</h3>
                    <p class="text-[14px] text-muted leading-[1.7] m-0">{{ __('public.about_mission_desc') }}</p>
                </div>
                <div class="card p-6 mb-0">
                    <h3 class="text-[17px] font-bold text-ink mb-2">{{ __('public.about_gov_title') }}</h3>
                    <p class="text-[14px] text-muted leading-[1.7] m-0">{{ __('public.about_gov_desc') }}</p>
                </div>
            </div>
        </div>
    </section>
</main>
@endsection
