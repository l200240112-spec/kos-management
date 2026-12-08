@props(['avatar', 'title', 'description' => null, 'stackedTrailing' => false])

<div @class([
    'flex gap-3 rounded-[var(--radius-control)] border border-[var(--border)] p-3',
    'items-center justify-between' => ! $stackedTrailing,
    'flex-col items-stretch' => $stackedTrailing,
])>
    <div class="flex min-w-0 items-center gap-3">
        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-[var(--radius-avatar)] bg-[var(--primary)] text-sm font-bold text-white">
            {{ $avatar }}
        </span>
        <div class="min-w-0">
            <p class="truncate text-sm font-semibold text-[var(--text)]">{{ $title }}</p>
            @if ($description)
                <p class="truncate text-xs text-[var(--muted)]">{{ $description }}</p>
            @endif
        </div>
    </div>

    @isset($trailing)
        <div @class([
            'shrink-0',
            'pl-[52px]' => $stackedTrailing,
        ])>{{ $trailing }}</div>
    @endisset
</div>
