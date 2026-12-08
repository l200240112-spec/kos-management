@extends('layouts.admin')

@section('title', 'Detail Penghuni')
@section('header', 'Detail Penghuni')

@section('content')
    <div class="max-w-3xl space-y-4">
        <div class="rounded-[var(--radius-card)] border border-[var(--border)] bg-[var(--surface)] p-5 sm:p-6">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div>
                    <p class="text-sm text-[var(--muted)]">Nama Penghuni</p>
                    <h2 class="mt-1 text-xl font-bold">{{ $penghuni->nama }}</h2>
                </div>
                <x-status-badge :status="$penghuni->statusPembayaran" />
            </div>

            <dl class="mt-6 grid gap-4 border-t border-[var(--border)] pt-5 sm:grid-cols-2">
                <div>
                    <dt class="text-xs font-semibold text-[var(--muted)]">Nomor HP</dt>
                    <dd class="mt-1 text-sm">{{ $penghuni->no_hp }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold text-[var(--muted)]">Kamar</dt>
                    <dd class="mt-1 text-sm">
                        @if ($penghuni->kamar)
                            <a href="{{ route('kamar.show', $penghuni->kamar) }}" class="font-semibold text-[var(--primary)] hover:underline">
                                {{ $penghuni->kamar->no_kamar }} - {{ $penghuni->kamar->tipe }}
                            </a>
                        @else
                            -
                        @endif
                    </dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold text-[var(--muted)]">Alamat Asal</dt>
                    <dd class="mt-1 text-sm">{{ $penghuni->alamat_asal ?: '-' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold text-[var(--muted)]">Tanggal Masuk</dt>
                    <dd class="mt-1 text-sm">{{ $penghuni->tanggal_masuk?->locale('id')->translatedFormat('d F Y') ?? '-' }}</dd>
                </div>
            </dl>

            <div class="mt-6 flex flex-wrap gap-3 border-t border-[var(--border)] pt-5">
                <a href="{{ route('penghuni.edit', $penghuni) }}" class="inline-flex h-11 items-center justify-center rounded-[var(--radius-control)] bg-[var(--accent)] px-4 text-sm font-semibold text-[var(--text)] md:h-10">
                    Ubah Data
                </a>
                <a href="{{ route('penghuni.index') }}" class="inline-flex h-11 items-center justify-center rounded-[var(--radius-control)] border border-[var(--border)] bg-[var(--surface)] px-4 text-sm font-semibold md:h-10">
                    Kembali
                </a>
                <form method="POST" action="{{ route('penghuni.destroy', $penghuni) }}" onsubmit="return confirm('Hapus penghuni ini? Kamar akan kembali tersedia dan data diri dihapus permanen.')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="inline-flex h-11 items-center justify-center rounded-[var(--radius-control)] border border-[#F5C2BE] bg-[var(--surface)] px-4 text-sm font-semibold text-[var(--danger)] hover:bg-[#FDE2E1]/50 md:h-10">
                        Hapus Penghuni
                    </button>
                </form>
            </div>
        </div>

        <div class="rounded-[var(--radius-card)] border border-[var(--border)] bg-[var(--surface)]">
            <div class="border-b border-[var(--border)] p-5">
                <h3 class="text-base font-bold">Riwayat Pembayaran</h3>
                <p class="mt-1 text-sm text-[var(--muted)]">Pembayaran terbaru tampil paling atas.</p>
            </div>

            @if ($penghuni->pembayaran->isEmpty())
                <div class="p-5">
                    <x-empty-state
                        title="Belum ada pembayaran"
                        message="Penghuni ini belum memiliki riwayat pembayaran."
                    />
                </div>
            @else
                <div class="overflow-hidden rounded-b-[var(--radius-card)]">
                    <table class="tabel-responsif">
                        <thead>
                            <tr>
                                <th scope="col">Tanggal</th>
                                <th scope="col">Periode</th>
                                <th scope="col">Nominal</th>
                                <th scope="col">Status</th>
                                <th scope="col">Bukti</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($penghuni->pembayaran as $pembayaran)
                                <tr>
                                    <td data-label="Tanggal">{{ $pembayaran->created_at?->locale('id')->translatedFormat('d M Y H:i') }}</td>
                                    <td data-label="Periode">{{ $pembayaran->periode ?: '-' }}</td>
                                    <td data-label="Nominal">
                                        @if ($pembayaran->nominal !== null)
                                            Rp{{ number_format((float) $pembayaran->nominal, 0, ',', '.') }}
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td data-label="Status">
                                        <x-status-badge :status="$pembayaran->status" />
                                    </td>
                                    <td data-label="Bukti">
                                        <a href="{{ route('pembayaran.bukti', $pembayaran) }}" target="_blank" rel="noopener" class="text-sm font-semibold text-[var(--primary)] hover:underline">Lihat</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
@endsection
