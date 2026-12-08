@extends('layouts.admin')

@section('title', 'Pembayaran')
@section('header', 'Pembayaran')

@section('content')
    <div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-base font-bold">Daftar Pembayaran</h2>
            <p class="mt-1 text-sm text-[var(--muted)]">Validasi bukti transfer dan kelola data pembayaran.</p>
        </div>
        <a href="{{ route('pembayaran.create') }}" class="inline-flex h-11 items-center justify-center gap-2 rounded-lg bg-[var(--accent)] px-4 text-sm font-semibold text-[var(--text)] transition-colors hover:bg-[#F5BE2E] active:bg-[#E8B226] md:h-10">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5v14"/><path d="M5 12h14"/></svg>
            Tambah Pembayaran
        </a>
    </div>

    <nav class="mb-4 flex flex-wrap gap-2" aria-label="Filter status pembayaran">
        @foreach ([
            'semua' => 'Semua',
            'menunggu_validasi' => 'Menunggu Validasi',
            'lunas' => 'Lunas',
            'belum_lunas' => 'Belum Lunas',
        ] as $nilai => $label)
            <a
                href="{{ route('pembayaran.index', ['status' => $nilai]) }}"
                class="inline-flex min-h-11 items-center gap-2 rounded-lg border px-4 text-sm font-semibold transition-colors md:min-h-10 {{ $status === $nilai ? 'border-[var(--primary)] bg-[var(--primary)] text-white' : 'border-[var(--border)] bg-[var(--surface)] text-[var(--text)] hover:bg-[var(--bg)]' }}"
                @if ($status === $nilai) aria-current="page" @endif
            >
                {{ $label }}
                <span class="rounded-[6px] px-1.5 py-0.5 text-xs {{ $status === $nilai ? 'bg-white/20 text-white' : 'bg-[var(--bg)] text-[var(--muted)]' }}">{{ $jumlah[$nilai] }}</span>
            </a>
        @endforeach
    </nav>

    <form method="GET" action="{{ route('pembayaran.index') }}" class="relative mb-4 w-full sm:max-w-xs" role="search">
        <input type="hidden" name="status" value="{{ $status }}">
        <label for="cari" class="sr-only">Cari pembayaran</label>
        <input
            id="cari"
            name="cari"
            type="search"
            value="{{ $cari }}"
            placeholder="Cari nama atau kamar"
            class="h-11 w-full rounded-lg border border-[var(--border)] bg-[var(--bg)] py-2 pl-3 pr-11 text-sm focus:border-[var(--primary)] focus:outline-2 focus:outline-offset-2 focus:outline-[var(--primary)]"
        >
        <button type="submit" class="absolute right-0 top-0 flex h-11 w-11 items-center justify-center rounded-r-lg text-[var(--muted)] hover:text-[var(--text)]" aria-label="Cari">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
        </button>
    </form>

    <div class="rounded-xl border border-[var(--border)] bg-[var(--surface)]">
        @if ($daftarPembayaran->isEmpty())
            <div class="p-5">
                @if ($cari !== '')
                    <x-empty-state
                        title="Pembayaran tidak ditemukan"
                        message="Tidak ada pembayaran yang cocok dengan pencarian."
                    >
                        <x-slot:action>
                            <a href="{{ route('pembayaran.index', ['status' => $status]) }}" class="inline-flex h-11 items-center justify-center rounded-lg border border-[var(--border)] bg-[var(--surface)] px-4 text-sm font-semibold md:h-10">
                                Hapus Pencarian
                            </a>
                        </x-slot:action>
                    </x-empty-state>
                @else
                    <x-empty-state
                        title="Belum ada pembayaran"
                        message="Pembayaran dari form publik atau tambah manual akan muncul di sini."
                    >
                        <x-slot:action>
                            <a href="{{ route('pembayaran.create') }}" class="inline-flex h-11 items-center justify-center rounded-lg bg-[var(--accent)] px-4 text-sm font-semibold md:h-10">
                                Tambah Pembayaran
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
                            <th scope="col">Tanggal Kirim</th>
                            <th scope="col">Nama</th>
                            <th scope="col">Kamar</th>
                            <th scope="col">Bukti</th>
                            <th scope="col">Status</th>
                            <th scope="col" class="text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($daftarPembayaran as $pembayaran)
                            <tr>
                                <td data-label="Tanggal Kirim">{{ $pembayaran->created_at?->locale('id')->translatedFormat('d M Y') ?? '—' }}</td>
                                <td data-label="Nama" class="font-semibold">{{ $pembayaran->nama_pengirim }}</td>
                                <td data-label="Kamar">{{ $pembayaran->kamar?->no_kamar ?? '—' }}</td>
                                <td data-label="Bukti">
                                    <a href="{{ route('pembayaran.bukti', $pembayaran) }}" target="_blank" rel="noopener" class="text-sm font-semibold text-[var(--primary)] hover:underline">Lihat Bukti</a>
                                </td>
                                <td data-label="Status">
                                    <x-status-badge :status="$pembayaran->status" />
                                </td>
                                <td data-label="Aksi">
                                    <div class="flex items-center justify-end gap-3">
                                        <a href="{{ route('pembayaran.show', $pembayaran) }}" class="text-sm font-semibold text-[var(--primary)] hover:underline">Lihat</a>
                                        <a href="{{ route('pembayaran.edit', $pembayaran) }}" class="text-sm font-semibold text-[var(--primary)] hover:underline">Ubah</a>
                                        <form method="POST" action="{{ route('pembayaran.destroy', $pembayaran) }}" onsubmit="return confirm('Hapus pembayaran ini? Bukti bayar ikut terhapus.')">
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
