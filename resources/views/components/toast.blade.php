@if(session('success') || session('error'))
    <div class="toast-region" id="toastRegion" role="status" aria-live="polite">
        @if(session('success'))
            <div class="toast-item">
                <span>{{ session('success') }}</span>
                <button type="button" class="text-[12px] font-semibold text-white/80 hover:text-white cursor-pointer" onclick="this.closest('.toast-item').remove()">{{ __('common.close') }}</button>
            </div>
        @endif
        @if(session('error'))
            <div class="toast-item is-danger">
                <span>{{ session('error') }}</span>
                <button type="button" class="text-[12px] font-semibold text-white/80 hover:text-white cursor-pointer" onclick="this.closest('.toast-item').remove()">{{ __('common.close') }}</button>
            </div>
        @endif
    </div>
    <script>
        setTimeout(() => {
            document.getElementById('toastRegion')?.remove();
        }, 6500);
    </script>
@endif
