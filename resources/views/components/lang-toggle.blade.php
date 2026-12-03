@props(['variant' => 'dark'])

@php
    $current = pt_locale();
    $cls = $variant === 'light' ? 'lang-switch lang-switch-light' : 'lang-switch lang-switch-dark';
@endphp

<form method="POST" action="{{ route('locale.update') }}" class="{{ $cls }}" role="group" aria-label="{{ __('nav.language_switcher') }}">
    @csrf
    <button
        type="submit"
        name="locale"
        value="id"
        class="lang-btn {{ $current === 'id' ? 'is-active' : '' }}"
        aria-pressed="{{ $current === 'id' ? 'true' : 'false' }}"
    >ID</button>
    <button
        type="submit"
        name="locale"
        value="en"
        class="lang-btn {{ $current === 'en' ? 'is-active' : '' }}"
        aria-pressed="{{ $current === 'en' ? 'true' : 'false' }}"
    >EN</button>
</form>
