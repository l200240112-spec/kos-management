@extends('layouts.admin')

@section('title', 'Detail Pembayaran')
@section('header', 'Detail Pembayaran')

@section('content')
    <div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-base font-bold">Detail Pembayaran</h2>
            <p class="mt-1 text-sm text-[var(--muted)]">Periksa bukti lalu validasi status pembayaran.</p>
        </div>
        <a href="{{ route('pembayaran.index') }}" class="inline-flex h-11 items-center justify-center rounded-[var(--radius-control)] border border-[var(--border)] bg-[var(--surface)] px-4 text-sm font-semibold hover:bg-[var(--bg)] md:h-10">
            Kembali
        </a>
    </div>

    <div class="grid gap-5 lg:grid-cols-[1.1fr_1fr]">
        <section class="rounded-[var(--radius-card)] border border-[var(--border)] bg-[var(--surface)] p-4 sm:p-5">
            <h3 class="mb-3 text-base font-bold">Bukti Bayar</h3>
            <a href="{{ route('pembayaran.bukti', $pembayaran) }}" target="_blank" rel="noopener" class="block overflow-hidden rounded-[var(--radius-control)] border border-[var(--border)] bg-[var(--bg)]">
                <img src="{{ route('pembayaran.bukti', $pembayaran) }}" alt="Bukti pembayaran dari {{ $pembayaran->nama_pengirim }}" class="max-h-[520px] w-full object-contain">
            </a>
            <p class="mt-2 text-xs text-[var(--muted)]">Klik foto untuk membuka ukuran penuh.</p>
        </section>

        <section class="rounded-[var(--radius-card)] border border-[var(--border)] bg-[var(--surface)] p-5">
            <div class="flex items-center justify-between gap-3">
                <h3 class="text-base font-bold">Data Pengirim</h3>
                <x-status-badge :status="$pembayaran->status" />
            </div>

            <dl class="mt-4 divide-y divide-[var(--border)] text-sm">
                <div class="flex items-start justify-between gap-4 py-3">
                    <dt class="text-[var(--muted)]">Nama</dt>
                    <dd class="text-right font-semibold">{{ $pembayaran->nama_pengirim }}</dd>
                </div>
                <div class="flex items-start justify-between gap-4 py-3">
                    <dt class="text-[var(--muted)]">Kamar</dt>
                    <dd class="text-right font-semibold">{{ $pembayaran->kamar?->no_kamar }} — {{ $pembayaran->kamar?->tipe }}</dd>
                </div>
                <div class="flex items-start justify-between gap-4 py-3">
                    <dt class="text-[var(--muted)]">Periode</dt>
                    <dd class="text-right font-semibold">{{ $pembayaran->periode ?: '-' }}</dd>
                </div>
                <div class="flex items-start justify-between gap-4 py-3">
                    <dt class="text-[var(--muted)]">Nominal</dt>
                    <dd class="text-right font-semibold">
                        @if ($pembayaran->nominal !== null)
                            Rp{{ number_format((float) $pembayaran->nominal, 0, ',', '.') }}
                        @else
                            -
                        @endif
                    </dd>
                </div>
                <div class="flex items-start justify-between gap-4 py-3">
                    <dt class="text-[var(--muted)]">Tanggal Kirim</dt>
                    <dd class="text-right font-semibold">{{ $pembayaran->created_at?->locale('id')->translatedFormat('d F Y H:i') }}</dd>
                </div>
                <div class="flex items-start justify-between gap-4 py-3">
                    <dt class="text-[var(--muted)]">Waktu Validasi</dt>
                    <dd class="text-right font-semibold">{{ $pembayaran->divalidasi_pada?->locale('id')->translatedFormat('d F Y H:i') ?? 'Belum divalidasi' }}</dd>
                </div>
            </dl>

            <div class="mt-5 grid gap-2 sm:grid-cols-2">
                <form method="POST" action="{{ route('pembayaran.status', $pembayaran) }}">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" value="lunas">
                    <button type="submit" data-loading-text="Menyimpan..." class="inline-flex h-11 w-full items-center justify-center rounded-[var(--radius-control)] bg-[#D5F5E3] px-4 text-sm font-semibold text-[#0A6B3D] transition-colors hover:bg-[#C3EBD5] disabled:cursor-not-allowed disabled:opacity-70">
                        Tandai Lunas
                    </button>
                </form>
                <form method="POST" action="{{ route('pembayaran.status', $pembayaran) }}">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" value="belum_lunas">
                    <button type="submit" data-loading-text="Menyimpan..." class="inline-flex h-11 w-full items-center justify-center rounded-[var(--radius-control)] bg-[#FDE2E1] px-4 text-sm font-semibold text-[#B42318] transition-colors hover:bg-[#FBD3D1] disabled:cursor-not-allowed disabled:opacity-70">
                        Tandai Belum Lunas
                    </button>
                </form>
            </div>

            <div class="mt-3 flex flex-col gap-2 sm:flex-row">
                <a href="{{ route('pembayaran.edit', $pembayaran) }}" class="inline-flex h-11 flex-1 items-center justify-center rounded-[var(--radius-control)] border border-[var(--border)] bg-[var(--surface)] px-4 text-sm font-semibold hover:bg-[var(--bg)]">
                    Ubah Data
                </a>
                <form method="POST" action="{{ route('pembayaran.destroy', $pembayaran) }}" onsubmit="return confirm('Hapus pembayaran ini? Bukti bayar juga akan dihapus permanen.')" class="flex-1">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="inline-flex h-11 w-full items-center justify-center rounded-[var(--radius-control)] border border-[#F5C2BE] bg-[var(--surface)] px-4 text-sm font-semibold text-[var(--danger)] hover:bg-[#FDE2E1]/50">
                        Hapus Pembayaran
                    </button>
                </form>
            </div>
        </section>
    </div>
@endsection
