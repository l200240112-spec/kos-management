{{-- Form dipakai halaman tambah dan ubah pembayaran. --}}
@php
    $isEdit = isset($pembayaran);
    $action = $isEdit ? route('pembayaran.update', $pembayaran) : route('pembayaran.store');
    $bulan = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];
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
            data-filter-kamar
            aria-describedby="@error('kamar_id') kamar_id-error @enderror"
            class="h-11 w-full rounded-lg border bg-[var(--surface)] px-3 text-sm focus:border-[var(--primary)] focus:outline-2 focus:outline-offset-2 focus:outline-[var(--primary)] @error('kamar_id') border-[var(--danger)] @else border-[var(--border)] @enderror"
        >
            <option value="">Pilih kamar</option>
            @foreach ($daftarKamar as $kamar)
                <option value="{{ $kamar->id }}" @selected((string) old('kamar_id', $pembayaran->kamar_id ?? '') === (string) $kamar->id)>
                    {{ $kamar->no_kamar }} - {{ $kamar->tipe }}
                </option>
            @endforeach
        </select>
        @error('kamar_id')
            <p id="kamar_id-error" class="mt-1.5 text-sm text-[var(--danger)]" role="alert">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="penghuni_id" class="mb-1.5 block text-sm font-semibold">Penghuni <span class="font-normal text-[var(--muted)]">(opsional)</span></label>
        <select
            id="penghuni_id"
            name="penghuni_id"
            data-filter-penghuni
            aria-describedby="penghuni_id-hint @error('penghuni_id') penghuni_id-error @enderror"
            class="h-11 w-full rounded-lg border bg-[var(--surface)] px-3 text-sm focus:border-[var(--primary)] focus:outline-2 focus:outline-offset-2 focus:outline-[var(--primary)] @error('penghuni_id') border-[var(--danger)] @else border-[var(--border)] @enderror"
        >
            <option value="">Tanpa penghuni</option>
            @foreach ($daftarPenghuni as $penghuni)
                <option
                    value="{{ $penghuni->id }}"
                    data-kamar="{{ $penghuni->kamar_id }}"
                    @selected((string) old('penghuni_id', $pembayaran->penghuni_id ?? '') === (string) $penghuni->id)
                >
                    {{ $penghuni->nama }} ({{ $penghuni->kamar?->no_kamar ?? '-' }})
                </option>
            @endforeach
        </select>
        <p id="penghuni_id-hint" class="mt-1.5 text-xs text-[var(--muted)]">Pilihan penghuni mengikuti kamar yang dipilih.</p>
        @error('penghuni_id')
            <p id="penghuni_id-error" class="mt-1.5 text-sm text-[var(--danger)]" role="alert">{{ $message }}</p>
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
            maxlength="100"
            aria-describedby="@error('nama_pengirim') nama_pengirim-error @enderror"
            class="h-11 w-full rounded-lg border bg-[var(--surface)] px-3 text-sm focus:border-[var(--primary)] focus:outline-2 focus:outline-offset-2 focus:outline-[var(--primary)] @error('nama_pengirim') border-[var(--danger)] @else border-[var(--border)] @enderror"
        >
        @error('nama_pengirim')
            <p id="nama_pengirim-error" class="mt-1.5 text-sm text-[var(--danger)]" role="alert">{{ $message }}</p>
        @enderror
    </div>

    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label for="periode_bulan" class="mb-1.5 block text-sm font-semibold">Periode Bulan <span class="font-normal text-[var(--muted)]">(opsional)</span></label>
            <select
                id="periode_bulan"
                name="periode_bulan"
                aria-describedby="@error('periode_bulan') periode_bulan-error @enderror"
                class="h-11 w-full rounded-lg border bg-[var(--surface)] px-3 text-sm focus:border-[var(--primary)] focus:outline-2 focus:outline-offset-2 focus:outline-[var(--primary)] @error('periode_bulan') border-[var(--danger)] @else border-[var(--border)] @enderror"
            >
                <option value="">Pilih bulan</option>
                @foreach ($bulan as $angka => $nama)
                    <option value="{{ $angka }}" @selected((string) old('periode_bulan', $pembayaran->periode_bulan ?? '') === (string) $angka)>{{ $nama }}</option>
                @endforeach
            </select>
            @error('periode_bulan')
                <p id="periode_bulan-error" class="mt-1.5 text-sm text-[var(--danger)]" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="periode_tahun" class="mb-1.5 block text-sm font-semibold">Periode Tahun <span class="font-normal text-[var(--muted)]">(opsional)</span></label>
            <input
                id="periode_tahun"
                name="periode_tahun"
                type="number"
                min="1900"
                max="2100"
                step="1"
                placeholder="Contoh: 2026"
                value="{{ old('periode_tahun', $pembayaran->periode_tahun ?? '') }}"
                aria-describedby="@error('periode_tahun') periode_tahun-error @enderror"
                class="h-11 w-full rounded-lg border bg-[var(--surface)] px-3 text-sm focus:border-[var(--primary)] focus:outline-2 focus:outline-offset-2 focus:outline-[var(--primary)] @error('periode_tahun') border-[var(--danger)] @else border-[var(--border)] @enderror"
            >
            @error('periode_tahun')
                <p id="periode_tahun-error" class="mt-1.5 text-sm text-[var(--danger)]" role="alert">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div>
        <label for="nominal" class="mb-1.5 block text-sm font-semibold">Nominal <span class="font-normal text-[var(--muted)]">(opsional)</span></label>
        <div class="flex items-center gap-2">
            <span class="text-sm font-semibold text-[var(--muted)]">Rp</span>
            <input
                id="nominal"
                name="nominal"
                type="number"
                min="0"
                step="0.01"
                value="{{ old('nominal', $pembayaran->nominal ?? '') }}"
                aria-describedby="@error('nominal') nominal-error @enderror"
                class="h-11 w-full rounded-lg border bg-[var(--surface)] px-3 text-sm focus:border-[var(--primary)] focus:outline-2 focus:outline-offset-2 focus:outline-[var(--primary)] @error('nominal') border-[var(--danger)] @else border-[var(--border)] @enderror"
            >
        </div>
        @error('nominal')
            <p id="nominal-error" class="mt-1.5 text-sm text-[var(--danger)]" role="alert">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <span class="mb-1.5 block text-sm font-semibold">Foto Bukti <span class="font-normal text-[var(--muted)]">{{ $isEdit ? '(opsional, unggah untuk mengganti)' : '' }}</span></span>
        <input
            id="bukti"
            name="bukti"
            type="file"
            accept="image/jpeg,image/png"
            @required(! $isEdit)
            class="sr-only peer"
            data-preview="bukti-pratinjau"
            data-preview-label="bukti-nama"
            aria-describedby="bukti-hint @error('bukti') bukti-error @enderror"
        >
        <label
            for="bukti"
            class="flex cursor-pointer flex-col items-center justify-center gap-2 rounded-lg border-2 border-dashed border-[var(--border)] bg-[var(--bg)] px-4 py-5 text-center transition-colors hover:border-[var(--primary)] peer-focus:outline-2 peer-focus:outline-offset-2 peer-focus:outline-[var(--primary)] @error('bukti') border-[var(--danger)] @enderror"
        >
            <svg class="h-7 w-7 text-[var(--muted)]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" x2="12" y1="3" y2="15"/></svg>
            <span id="bukti-nama" class="text-sm font-semibold">{{ $isEdit && $pembayaran->bukti_bayar ? 'Ganti foto bukti' : 'Pilih foto bukti' }}</span>
            <span id="bukti-hint" class="text-xs text-[var(--muted)]">JPG atau PNG, maksimal 2 MB</span>
        </label>
        <img id="bukti-pratinjau" src="" alt="Pratinjau bukti pembayaran" width="600" height="450" class="mt-3 hidden max-h-64 w-full rounded-lg border border-[var(--border)] bg-[var(--bg)] object-contain">
        @if ($isEdit && $pembayaran->bukti_bayar)
            <a href="{{ route('pembayaran.bukti', $pembayaran) }}" target="_blank" rel="noopener" class="mt-2 inline-block text-xs font-semibold text-[var(--primary)] hover:underline">Lihat bukti saat ini</a>
        @endif
        @error('bukti')
            <p id="bukti-error" class="mt-1.5 text-sm text-[var(--danger)]" role="alert">{{ $message }}</p>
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
