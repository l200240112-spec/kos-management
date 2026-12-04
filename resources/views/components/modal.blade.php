@props([
    'id',
    'title' => 'Cek Bukti Pembayaran',
])

<dialog id="{{ $id }}" class="m-auto rounded-xl border border-[var(--border)] bg-[var(--surface)] p-0 shadow-xl backdrop:bg-black/50 max-w-lg w-full">
    <div class="flex items-center justify-between border-b border-[var(--border)] px-6 py-4">
        <h2 class="text-base font-bold text-[var(--text)]">{{ $title }}</h2>
        <button type="button" onclick="document.getElementById('{{ $id }}').close()" class="rounded-lg p-1 text-[var(--muted)] hover:bg-[var(--bg)]" aria-label="Tutup modal">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>
    </div>
    <div class="p-6 space-y-4">
        {{ $slot }}
    </div>
</dialog>
