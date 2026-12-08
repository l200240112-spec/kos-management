@extends('layouts.admin')

@section('title', 'Penghuni')
@section('header', 'Penghuni')

@section('content')
    <div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-base font-bold">Daftar Penghuni</h2>
            <p class="mt-1 text-sm text-[var(--muted)]">Kelola data penghuni dan status pembayarannya.</p>
        </div>
        <div class="flex flex-col gap-2 sm:flex-row sm:items-center">
            <form method="GET" action="{{ route('penghuni.index') }}" class="flex items-center gap-2">
                <label for="penghuni-cari" class="sr-only">Cari penghuni</label>
                <input
                    id="penghuni-cari"
                    name="q"
                    type="search"
                    value="{{ $pencarian }}"
                    placeholder="Cari nama, HP, atau kamar"
                    class="h-11 w-full rounded-[var(--radius-control)] border border-[var(--border)] bg-[var(--surface)] px-3 text-sm focus:border-[var(--primary)] focus:outline-2 focus:outline-offset-2 focus:outline-[var(--primary)] sm:w-60 md:h-10"
                >
                <button type="submit" class="inline-flex h-11 shrink-0 items-center justify-center rounded-[var(--radius-control)] border border-[var(--border)] bg-[var(--surface)] px-4 text-sm font-semibold hover:bg-[var(--bg)] md:h-10">
                    Cari
                </button>
            </form>
            <a href="{{ route('penghuni.create') }}" class="inline-flex h-11 items-center justify-center gap-2 rounded-[var(--radius-control)] bg-[var(--accent)] px-4 text-sm font-semibold text-[var(--text)] transition-colors hover:bg-[#F5BE2E] active:bg-[#E8B226] md:h-10">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5v14"/><path d="M5 12h14"/></svg>
                Tambah Penghuni
            </a>
        </div>
    </div>

    <div class="rounded-[var(--radius-card)] border border-[var(--border)] bg-[var(--surface)]">
        @if ($daftarPenghuni->isEmpty())
            <div class="p-5">
                @if ($pencarian !== '')
                    <x-empty-state
                        title="Penghuni tidak ditemukan"
                        message="Tidak ada penghuni yang cocok dengan pencarian. Coba kata kunci lain."
                    >
                        <x-slot:action>
                            <a href="{{ route('penghuni.index') }}" class="inline-flex h-11 items-center justify-center rounded-[var(--radius-control)] border border-[var(--border)] bg-[var(--surface)] px-4 text-sm font-semibold md:h-10">
                                Hapus Pencarian
                            </a>
                        </x-slot:action>
                    </x-empty-state>
                @else
                    <x-empty-state
                        title="Belum ada penghuni"
                        message="Tambahkan penghuni pertama untuk mengisi kamar yang tersedia."
                    >
                        <x-slot:action>
                            <a href="{{ route('penghuni.create') }}" class="inline-flex h-11 items-center justify-center rounded-[var(--radius-control)] bg-[var(--accent)] px-4 text-sm font-semibold md:h-10">
                                Tambah Penghuni
                            </a>
                        </x-slot:action>
                    </x-empty-state>
                @endif
            </div>
        @else
            <div class="overflow-hidden rounded-[var(--radius-card)]">
                <table class="tabel-responsif">
                    <thead>
                        <tr>
                            <th scope="col">Nama</th>
                            <th scope="col">No. HP</th>
                            <th scope="col">Kamar</th>
                            <th scope="col">Status Pembayaran</th>
                            <th scope="col" class="text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($daftarPenghuni as $penghuni)
                            <tr>
                                <td data-label="Nama">
                                    <a href="{{ route('penghuni.show', $penghuni) }}" class="font-semibold text-[var(--primary)] hover:underline">{{ $penghuni->nama }}</a>
                                </td>
                                <td data-label="No. HP">{{ $penghuni->no_hp }}</td>
                                <td data-label="Kamar">
                                    @if ($penghuni->kamar)
                                        <a href="{{ route('kamar.show', $penghuni->kamar) }}" class="text-[var(--primary)] hover:underline">{{ $penghuni->kamar->no_kamar }}</a>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td data-label="Status Pembayaran">
                                    <x-status-badge :status="$penghuni->statusPembayaran" />
                                </td>
                                <td data-label="Aksi">
                                    <div class="flex items-center justify-end gap-3">
                                        <a href="{{ route('penghuni.show', $penghuni) }}" class="text-sm font-semibold text-[var(--primary)] hover:underline">Detail</a>
                                        <a href="{{ route('penghuni.edit', $penghuni) }}" class="text-sm font-semibold text-[var(--primary)] hover:underline">Ubah</a>
                                        <form method="POST" action="{{ route('penghuni.destroy', $penghuni) }}" onsubmit="return confirm('Hapus penghuni ini? Kamar akan kembali tersedia dan data diri dihapus permanen.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-sm font-semibold text-[var(--danger)] hover:underline">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
