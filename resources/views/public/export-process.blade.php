@extends('layouts.public')

@section('content')
<main>
    <section class="page-hero">
        <div class="container-shell">
            <p class="eyebrow">{{ __('public.process_eyebrow') }}</p>
            <h1>{{ __('public.process_hero_title') }}</h1>
            <p>{{ __('public.process_hero_desc') }}</p>
        </div>
    </section>

    <section class="section">
        <div class="container-shell">
            <div class="grid-2">
                @for($i = 1; $i <= 8; $i++)
                    <article class="card p-7 mb-0">
                        <span class="font-mono-num text-[24px] font-bold text-accent-500 block mb-2">{{ str_pad((string) $i, 2, '0', STR_PAD_LEFT) }}</span>
                        <h2 class="text-[18px] font-bold text-ink mb-2">{{ __("public.process_step_{$i}_title") }}</h2>
                        <p class="text-[14px] text-muted leading-[1.7] m-0">{{ __("public.process_step_{$i}_desc") }}</p>
                    </article>
                @endfor
            </div>
        </div>
    </section>
</main>
@endsection
