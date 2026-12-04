@extends('layouts.public')

@section('title', 'Kirim Bukti Pembayaran')

@section('content')
    <p class="text-sm font-semibold tracking-wide text-[var(--primary)]">Kos Management</p>
    <h1 class="mt-2 text-xl font-bold">Kirim Bukti Pembayaran</h1>
    <p class="mt-2 text-sm text-[var(--muted)]">Isi nama, pilih nomor kamar, lalu unggah foto bukti transfer.</p>

    @if (session('sukses'))
        <div class="mt-5 rounded-lg border border-[#B7E4C7] bg-[#D5F5E3] px-4 py-3 text-sm font-medium text-[#0A6B3D]" role="status">
            {{ session('sukses') }}
        </div>
    @endif

    <form method="POST" action="{{ route('bayar.store') }}" enctype="multipart/form-data" class="mt-6 space-y-5">
        @csrf

        <div>
            <label for="nama" class="mb-1.5 block text-sm font-semibold">Nama</label>
            <input
                id="nama"
                name="nama"
                type="text"
                value="{{ old('nama') }}"
                required
                maxlength="100"
                autocomplete="name"
                aria-describedby="@error('nama') nama-error @enderror"
                class="h-11 w-full rounded-lg border bg-[var(--surface)] px-3 text-sm focus:border-[var(--primary)] focus:outline-2 focus:outline-offset-2 focus:outline-[var(--primary)] @error('nama') border-[var(--danger)] @else border-[var(--border)] @enderror"
            >
            @error('nama')
                <p id="nama-error" class="mt-1.5 text-sm text-[var(--danger)]" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="kamar_id" class="mb-1.5 block text-sm font-semibold">Nomor Kamar</label>
            <select
                id="kamar_id"
                name="kamar_id"
                required
                aria-describedby="@error('kamar_id') kamar_id-error @enderror"
                class="h-11 w-full rounded-lg border bg-[var(--surface)] px-3 text-sm focus:border-[var(--primary)] focus:outline-2 focus:outline-offset-2 focus:outline-[var(--primary)] @error('kamar_id') border-[var(--danger)] @else border-[var(--border)] @enderror"
            >
                <option value="">Pilih nomor kamar</option>
                @foreach ($daftarKamar as $kamar)
                    <option value="{{ $kamar->id }}" @selected((string) old('kamar_id') === (string) $kamar->id)>
                        {{ $kamar->no_kamar }} - {{ $kamar->tipe }}
                    </option>
                @endforeach
            </select>
            @error('kamar_id')
                <p id="kamar_id-error" class="mt-1.5 text-sm text-[var(--danger)]" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <span class="mb-1.5 block text-sm font-semibold">Foto Bukti Pembayaran</span>
            <input
                id="bukti"
                name="bukti"
                type="file"
                accept="image/jpeg,image/png"
                required
                class="sr-only peer"
                data-preview="bukti-pratinjau"
                data-preview-label="bukti-nama"
                aria-describedby="@error('bukti') bukti-error @enderror"
            >
            <label
                for="bukti"
                class="flex cursor-pointer flex-col items-center justify-center gap-2 rounded-lg border-2 border-dashed border-[var(--border)] bg-[var(--bg)] px-4 py-6 text-center transition-colors hover:border-[var(--primary)] peer-focus:outline-2 peer-focus:outline-offset-2 peer-focus:outline-[var(--primary)] @error('bukti') border-[var(--danger)] @enderror"
            >
                <svg class="h-8 w-8 text-[var(--muted)]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" x2="12" y1="3" y2="15"/></svg>
                <span id="bukti-nama" class="text-sm font-semibold text-[var(--text)]">Pilih foto bukti</span>
                <span class="text-xs text-[var(--muted)]">JPG atau PNG, maksimal 2 MB</span>
            </label>
            <img id="bukti-pratinjau" src="" alt="Pratinjau bukti pembayaran" width="600" height="450" class="mt-3 hidden max-h-72 w-full rounded-lg border border-[var(--border)] bg-[var(--bg)] object-contain">
            @error('bukti')
                <p id="bukti-error" class="mt-1.5 text-sm text-[var(--danger)]" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <button
            type="submit"
            data-loading-text="Mengirim..."
            class="inline-flex h-11 w-full items-center justify-center rounded-lg bg-[var(--accent)] text-sm font-semibold text-[var(--text)] transition-colors hover:bg-[#F5BE2E] active:bg-[#E8B226] disabled:cursor-not-allowed disabled:opacity-70"
        >
            Kirim Bukti
        </button>
    </form>
@endsection
