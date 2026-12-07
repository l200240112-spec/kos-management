@props(['title' => null, 'message' => null])

<div class="flex flex-col items-center justify-center gap-3 px-4 py-10 text-center">
    <div class="flex h-12 w-12 items-center justify-center rounded-full bg-[var(--bg)] text-[var(--muted)]">
        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M3 21h18"/>
            <path d="M5 21V7l8-4v18"/>
            <path d="M19 21V11l-6-4"/>
        </svg>
    </div>

    @if ($title)
        <h3 class="text-sm font-bold text-[var(--text)]">{{ $title }}</h3>
    @endif

    @if ($message)
        <p class="max-w-sm text-sm text-[var(--muted)]">{{ $message }}</p>
    @endif

    @isset($action)
        <div class="mt-1 flex flex-wrap justify-center gap-2">
            {{ $action }}
        </div>
    @endisset
</div>
