@extends('layouts.admin')

@section('title', 'Pembayaran')
@section('header', 'Pembayaran')

@section('content')
    <div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-base font-bold">Daftar Pembayaran</h2>
            <p class="mt-1 text-sm text-[var(--muted)]">Validasi bukti bayar dari penghuni. Data Menunggu Validasi tampil paling atas.</p>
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

    <div class="rounded-xl border border-[var(--border)] bg-[var(--surface)]">
        @if ($daftarPembayaran->isEmpty())
            <div class="p-5">
                <x-empty-state
                    title="Belum ada pembayaran"
                    message="Kiriman bukti dari form publik atau pembayaran yang ditambahkan admin akan tampil di sini."
                />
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
                                <td data-label="Tanggal Kirim">
                                    <span class="block font-semibold">{{ $pembayaran->created_at->translatedFormat('d M Y') }}</span>
                                    <span class="text-xs text-[var(--muted)]">{{ $pembayaran->created_at->format('H:i') }} WIB</span>
                                </td>
                                <td data-label="Nama">
                                    <span class="font-semibold">{{ $pembayaran->nama_pengirim }}</span>
                                    @if ($pembayaran->penghuni)
                                        <span class="block text-xs text-[var(--muted)]">Penghuni {{ $pembayaran->penghuni->nama }}</span>
                                    @endif
                                </td>
                                <td data-label="Kamar">{{ $pembayaran->kamar?->no_kamar ?? '-' }}</td>
                                <td data-label="Bukti">
                                    <button
                                        type="button"
                                        class="inline-flex min-h-11 items-center gap-1.5 rounded-lg border border-[var(--border)] px-3 text-sm font-semibold text-[var(--primary)] hover:bg-[var(--bg)] md:min-h-10"
                                        data-modal-target="modal-bukti-{{ $pembayaran->id }}"
                                    >
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                                        Cek Bukti
                                    </button>
                                </td>
                                <td data-label="Status">
                                    <x-status-badge :status="$pembayaran->status" />
                                </td>
                                <td data-label="Aksi">
                                    <div class="flex items-center justify-end gap-3">
                                        <a href="{{ route('pembayaran.edit', $pembayaran) }}" class="text-sm font-semibold text-[var(--primary)] hover:underline">Ubah</a>
                                        <form method="POST" action="{{ route('pembayaran.destroy', $pembayaran) }}" onsubmit="return confirm('Hapus pembayaran ini? File bukti ikut terhapus.')">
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

            @foreach ($daftarPembayaran as $pembayaran)
                <x-modal-bukti :pembayaran="$pembayaran" />
            @endforeach
        @endif
    </div>
@endsection
