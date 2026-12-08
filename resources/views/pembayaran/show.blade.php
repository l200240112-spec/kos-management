@extends('layouts.admin')

@section('title', 'Detail Pembayaran')
@section('header', 'Detail Pembayaran')

@section('content')
    <div class="max-w-3xl space-y-4">
        <div class="rounded-xl border border-[var(--border)] bg-[var(--surface)] p-5 shadow-[var(--shadow-soft)] sm:p-6">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div>
                    <p class="text-sm text-[var(--muted)]">Nama Pengirim</p>
                    <h2 class="mt-1 text-xl font-bold">{{ $pembayaran->nama_pengirim }}</h2>
                    <p class="mt-1 text-sm text-[var(--muted)]">Kamar {{ $pembayaran->kamar?->no_kamar ?? '—' }}</p>
                </div>
                <div class="text-right">
                    <p class="mb-1.5 text-xs font-semibold text-[var(--muted)]">Status Pembayaran</p>
                    <x-status-badge :status="$pembayaran->status" />
                </div>
            </div>

            <div class="mt-6 overflow-hidden rounded-lg border border-[var(--border)] bg-[var(--bg)]">
                <img
                    src="{{ route('pembayaran.bukti', $pembayaran) }}"
                    alt="Bukti pembayaran {{ $pembayaran->nama_pengirim }}"
                    class="max-h-[480px] w-full object-contain"
                >
            </div>

            <dl class="mt-6 grid gap-4 border-t border-[var(--border)] pt-5 sm:grid-cols-2">
                <div>
                    <dt class="text-xs font-semibold text-[var(--muted)]">Kamar</dt>
                    <dd class="mt-1 text-sm">
                        <a href="{{ route('kamar.show', $pembayaran->kamar) }}" class="font-semibold text-[var(--primary)] hover:underline">
                            {{ $pembayaran->kamar->no_kamar }}
                        </a>
                        <span class="text-[var(--muted)]">— {{ $pembayaran->kamar->tipe }}</span>
                    </dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold text-[var(--muted)]">Penghuni</dt>
                    <dd class="mt-1 text-sm">{{ $pembayaran->penghuni?->nama ?? '—' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold text-[var(--muted)]">Periode</dt>
                    <dd class="mt-1 text-sm">{{ $pembayaran->periode ?: '—' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold text-[var(--muted)]">Nominal</dt>
                    <dd class="mt-1 text-sm">
                        @if ($pembayaran->nominal !== null)
                            Rp{{ number_format((float) $pembayaran->nominal, 0, ',', '.') }}
                        @else
                            —
                        @endif
                    </dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold text-[var(--muted)]">Tanggal Kirim</dt>
                    <dd class="mt-1 text-sm">{{ $pembayaran->created_at?->locale('id')->translatedFormat('d F Y H:i') ?? '—' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold text-[var(--muted)]">Waktu Validasi</dt>
                    <dd class="mt-1 text-sm">{{ $pembayaran->divalidasi_pada?->locale('id')->translatedFormat('d F Y H:i') ?? '—' }}</dd>
                </div>
            </dl>

            <div class="mt-6 border-t border-[var(--border)] pt-5">
                <p class="text-sm font-semibold">Validasi Pembayaran</p>
                <p class="mt-1 text-xs text-[var(--muted)]">Tentukan status pembayaran ini sebagai Lunas atau Belum Lunas.</p>

                <div class="mt-3 flex flex-wrap gap-3">
                    <form method="POST" action="{{ route('pembayaran.status', $pembayaran) }}">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="{{ \App\Enums\StatusPembayaran::Lunas->value }}">
                        <button type="submit" data-loading-text="Menyimpan..." class="inline-flex h-11 items-center justify-center rounded-lg bg-[var(--primary)] px-5 text-sm font-semibold text-white transition-colors hover:bg-[#095754] disabled:cursor-not-allowed disabled:opacity-70 md:h-10">
                            Tandai Lunas
                        </button>
                    </form>

                    <form method="POST" action="{{ route('pembayaran.status', $pembayaran) }}">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="{{ \App\Enums\StatusPembayaran::BelumLunas->value }}">
                        <button type="submit" data-loading-text="Menyimpan..." class="inline-flex h-11 items-center justify-center rounded-lg border border-[var(--danger)] bg-[var(--surface)] px-5 text-sm font-semibold text-[var(--danger)] transition-colors hover:bg-[#FDE2E1]/50 disabled:cursor-not-allowed disabled:opacity-70 md:h-10">
                            Tandai Belum Lunas
                        </button>
                    </form>
                </div>
            </div>

            <div class="mt-6 flex flex-wrap gap-3 border-t border-[var(--border)] pt-5">
                <a href="{{ route('pembayaran.edit', $pembayaran) }}" class="inline-flex h-11 items-center justify-center rounded-lg bg-[var(--accent)] px-4 text-sm font-semibold text-[var(--text)] md:h-10">
                    Ubah Pembayaran
                </a>
                <form method="POST" action="{{ route('pembayaran.destroy', $pembayaran) }}" onsubmit="return confirm('Hapus pembayaran ini? Bukti bayar ikut terhapus.')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="inline-flex h-11 items-center justify-center rounded-lg border border-[var(--border)] bg-[var(--surface)] px-4 text-sm font-semibold text-[var(--danger)] md:h-10">
                        Hapus
                    </button>
                </form>
                <a href="{{ route('pembayaran.index') }}" class="inline-flex h-11 items-center justify-center rounded-lg border border-[var(--border)] bg-[var(--surface)] px-4 text-sm font-semibold md:h-10">
                    Kembali
                </a>
            </div>
        </div>
    </div>
@endsection
