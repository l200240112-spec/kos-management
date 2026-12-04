@extends('layouts.admin')

@section('title', 'Detail Penghuni')
@section('header', 'Detail Penghuni')

@section('content')
    <div class="max-w-2xl space-y-4">
        <div class="rounded-xl border border-[var(--border)] bg-[var(--surface)] p-5 sm:p-6">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div>
                    <p class="text-sm text-[var(--muted)]">Nama Penghuni</p>
                    <h2 class="mt-1 text-xl font-bold">{{ $penghuni->nama }}</h2>
                    <p class="mt-1 text-sm text-[var(--muted)]">Kamar {{ $penghuni->kamar?->no_kamar ?? '-' }}</p>
                </div>
                @if ($penghuni->pembayaranTerbaru)
                    <x-status-badge :status="$penghuni->pembayaranTerbaru->status" />
                @else
                    <span class="text-xs font-medium text-[var(--muted)]">Belum ada pembayaran</span>
                @endif
            </div>

            <dl class="mt-6 grid gap-4 border-t border-[var(--border)] pt-5 sm:grid-cols-2">
                <div>
                    <dt class="text-xs font-semibold text-[var(--muted)]">No. HP</dt>
                    <dd class="mt-1 text-sm">{{ $penghuni->no_hp }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold text-[var(--muted)]">Tanggal Masuk</dt>
                    <dd class="mt-1 text-sm">{{ $penghuni->tanggal_masuk?->translatedFormat('d F Y') ?? '-' }}</dd>
                </div>
                <div class="sm:col-span-2">
                    <dt class="text-xs font-semibold text-[var(--muted)]">Alamat Asal</dt>
                    <dd class="mt-1 text-sm">{{ $penghuni->alamat_asal ?: '-' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold text-[var(--muted)]">Riwayat Pembayaran</dt>
                    <dd class="mt-1 text-sm">{{ $penghuni->pembayaran->count() }} pembayaran</dd>
                </div>
            </dl>

            <div class="mt-6 flex flex-wrap gap-3 border-t border-[var(--border)] pt-5">
                <a href="{{ route('penghuni.edit', $penghuni) }}" class="inline-flex h-11 items-center justify-center rounded-lg bg-[var(--accent)] px-4 text-sm font-semibold text-[var(--text)] md:h-10">
                    Ubah Penghuni
                </a>
                <a href="{{ route('penghuni.index') }}" class="inline-flex h-11 items-center justify-center rounded-lg border border-[var(--border)] bg-[var(--surface)] px-4 text-sm font-semibold md:h-10">
                    Kembali
                </a>
            </div>
        </div>
    </div>
@endsection
