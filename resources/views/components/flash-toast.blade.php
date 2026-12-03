@if (session()->has('message'))
    <div wire:key="toast-msg-{{ md5(session('message') . microtime(true)) }}" x-data
        x-init="window.dispatchEvent(new CustomEvent('toast', { detail: { type: 'success', message: @js(session('message')) } }))"
        class="hidden"></div>
@endif
@if (session()->has('error'))
    <div wire:key="toast-err-{{ md5(session('error') . microtime(true)) }}" x-data
        x-init="window.dispatchEvent(new CustomEvent('toast', { detail: { type: 'error', message: @js(session('error')) } }))"
        class="hidden"></div>
@endif
@if (session()->has('resep_message'))
    <div wire:key="toast-rsp-{{ md5(session('resep_message') . microtime(true)) }}" x-data
        x-init="window.dispatchEvent(new CustomEvent('toast', { detail: { type: 'success', message: @js(session('resep_message')) } }))"
        class="hidden"></div>
@endif
