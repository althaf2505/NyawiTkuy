@extends('layouts.public')

@section('content')
<section class="page-hero">
    <div class="container-shell">
        <p class="eyebrow">{{ __('exporter.dir_eyebrow') }}</p>
        <h1>{{ __('exporter.dir_title') }}</h1>
        <p>{{ __('exporter.dir_desc') }}</p>
    </div>
</section>

<main class="container-shell py-12 pb-20">
    <form class="card p-4 grid grid-cols-1 md:grid-cols-[1.6fr_1fr_auto] gap-3 items-center mb-7" method="GET" action="{{ route('exporters.index') }}">
        <input class="form-input" type="search" name="q" value="{{ $search }}" placeholder="{{ __('exporter.search_placeholder') }}">
        <select class="form-select" name="country">
            <option value="">{{ __('exporter.all_countries') }}</option>
            @foreach($countries as $c)
                <option value="{{ $c }}" @selected($country === $c)>{{ $c }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-primary">{{ __('exporter.search_btn') }}</button>
    </form>

    @if($exporters->isNotEmpty())
        <div class="grid-3">
            @foreach($exporters as $exp)
                @php
                    $words = preg_split('/\s+/', trim($exp->business_name)) ?: [];
                    $ignored = ['pt', 'cv', 'ud', 'pd', 'tbk', 'tbk.', 'ltd', 'pte', 'inc', 'corp'];
                    $core = array_values(array_filter($words, fn (string $w) => ! in_array(strtolower(rtrim($w, '.,')), $ignored, true)));
                    $src = count($core) >= 1 ? $core : $words;
                    $monogram = count($src) >= 2 ? strtoupper(substr($src[0], 0, 1).substr($src[1], 0, 1)) : strtoupper(substr($src[0] ?? 'EX', 0, 2));
                @endphp
                <article class="card p-6 mb-0 flex flex-col gap-3">
                    <div class="flex items-center gap-3.5">
                        <div class="w-12 h-12 rounded-[8px] bg-primary-900 text-accent-500 font-mono-num font-bold text-[15px] grid place-items-center overflow-hidden shrink-0">
                            @if($exp->logo_url)
                                <img src="{{ $exp->logo_url }}" alt="{{ $exp->business_name }}" class="w-full h-full object-cover">
                            @else
                                {{ $monogram }}
                            @endif
                        </div>
                        <div>
                            <span class="verified-pill">{{ __('common.verified') }}</span>
                            <h2 class="mt-1 text-[18px] font-bold text-ink leading-snug">{{ $exp->business_name }}</h2>
                        </div>
                    </div>
                    <div class="text-[13px] text-muted">
                        <strong class="text-ink">{{ $exp->country }}</strong> · {{ $exp->business_type }}
                        <div class="mt-1">{{ \Illuminate\Support\Str::limit($exp->address, 70) }}</div>
                    </div>
                    <p class="text-[14px] text-muted leading-[1.6] flex-1">{{ \Illuminate\Support\Str::limit($exp->description, 115) }}</p>
                    <div class="flex justify-between items-center pt-3.5 border-t border-border">
                        <span class="font-mono-num text-[13px] font-semibold text-primary-900">{{ __('common.active_products_count', ['count' => pt_number($exp->products_count)]) }}</span>
                        <a class="btn btn-secondary btn-sm" href="{{ route('exporters.show', $exp) }}">{{ __('landing.view_profile') }}</a>
                    </div>
                </article>
            @endforeach
        </div>
    @else
        <x-empty-state :title="__('exporter.not_found_title')" :description="__('exporter.not_found_desc')" :actionUrl="route('exporters.index')" :actionLabel="__('exporter.view_all')" />
    @endif
</main>
@endsection
