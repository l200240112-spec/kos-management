{{-- Form dipakai halaman tambah dan ubah pembayaran. --}}
@php
    $isEdit = isset($pembayaran);
    $action = $isEdit ? route('pembayaran.update', $pembayaran) : route('pembayaran.store');
@endphp

<form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="space-y-5">
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <div>
        <label for="kamar_id" class="mb-1.5 block text-sm font-semibold">Kamar</label>
        <select
            id="kamar_id"
            name="kamar_id"
            required
            aria-describedby="@error('kamar_id') kamar_id-error @enderror"
            class="h-11 w-full rounded-lg border bg-[var(--surface)] px-3 text-sm focus:border-[var(--primary)] focus:outline-2 focus:outline-offset-2 focus:outline-[var(--primary)] @error('kamar_id') border-[var(--danger)] @else border-[var(--border)] @enderror"
        >
            <option value="">Pilih kamar</option>
            @foreach ($daftarKamar as $kamar)
                <option value="{{ $kamar->id }}" @selected((string) old('kamar_id', $pembayaran->kamar_id ?? '') === (string) $kamar->id)>
                    {{ $kamar->no_kamar }} — {{ $kamar->tipe }}
                </option>
            @endforeach
        </select>
        @error('kamar_id')
            <p id="kamar_id-error" class="mt-1.5 text-sm text-[var(--danger)]" role="alert">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="nama_pengirim" class="mb-1.5 block text-sm font-semibold">Nama Pengirim</label>
        <input
            id="nama_pengirim"
            name="nama_pengirim"
            type="text"
            value="{{ old('nama_pengirim', $pembayaran->nama_pengirim ?? '') }}"
            required
            maxlength="255"
            aria-describedby="@error('nama_pengirim') nama_pengirim-error @enderror"
            class="h-11 w-full rounded-lg border bg-[var(--surface)] px-3 text-sm focus:border-[var(--primary)] focus:outline-2 focus:outline-offset-2 focus:outline-[var(--primary)] @error('nama_pengirim') border-[var(--danger)] @else border-[var(--border)] @enderror"
        >
        @error('nama_pengirim')
            <p id="nama_pengirim-error" class="mt-1.5 text-sm text-[var(--danger)]" role="alert">{{ $message }}</p>
        @enderror
    </div>

    <div class="grid gap-5 sm:grid-cols-2">
        <div>
            <label for="nominal" class="mb-1.5 block text-sm font-semibold">Nominal</label>
            <div class="flex items-center gap-2">
                <span class="text-sm font-semibold text-[var(--muted)]">Rp</span>
                <input
                    id="nominal"
                    name="nominal"
                    type="number"
                    min="0"
                    step="0.01"
                    value="{{ old('nominal', $pembayaran->nominal ?? '') }}"
                    required
                    aria-describedby="@error('nominal') nominal-error @enderror"
                    class="h-11 w-full rounded-lg border bg-[var(--surface)] px-3 text-sm focus:border-[var(--primary)] focus:outline-2 focus:outline-offset-2 focus:outline-[var(--primary)] @error('nominal') border-[var(--danger)] @else border-[var(--border)] @enderror"
                >
            </div>
            @error('nominal')
                <p id="nominal-error" class="mt-1.5 text-sm text-[var(--danger)]" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="periode" class="mb-1.5 block text-sm font-semibold">Periode</label>
            <input
                id="periode"
                name="periode"
                type="text"
                value="{{ old('periode', $pembayaran->periode ?? now()->locale('id')->translatedFormat('F Y')) }}"
                required
                maxlength="50"
                placeholder="Contoh: Desember 2026"
                aria-describedby="@error('periode') periode-error @enderror"
                class="h-11 w-full rounded-lg border bg-[var(--surface)] px-3 text-sm focus:border-[var(--primary)] focus:outline-2 focus:outline-offset-2 focus:outline-[var(--primary)] @error('periode') border-[var(--danger)] @else border-[var(--border)] @enderror"
            >
            @error('periode')
                <p id="periode-error" class="mt-1.5 text-sm text-[var(--danger)]" role="alert">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div>
        <label for="bukti_bayar" class="mb-1.5 block text-sm font-semibold">
            Foto Bukti Pembayaran
            @if ($isEdit)
                <span class="font-normal text-[var(--muted)]">(opsional)</span>
            @endif
        </label>
        <input
            id="bukti_bayar"
            name="bukti_bayar"
            type="file"
            accept="image/jpeg,image/png"
            @required(! $isEdit)
            aria-describedby="bukti_bayar-hint @error('bukti_bayar') bukti_bayar-error @enderror"
            class="block w-full rounded-lg border bg-[var(--surface)] px-3 py-2.5 text-sm file:mr-3 file:rounded-md file:border-0 file:bg-[var(--bg)] file:px-3 file:py-1.5 file:text-sm file:font-semibold file:text-[var(--text)] focus:border-[var(--primary)] focus:outline-2 focus:outline-offset-2 focus:outline-[var(--primary)] @error('bukti_bayar') border-[var(--danger)] @else border-[var(--border)] @enderror"
        >
        <p id="bukti_bayar-hint" class="mt-1.5 text-xs text-[var(--muted)]">JPG/PNG, maksimal 2 MB.</p>
        @if ($isEdit)
            <p class="mt-1.5 text-xs text-[var(--muted)]">
                Bukti saat ini:
                <a href="{{ route('pembayaran.bukti', $pembayaran) }}" target="_blank" rel="noopener" class="font-semibold text-[var(--primary)] hover:underline">Lihat Bukti</a>
            </p>
        @endif
        @error('bukti_bayar')
            <p id="bukti_bayar-error" class="mt-1.5 text-sm text-[var(--danger)]" role="alert">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex flex-col gap-3 sm:flex-row">
        <button type="submit" data-loading-text="Menyimpan..." class="inline-flex h-11 items-center justify-center rounded-lg bg-[var(--accent)] px-5 text-sm font-semibold text-[var(--text)] transition-colors hover:bg-[#F5BE2E] active:bg-[#E8B226] disabled:cursor-not-allowed disabled:opacity-70">
            {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Pembayaran' }}
        </button>
        <a href="{{ route('pembayaran.index') }}" class="inline-flex h-11 items-center justify-center rounded-lg border border-[var(--border)] bg-[var(--surface)] px-5 text-sm font-semibold text-[var(--text)] transition-colors hover:bg-[var(--bg)]">
            Batal
        </a>
    </div>
</form>
