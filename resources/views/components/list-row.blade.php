@props([
    'kamar',
    'title',
    'subtitle',
    'badge' => null,
    'action' => null,
])

<div class="flex items-center justify-between rounded-xl border border-[var(--border)] bg-[var(--surface)] p-4 shadow-[0_1px_2px_rgba(0,0,0,.04)]">
    <div class="flex items-center gap-3.5">
        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-[10px] bg-[var(--primary)] text-sm font-bold text-white">
            {{ $kamar }}
        </div>
        <div>
            <p class="text-sm font-semibold text-[var(--text)]">{{ $title }}</p>
            <p class="text-xs text-[var(--muted)]">{{ $subtitle }}</p>
        </div>
    </div>
    <div class="flex items-center gap-3">
        @if($badge)
            {{ $badge }}
        @endif
        @if($action)
            {{ $action }}
        @endif
    </div>
</div>
