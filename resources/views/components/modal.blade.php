@props([
    'id',
    'title' => '',
])

<div id="{{ $id }}" class="modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="{{ $id }}_title">
    <div class="modal-panel">
        <div class="card-header">
            <h3 id="{{ $id }}_title" class="card-title">{{ $title }}</h3>
            <button type="button" class="btn btn-secondary btn-sm" onclick="document.getElementById('{{ $id }}')?.classList.remove('is-open')">
                {{ __('common.close') }}
            </button>
        </div>
        <div class="card-body">
            {{ $slot }}
        </div>
    </div>
</div>
