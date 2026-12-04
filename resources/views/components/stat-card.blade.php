@props([
    'title',
    'value',
    'caption' => null,
    'icon',
    'variant' => 'default'
])

@php
    $isTeal = $variant === 'teal';
@endphp

<div class="rounded-xl border border-[var(--border)] {{ $isTeal ? 'bg-[var(--primary)] text-white' : 'bg-[var(--surface)] text-[var(--text)]' }} p-5 shadow-[0_1px_2px_rgba(0,0,0,.04)] relative overflow-hidden flex flex-col justify-between">
    <div class="flex items-start justify-between">
        <div>
            <p class="text-sm font-medium {{ $isTeal ? 'text-white/80' : 'text-[var(--muted)]' }}">{{ $title }}</p>
            <p class="mt-2 text-[32px] font-semibold tracking-tight">{{ $value }}</p>
        </div>
        <div class="flex h-8 w-8 items-center justify-center rounded-lg {{ $isTeal ? 'bg-white/10 text-white' : 'bg-[var(--bg)] text-[var(--primary)]' }}">
            {!! $icon !!}
        </div>
    </div>
    @if($caption)
        <p class="mt-4 text-xs {{ $isTeal ? 'text-white/80' : 'text-[var(--muted)]' }}">{{ $caption }}</p>
    @endif
</div>
