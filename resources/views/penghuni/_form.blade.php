{{-- Form dipakai halaman tambah dan ubah penghuni. --}}
@php
    $isEdit = isset($penghuni);
    $action = $isEdit ? route('penghuni.update', $penghuni) : route('penghuni.store');
    $kamarTerpilih = old('kamar_id', $penghuni->kamar_id ?? '');
@endphp

<form method="POST" action="{{ $action }}" class="space-y-5">
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <div>
        <label for="nama" class="mb-1.5 block text-sm font-semibold">Nama</label>
        <input
            id="nama"
            name="nama"
            type="text"
            value="{{ old('nama', $penghuni->nama ?? '') }}"
            required
            maxlength="255"
            autofocus
            aria-describedby="@error('nama') nama-error @enderror"
            class="h-11 w-full rounded-lg border bg-[var(--surface)] px-3 text-sm focus:border-[var(--primary)] focus:outline-2 focus:outline-offset-2 focus:outline-[var(--primary)] @error('nama') border-[var(--danger)] @else border-[var(--border)] @enderror"
        >
        @error('nama')
            <p id="nama-error" class="mt-1.5 text-sm text-[var(--danger)]" role="alert">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="no_hp" class="mb-1.5 block text-sm font-semibold">No. HP</label>
        <input
            id="no_hp"
            name="no_hp"
            type="tel"
            value="{{ old('no_hp', $penghuni->no_hp ?? '') }}"
            required
            maxlength="20"
            placeholder="Contoh: 081234567890"
            aria-describedby="@error('no_hp') no_hp-error @enderror"
            class="h-11 w-full rounded-lg border bg-[var(--surface)] px-3 text-sm focus:border-[var(--primary)] focus:outline-2 focus:outline-offset-2 focus:outline-[var(--primary)] @error('no_hp') border-[var(--danger)] @else border-[var(--border)] @enderror"
        >
        @error('no_hp')
            <p id="no_hp-error" class="mt-1.5 text-sm text-[var(--danger)]" role="alert">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="alamat_asal" class="mb-1.5 block text-sm font-semibold">Alamat Asal <span class="font-normal text-[var(--muted)]">(opsional)</span></label>
        <textarea
            id="alamat_asal"
            name="alamat_asal"
            rows="3"
            maxlength="255"
            aria-describedby="@error('alamat_asal') alamat_asal-error @enderror"
            class="w-full rounded-lg border bg-[var(--surface)] px-3 py-2.5 text-sm focus:border-[var(--primary)] focus:outline-2 focus:outline-offset-2 focus:outline-[var(--primary)] @error('alamat_asal') border-[var(--danger)] @else border-[var(--border)] @enderror"
        >{{ old('alamat_asal', $penghuni->alamat_asal ?? '') }}</textarea>
        @error('alamat_asal')
            <p id="alamat_asal-error" class="mt-1.5 text-sm text-[var(--danger)]" role="alert">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="tanggal_masuk" class="mb-1.5 block text-sm font-semibold">Tanggal Masuk <span class="font-normal text-[var(--muted)]">(opsional)</span></label>
        <input
            id="tanggal_masuk"
            name="tanggal_masuk"
            type="date"
            value="{{ old('tanggal_masuk', isset($penghuni->tanggal_masuk) ? $penghuni->tanggal_masuk->format('Y-m-d') : '') }}"
            aria-describedby="@error('tanggal_masuk') tanggal_masuk-error @enderror"
            class="h-11 w-full rounded-lg border bg-[var(--surface)] px-3 text-sm focus:border-[var(--primary)] focus:outline-2 focus:outline-offset-2 focus:outline-[var(--primary)] @error('tanggal_masuk') border-[var(--danger)] @else border-[var(--border)] @enderror"
        >
        @error('tanggal_masuk')
            <p id="tanggal_masuk-error" class="mt-1.5 text-sm text-[var(--danger)]" role="alert">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="kamar_id" class="mb-1.5 block text-sm font-semibold">Kamar</label>
        <select
            id="kamar_id"
            name="kamar_id"
            required
            aria-describedby="kamar_id-hint @error('kamar_id') kamar_id-error @enderror"
            class="h-11 w-full rounded-lg border bg-[var(--surface)] px-3 text-sm focus:border-[var(--primary)] focus:outline-2 focus:outline-offset-2 focus:outline-[var(--primary)] @error('kamar_id') border-[var(--danger)] @else border-[var(--border)] @enderror"
        >
            <option value="">Pilih kamar tersedia</option>
            @foreach ($daftarKamar as $kamar)
                <option value="{{ $kamar->id }}" @selected((string) $kamarTerpilih === (string) $kamar->id)>
                    {{ $kamar->no_kamar }} — {{ $kamar->tipe }} — Rp{{ number_format((float) $kamar->harga, 0, ',', '.') }}
                </option>
            @endforeach
        </select>
        @if ($daftarKamar->isEmpty())
            <p id="kamar_id-hint" class="mt-1.5 text-sm text-[var(--danger)]">
                Belum ada kamar tersedia.
                <a href="{{ route('kamar.create') }}" class="font-semibold underline">Tambah kamar</a> terlebih dahulu.
            </p>
        @else
            <p id="kamar_id-hint" class="mt-1.5 text-xs text-[var(--muted)]">Hanya kamar Tersedia yang bisa dipilih.</p>
        @endif
        @error('kamar_id')
            <p id="kamar_id-error" class="mt-1.5 text-sm text-[var(--danger)]" role="alert">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex flex-col gap-3 sm:flex-row">
        <button type="submit" data-loading-text="Menyimpan..." class="inline-flex h-11 items-center justify-center rounded-lg bg-[var(--accent)] px-5 text-sm font-semibold text-[var(--text)] transition-colors hover:bg-[#F5BE2E] active:bg-[#E8B226] disabled:cursor-not-allowed disabled:opacity-70">
            {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Penghuni' }}
        </button>
        <a href="{{ route('penghuni.index') }}" class="inline-flex h-11 items-center justify-center rounded-lg border border-[var(--border)] bg-[var(--surface)] px-5 text-sm font-semibold text-[var(--text)] transition-colors hover:bg-[var(--bg)]">
            Batal
        </a>
    </div>
</form>
