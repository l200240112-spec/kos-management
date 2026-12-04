@props([
    'variant' => 'primary',
    'type' => 'submit',
])

@php
    $classes = match ($variant) {
        'primary' => 'h-11 md:h-10 px-4 rounded-[8px] bg-[var(--accent)] text-[var(--text)] font-semibold text-sm transition-colors hover:bg-[#F5BE2E] focus:outline-2 focus:outline-offset-2 focus:outline-[var(--primary)] active:bg-[#E8B226] flex items-center justify-center gap-2 cursor-pointer',
        'secondary' => 'h-11 md:h-10 px-4 rounded-[8px] border border-[var(--border)] bg-[var(--surface)] text-[var(--text)] font-semibold text-sm transition-colors hover:bg-[var(--bg)] focus:outline-2 focus:outline-offset-2 focus:outline-[var(--primary)] active:bg-[#E8E8E5] flex items-center justify-center gap-2 cursor-pointer',
        'danger' => 'h-11 md:h-10 px-4 rounded-[8px] bg-[var(--danger)] text-white font-semibold text-sm transition-colors hover:bg-[#9E1F15] focus:outline-2 focus:outline-offset-2 focus:outline-[var(--danger)] active:bg-[#8A1A12] flex items-center justify-center gap-2 cursor-pointer',
        default => 'h-11 md:h-10 px-4 rounded-[8px] bg-[var(--accent)] text-[var(--text)] font-semibold text-sm transition-colors hover:bg-[#F5BE2E] focus:outline-2 focus:outline-offset-2 focus:outline-[var(--primary)] active:bg-[#E8B226] flex items-center justify-center gap-2 cursor-pointer',
    };
@endphp

<button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</button>
