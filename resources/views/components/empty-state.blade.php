@props([
    'title' => 'Belum ada data',
    'message' => 'Data belum tersedia saat ini.',
    'action' => null,
])

<div class="flex flex-col items-center justify-center rounded-xl border border-dashed border-[var(--border)] bg-[var(--surface)] p-12 text-center">
    <div class="flex h-12 w-12 items-center justify-center rounded-full bg-[var(--bg)] text-[var(--muted)]">
        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
    </div>
    <h3 class="mt-4 text-sm font-semibold text-[var(--text)]">{{ $title }}</h3>
    <p class="mt-1 text-xs text-[var(--muted)] max-w-sm">{{ $message }}</p>
    @if($action)
        <div class="mt-6">
            {{ $action }}
        </div>
    @endif
</div>
