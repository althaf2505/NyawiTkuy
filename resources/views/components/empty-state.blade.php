@props([
    'title' => null,
    'description' => null,
    'actionUrl' => null,
    'actionLabel' => null,
])

<div class="empty-state-box">
    <h3 class="text-[20px] font-bold text-ink mb-2">{{ $title ?? __('common.empty_title') }}</h3>
    <p class="text-[14px] text-muted max-w-[460px] mx-auto mb-4">{{ $description ?? __('common.empty_desc') }}</p>
    @if($actionUrl && $actionLabel)
        <a href="{{ $actionUrl }}" class="btn btn-primary">{{ $actionLabel }}</a>
    @endif
</div>
