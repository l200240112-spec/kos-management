@props(['pembayaran'])

<x-modal :id="'modal-bukti-'.$pembayaran->id" title="Cek Bukti Pembayaran">
    <img
        src="{{ route('pembayaran.bukti', $pembayaran) }}"
        alt="Bukti pembayaran dari {{ $pembayaran->nama_pengirim }}"
        width="600"
        height="800"
        class="max-h-[50vh] w-full rounded-lg border border-[var(--border)] bg-[var(--bg)] object-contain"
    >

    <dl class="grid gap-3 text-sm sm:grid-cols-2">
        <div>
            <dt class="text-xs font-semibold text-[var(--muted)]">Nama Pengirim</dt>
            <dd class="mt-1 font-semibold">{{ $pembayaran->nama_pengirim }}</dd>
        </div>
        <div>
            <dt class="text-xs font-semibold text-[var(--muted)]">Kamar</dt>
            <dd class="mt-1">{{ $pembayaran->kamar?->no_kamar ?? '-' }}</dd>
        </div>
        <div>
            <dt class="text-xs font-semibold text-[var(--muted)]">Periode</dt>
            <dd class="mt-1">
                @if ($pembayaran->periode_bulan && $pembayaran->periode_tahun)
                    {{ $pembayaran->periode_bulan }}/{{ $pembayaran->periode_tahun }}
                @else
                    -
                @endif
            </dd>
        </div>
        <div>
            <dt class="text-xs font-semibold text-[var(--muted)]">Nominal</dt>
            <dd class="mt-1">
                @if ($pembayaran->nominal !== null)
                    Rp{{ number_format((float) $pembayaran->nominal, 0, ',', '.') }}
                @else
                    -
                @endif
            </dd>
        </div>
        <div class="sm:col-span-2">
            <dt class="text-xs font-semibold text-[var(--muted)]">Status Saat Ini</dt>
            <dd class="mt-1"><x-status-badge :status="$pembayaran->status" /></dd>
        </div>
    </dl>

    <div class="flex flex-col gap-3 border-t border-[var(--border)] pt-4 sm:flex-row">
        <form method="POST" action="{{ route('pembayaran.validasi', $pembayaran) }}" class="sm:flex-1">
            @csrf
            @method('PATCH')
            <input type="hidden" name="status" value="lunas">
            <button type="submit" class="inline-flex h-11 w-full items-center justify-center gap-2 rounded-lg bg-[#D5F5E3] text-sm font-semibold text-[#0A6B3D] transition-colors hover:bg-[#BDEDD3]">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>
                Lunas
            </button>
        </form>
        <form method="POST" action="{{ route('pembayaran.validasi', $pembayaran) }}" class="sm:flex-1">
            @csrf
            @method('PATCH')
            <input type="hidden" name="status" value="belum_lunas">
            <button type="submit" class="inline-flex h-11 w-full items-center justify-center gap-2 rounded-lg bg-[#FDE2E1] text-sm font-semibold text-[#B42318] transition-colors hover:bg-[#F8CFCD]">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 8v5"/><path d="M12 17v.01"/><circle cx="12" cy="12" r="9"/></svg>
                Belum Lunas
            </button>
        </form>
    </div>
</x-modal>
