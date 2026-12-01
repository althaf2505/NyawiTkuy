@props(['title' => 'Belum ada data', 'description' => 'Data akan muncul di sini setelah tersedia.', 'actionUrl' => null, 'actionLabel' => null])

<div style="padding:48px 24px;text-align:center;border:1px dashed var(--line);border-radius:6px;background:#fcfcfa;">
    <h3 style="font-family:var(--serif);font-size:22px;font-weight:400;color:var(--forest);margin-bottom:8px;">{{ $title }}</h3>
    <p style="color:var(--muted);font-size:13px;max-width:460px;margin:0 auto 18px;">{{ $description }}</p>
    @if($actionUrl && $actionLabel)
        <a href="{{ $actionUrl }}" class="btn btn-primary">{{ $actionLabel }}</a>
    @endif
</div>
