@extends('layouts.public')

@section('title', 'Kirim Bukti Pembayaran')

@section('content')
    <div>
        <p class="text-sm font-semibold tracking-wide text-[var(--primary)]">Kos Management</p>
        <h1 class="mt-2 text-xl font-bold">Kirim Bukti Pembayaran</h1>
        <p class="mt-1 text-sm text-[var(--muted)]">Unggah bukti transfer agar pembayaran bisa divalidasi admin.</p>
    </div>

    @if (session('status'))
        <div class="mt-5 rounded-[var(--radius-control)] border border-[#B7E4C7] bg-[#D5F5E3] px-4 py-3 text-sm font-medium text-[#0A6B3D]" role="status">
            {{ session('status') }}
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
                        {{ $kamar->no_kamar }} — {{ $kamar->tipe }}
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
                aria-describedby="bukti_bayar-hint @error('bukti_bayar') bukti_bayar-error @enderror"
                class="block w-full rounded-lg border bg-[var(--surface)] px-3 py-2.5 text-sm file:mr-3 file:rounded-md file:border-0 file:bg-[var(--bg)] file:px-3 file:py-1.5 file:text-sm file:font-semibold file:text-[var(--text)] focus:border-[var(--primary)] focus:outline-2 focus:outline-offset-2 focus:outline-[var(--primary)] @error('bukti_bayar') border-[var(--danger)] @else border-[var(--border)] @enderror"
            >
            <p id="bukti_bayar-hint" class="mt-1.5 text-xs text-[var(--muted)]">JPG/PNG, maksimal 2 MB.</p>
            @error('bukti_bayar')
                <p id="bukti_bayar-error" class="mt-1.5 text-sm text-[var(--danger)]" role="alert">{{ $message }}</p>
            @enderror

            <div id="preview" class="mt-3 hidden rounded-lg border border-[var(--border)] bg-[var(--bg)] p-2">
                <img id="preview-image" src="" alt="Pratinjau bukti pembayaran" class="max-h-64 w-full rounded-md object-contain">
            </div>
        </div>

        <button
            type="submit"
            data-loading-text="Mengirim..."
            class="h-11 w-full rounded-lg bg-[var(--accent)] text-sm font-semibold text-[var(--text)] transition-colors hover:bg-[#F5BE2E] active:bg-[#E8B226] disabled:cursor-not-allowed disabled:opacity-70"
        >
            Kirim Bukti
        </button>
    </form>

    <script>
        const inputBukti = document.getElementById('bukti_bayar');
        const preview = document.getElementById('preview');
        const previewImage = document.getElementById('preview-image');
        let previewUrl = null;

        inputBukti.addEventListener('change', () => {
            const file = inputBukti.files?.[0];

            if (!file) {
                preview.classList.add('hidden');
                previewImage.removeAttribute('src');
                return;
            }

            if (previewUrl) {
                URL.revokeObjectURL(previewUrl);
            }

            previewUrl = URL.createObjectURL(file);
            previewImage.src = previewUrl;
            preview.classList.remove('hidden');
        });
    </script>
@endsection
