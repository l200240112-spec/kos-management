{{-- Form ubah kamar: nomor kamar tetap, tipe dan harga bisa diperbarui. --}}
<form method="POST" action="{{ route('kamar.update', $kamar) }}" class="space-y-5">
    @csrf
    @method('PUT')

    <div>
        <p class="mb-1.5 block text-sm font-semibold">Nomor Kamar</p>
        <p id="no_kamar" class="flex h-11 items-center rounded-lg border border-[var(--border)] bg-[var(--bg)] px-3 text-sm font-semibold">{{ $kamar->no_kamar }}</p>
        <p class="mt-1.5 text-xs text-[var(--muted)]">Nomor kamar tidak dapat diubah.</p>
    </div>

    <div>
        <label for="tipe" class="mb-1.5 block text-sm font-semibold">Tipe Kamar</label>
        <input
            id="tipe"
            name="tipe"
            type="text"
            value="{{ old('tipe', $kamar->tipe) }}"
            required
            maxlength="100"
            autofocus
            placeholder="Contoh: A, B"
            aria-describedby="@error('tipe') tipe-error @enderror"
            class="h-11 w-full rounded-lg border bg-[var(--surface)] px-3 text-sm focus:border-[var(--primary)] focus:outline-2 focus:outline-offset-2 focus:outline-[var(--primary)] @error('tipe') border-[var(--danger)] @else border-[var(--border)] @enderror"
        >
        @error('tipe')
            <p id="tipe-error" class="mt-1.5 text-sm text-[var(--danger)]" role="alert">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="harga" class="mb-1.5 block text-sm font-semibold">Harga per Bulan</label>
        <div class="flex items-center gap-2">
            <span class="text-sm font-semibold text-[var(--muted)]">Rp</span>
            <input
                id="harga"
                name="harga"
                type="number"
                min="0"
                step="0.01"
                value="{{ old('harga', $kamar->harga) }}"
                required
                aria-describedby="harga-hint @error('harga') harga-error @enderror"
                class="h-11 w-full rounded-lg border bg-[var(--surface)] px-3 text-sm focus:border-[var(--primary)] focus:outline-2 focus:outline-offset-2 focus:outline-[var(--primary)] @error('harga') border-[var(--danger)] @else border-[var(--border)] @enderror"
            >
        </div>
        <p id="harga-hint" class="mt-1.5 text-xs text-[var(--muted)]">Masukkan angka tanpa titik, contoh 750000.</p>
        @error('harga')
            <p id="harga-error" class="mt-1.5 text-sm text-[var(--danger)]" role="alert">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex flex-col gap-3 sm:flex-row">
        <button type="submit" data-loading-text="Menyimpan..." class="inline-flex h-11 items-center justify-center rounded-lg bg-[var(--accent)] px-5 text-sm font-semibold text-[var(--text)] transition-colors hover:bg-[#F5BE2E] active:bg-[#E8B226] disabled:cursor-not-allowed disabled:opacity-70">
            Simpan Perubahan
        </button>
        <a href="{{ route('kamar.index') }}" class="inline-flex h-11 items-center justify-center rounded-lg border border-[var(--border)] bg-[var(--surface)] px-5 text-sm font-semibold text-[var(--text)] transition-colors hover:bg-[var(--bg)]">
            Batal
        </a>
    </div>
</form>
