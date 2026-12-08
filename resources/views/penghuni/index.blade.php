@extends('layouts.admin')

@section('title', 'Penghuni')
@section('header', 'Penghuni')

@section('content')
    <div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-base font-bold">Daftar Penghuni</h2>
            <p class="mt-1 text-sm text-[var(--muted)]">Kelola data penghuni dan kamar yang ditempati.</p>
        </div>
        <a href="{{ route('penghuni.create') }}" class="inline-flex h-11 items-center justify-center gap-2 rounded-lg bg-[var(--accent)] px-4 text-sm font-semibold text-[var(--text)] transition-colors hover:bg-[#F5BE2E] active:bg-[#E8B226] md:h-10">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5v14"/><path d="M5 12h14"/></svg>
            Tambah Penghuni
        </a>
    </div>

    <form method="GET" action="{{ route('penghuni.index') }}" class="relative mb-4 w-full sm:max-w-xs" role="search">
        <label for="cari" class="sr-only">Cari penghuni</label>
        <input
            id="cari"
            name="cari"
            type="search"
            value="{{ $cari }}"
            placeholder="Cari nama, HP, atau kamar"
            class="h-11 w-full rounded-lg border border-[var(--border)] bg-[var(--bg)] py-2 pl-3 pr-11 text-sm focus:border-[var(--primary)] focus:outline-2 focus:outline-offset-2 focus:outline-[var(--primary)]"
        >
        <button type="submit" class="absolute right-0 top-0 flex h-11 w-11 items-center justify-center rounded-r-lg text-[var(--muted)] hover:text-[var(--text)]" aria-label="Cari">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
        </button>
    </form>

    <div class="rounded-xl border border-[var(--border)] bg-[var(--surface)]">
        @if ($daftarPenghuni->isEmpty())
            <div class="p-5">
                @if ($cari !== '')
                    <x-empty-state
                        title="Penghuni tidak ditemukan"
                        message="Tidak ada penghuni yang cocok dengan pencarian &quot;{{ $cari }}&quot;."
                    >
                        <x-slot:action>
                            <a href="{{ route('penghuni.index') }}" class="inline-flex h-11 items-center justify-center rounded-lg border border-[var(--border)] bg-[var(--surface)] px-4 text-sm font-semibold md:h-10">
                                Hapus Pencarian
                            </a>
                        </x-slot:action>
                    </x-empty-state>
                @else
                    <x-empty-state
                        title="Belum ada penghuni"
                        message="Tambahkan penghuni pertama dan tempatkan di kamar yang tersedia."
                    >
                        <x-slot:action>
                            <a href="{{ route('penghuni.create') }}" class="inline-flex h-11 items-center justify-center rounded-lg bg-[var(--accent)] px-4 text-sm font-semibold md:h-10">
                                Tambah Penghuni
                            </a>
                        </x-slot:action>
                    </x-empty-state>
                @endif
            </div>
        @else
            <div class="overflow-hidden rounded-xl">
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
                                <td data-label="Kamar">{{ $penghuni->kamar?->no_kamar ?? '—' }}</td>
                                <td data-label="Status Pembayaran">
                                    <x-status-badge :status="$penghuni->statusPembayaran" />
                                </td>
                                <td data-label="Aksi">
                                    <div class="flex items-center justify-end gap-3">
                                        <a href="{{ route('penghuni.edit', $penghuni) }}" class="text-sm font-semibold text-[var(--primary)] hover:underline">Ubah</a>
                                        <form method="POST" action="{{ route('penghuni.destroy', $penghuni) }}" onsubmit="return confirm('Hapus penghuni ini? Kamar akan kembali tersedia.')">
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
