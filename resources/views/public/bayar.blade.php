@extends('layouts.public')

@section('title', 'Kirim Bukti Pembayaran')

@section('content')
    <div class="mb-6 flex items-center gap-3">
        <span class="flex h-10 w-10 items-center justify-center rounded-[var(--radius-avatar)] bg-[var(--primary)] text-base font-bold text-white" aria-hidden="true">K</span>
        <div>
            <p class="text-xs font-semibold uppercase tracking-wide text-[var(--muted)]">Kos Management</p>
            <h1 class="text-xl font-bold text-[var(--text)]">Kirim Bukti Pembayaran</h1>
        </div>
    </div>

    <form method="POST" action="{{ route('bayar.store') }}" enctype="multipart/form-data" class="space-y-5">
        @csrf

        <div>
            <label for="nama_pengirim" class="mb-1.5 block text-sm font-semibold">Nama</label>
            <input
                id="nama_pengirim"
                name="nama_pengirim"
                type="text"
                value="{{ old('nama_pengirim') }}"
                required
                maxlength="100"
                autocomplete="name"
                aria-describedby="@error('nama_pengirim') nama_pengirim-error @enderror"
                class="h-11 w-full rounded-[var(--radius-control)] border bg-[var(--surface)] px-3 text-sm focus:border-[var(--primary)] focus:outline-2 focus:outline-offset-2 focus:outline-[var(--primary)] @error('nama_pengirim') border-[var(--danger)] @else border-[var(--border)] @enderror"
            >
            @error('nama_pengirim')
                <p id="nama_pengirim-error" class="mt-1.5 text-sm text-[var(--danger)]" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="kamar_id" class="mb-1.5 block text-sm font-semibold">Nomor Kamar</label>
            <select
                id="kamar_id"
                name="kamar_id"
                required
                aria-describedby="@error('kamar_id') kamar_id-error @enderror"
                class="h-11 w-full rounded-[var(--radius-control)] border bg-[var(--surface)] px-3 text-sm focus:border-[var(--primary)] focus:outline-2 focus:outline-offset-2 focus:outline-[var(--primary)] @error('kamar_id') border-[var(--danger)] @else border-[var(--border)] @enderror"
            >
                <option value="" disabled @selected(old('kamar_id') === null)>Pilih nomor kamar</option>
                @foreach ($daftarKamar as $kamar)
                    <option value="{{ $kamar->id }}" @selected((string) old('kamar_id') === (string) $kamar->id)>
                        {{ $kamar->no_kamar }}
                    </option>
                @endforeach
            </select>
            @error('kamar_id')
                <p id="kamar_id-error" class="mt-1.5 text-sm text-[var(--danger)]" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="bukti_bayar" class="mb-1.5 block text-sm font-semibold">Foto Bukti Pembayaran</label>
            <input
                id="bukti_bayar"
                name="bukti_bayar"
                type="file"
                accept="image/jpeg,image/png"
                required
                data-preview-target="bukti-preview"
                aria-describedby="bukti_bayar-hint @error('bukti_bayar') bukti_bayar-error @enderror"
                class="block w-full rounded-[var(--radius-control)] border bg-[var(--surface)] px-3 py-2.5 text-sm file:mr-3 file:rounded-[var(--radius-control)] file:border-0 file:bg-[var(--bg)] file:px-3 file:py-2 file:text-sm file:font-semibold file:text-[var(--text)] focus:border-[var(--primary)] focus:outline-2 focus:outline-offset-2 focus:outline-[var(--primary)] @error('bukti_bayar') border-[var(--danger)] @else border-[var(--border)] @enderror"
            >
            <p id="bukti_bayar-hint" class="mt-1.5 text-xs text-[var(--muted)]">JPG/PNG, maksimal 2 MB.</p>
            <img id="bukti-preview" src="" alt="Pratinjau foto bukti" class="mt-3 hidden max-h-56 w-full rounded-[var(--radius-control)] border border-[var(--border)] object-contain">
            @error('bukti_bayar')
                <p id="bukti_bayar-error" class="mt-1.5 text-sm text-[var(--danger)]" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <button
            type="submit"
            data-loading-text="Mengirim..."
            class="inline-flex h-11 w-full items-center justify-center rounded-[var(--radius-control)] bg-[var(--accent)] px-5 text-sm font-semibold text-[var(--text)] transition-colors hover:bg-[#F5BE2E] active:bg-[#E8B226] disabled:cursor-not-allowed disabled:opacity-70"
        >
            Kirim Bukti
        </button>
    </form>
@endsection
