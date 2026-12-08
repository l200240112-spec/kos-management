@props(['status'])

@php
    $badge = $status;

    if (! $badge instanceof \App\Enums\StatusKamar && ! $badge instanceof \App\Enums\StatusPembayaran) {
        $badge = \App\Enums\StatusKamar::tryFrom((string) $status)
            ?? \App\Enums\StatusPembayaran::tryFrom((string) $status);
    }

    $warna = $badge?->warna() ?? ['bg' => '#EEF2F6', 'text' => '#475569'];
    $label = $badge?->label() ?? ucfirst((string) $status);
    $icon = $badge?->icon();
@endphp

<span
    class="inline-flex items-center gap-1.5 rounded-[6px] px-2.5 py-1 text-xs font-semibold"
    style="background-color: {{ $warna['bg'] }}; color: {{ $warna['text'] }};"
>
    @if ($icon)
        <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $icon !!}</svg>
    @endif
    {{ $label }}
</span>
