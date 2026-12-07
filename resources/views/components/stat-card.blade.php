@props(['title', 'value', 'caption' => null, 'icon' => null, 'variant' => 'surface'])

@php
    $isTeal = $variant === 'teal';
@endphp

<div @class([
    'relative overflow-hidden rounded-[var(--radius-card)] border p-5 shadow-[var(--shadow-soft)]',
    'border-[var(--primary)] bg-[var(--primary)] text-white' => $isTeal,
    'border-[var(--border)] bg-[var(--surface)] text-[var(--text)]' => ! $isTeal,
])>
    <p @class([
        'text-xs font-medium',
        'text-white/80' => $isTeal,
        'text-[var(--muted)]' => ! $isTeal,
    ])>{{ $title }}</p>

    <p class="mt-2 text-[32px] font-medium leading-none">{{ $value }}</p>

    @if ($caption)
        <p @class([
            'mt-2 text-xs',
            'text-white/80' => $isTeal,
            'text-[var(--muted)]' => ! $isTeal,
        ])>{{ $caption }}</p>
    @endif

    @if ($icon)
        <span @class([
            'absolute right-4 top-4 flex h-8 w-8 items-center justify-center rounded-[var(--radius-control)]',
            'bg-white/15 text-white' => $isTeal,
            'bg-[var(--bg)] text-[var(--primary)]' => ! $isTeal,
        ]) aria-hidden="true">{!! $icon !!}</span>
    @endif
</div>
