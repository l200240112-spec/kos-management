@props(['status'])

@php
    if (! $status instanceof \App\Enums\StatusKamar && ! $status instanceof \App\Enums\StatusPembayaran) {
        $status = \App\Enums\StatusKamar::tryFrom((string) $status)
            ?? \App\Enums\StatusPembayaran::tryFrom((string) $status);
    }

    $warna = $status?->warna() ?? ['bg' => '#EEF2F6', 'text' => '#475569'];
    $label = $status?->label() ?? ucfirst((string) $status);
    $icon = $status?->icon();
@endphp

<span
    class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-[6px] px-2.5 py-1 text-xs font-semibold"
    style="background-color: {{ $warna['bg'] }}; color: {{ $warna['text'] }};"
>
    @if ($icon)
        <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $icon !!}</svg>
    @endif
    {{ $label }}
</span>
