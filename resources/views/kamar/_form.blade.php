{{-- Form ubah kamar: nomor kamar tetap, tipe dan harga bisa diperbarui. --}}
@php
    $statusAktif = $status ?? 'semua';
@endphp

<form method="POST" action="{{ route('kamar.update', $kamar) }}" class="space-y-5">
    @csrf
    @method('PUT')
    <input type="hidden" name="status" value="{{ $statusAktif }}">

    <div>
        <p class="mb-1.5 block text-sm font-semibold">Nomor Kamar</p>
        <p id="no_kamar" class="flex h-11 items-center rounded-lg border border-[var(--border)] bg-[var(--bg)] px-3 text-sm font-semibold">{{ $kamar->no_kamar }}</p>
        <p class="mt-1.5 text-xs text-[var(--muted)]">Nomor kamar tidak dapat diubah.</p>
    </div>

    <div>
        <label for="tipe" class="mb-1.5 block text-sm font-semibold">Tipe Kamar</label>
        <select
            id="tipe"
            name="tipe"
            required
            autofocus
            aria-describedby="@error('tipe') tipe-error @enderror"
            class="h-11 w-full rounded-lg border bg-[var(--surface)] px-3 text-sm focus:border-[var(--primary)] focus:outline-2 focus:outline-offset-2 focus:outline-[var(--primary)] @error('tipe') border-[var(--danger)] @else border-[var(--border)] @enderror"
        >
            @foreach (\App\Models\Kamar::TIPE_KAMAR as $tipe)
                <option value="{{ $tipe }}" @selected(old('tipe', $kamar->tipe) === $tipe)>{{ $tipe }}</option>
            @endforeach
        </select>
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
        <a href="{{ route('kamar.index', $statusAktif === 'semua' ? [] : ['status' => $statusAktif]) }}" class="inline-flex h-11 items-center justify-center rounded-lg border border-[var(--border)] bg-[var(--surface)] px-5 text-sm font-semibold text-[var(--text)] transition-colors hover:bg-[var(--bg)]">
            Batal
        </a>
    </div>
</form>
