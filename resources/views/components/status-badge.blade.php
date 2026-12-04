@props([
    'status',
])

@php
    $enum = is_string($status) ? \App\Enums\StatusPembayaran::tryFrom($status) ?? \App\Enums\StatusKamar::tryFrom($status) : $status;
    $label = method_exists($enum, 'label') ? $enum->label() : (is_string($status) ? $status : '');
    $warna = method_exists($enum, 'warna') ? $enum->warna() : ['bg' => '#F2F1ED', 'text' => '#141414'];
    $icon = method_exists($enum, 'icon') ? $enum->icon() : '';
@endphp

<span class="inline-flex items-center gap-1.5 rounded-md px-2.5 py-1 text-xs font-semibold" style="background-color: {{ $warna['bg'] }}; color: {{ $warna['text'] }};">
    @if($icon)
        <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            {!! $icon !!}
        </svg>
    @endif
    <span>{{ $label }}</span>
</span>
