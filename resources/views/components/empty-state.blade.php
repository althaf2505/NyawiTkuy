<<<<<<< HEAD
@props(['title' => 'Belum ada data', 'description' => 'Data akan muncul di sini setelah tersedia.', 'actionUrl' => null, 'actionLabel' => null])

<div style="padding:48px 24px;text-align:center;border:1px dashed var(--line);border-radius:6px;background:#fcfcfa;">
    <h3 style="font-family:var(--serif);font-size:22px;font-weight:400;color:var(--forest);margin-bottom:8px;">{{ $title }}</h3>
    <p style="color:var(--muted);font-size:13px;max-width:460px;margin:0 auto 18px;">{{ $description }}</p>
=======
@props([
    'title' => null,
    'description' => null,
    'actionUrl' => null,
    'actionLabel' => null,
])

<div class="empty-state-box">
    <h3 class="text-[20px] font-bold text-ink mb-2">{{ $title ?? __('common.empty_title') }}</h3>
    <p class="text-[14px] text-muted max-w-[460px] mx-auto mb-4">{{ $description ?? __('common.empty_desc') }}</p>
>>>>>>> e97a005 (update penampilan)
    @if($actionUrl && $actionLabel)
        <a href="{{ $actionUrl }}" class="btn btn-primary">{{ $actionLabel }}</a>
    @endif
</div>
