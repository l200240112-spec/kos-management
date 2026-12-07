@extends('layouts.admin')

@section('title', 'Detail Kamar')
@section('header', 'Detail Kamar')

@section('content')
    <div class="max-w-2xl space-y-4">
        <div class="rounded-xl border border-[var(--border)] bg-[var(--surface)] p-5 sm:p-6">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div>
                    <p class="text-sm text-[var(--muted)]">Nomor Kamar</p>
                    <h2 class="mt-1 text-xl font-bold">{{ $kamar->no_kamar }}</h2>
                </div>
                <x-status-badge :status="$kamar->status" />
            </div>

            <dl class="mt-6 grid gap-4 border-t border-[var(--border)] pt-5 sm:grid-cols-2">
                <div>
                    <dt class="text-xs font-semibold text-[var(--muted)]">Tipe</dt>
                    <dd class="mt-1 text-sm">{{ $kamar->tipe }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold text-[var(--muted)]">Harga per Bulan</dt>
                    <dd class="mt-1 text-sm">Rp{{ number_format((float) $kamar->harga, 0, ',', '.') }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold text-[var(--muted)]">Penghuni Aktif</dt>
                    <dd class="mt-1 text-sm">{{ $kamar->penghuniAktif?->nama ?? 'Belum ada' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold text-[var(--muted)]">Riwayat Pembayaran</dt>
                    <dd class="mt-1 text-sm">{{ $kamar->pembayaran->count() }} pembayaran</dd>
                </div>
            </dl>

            <div class="mt-6 flex flex-wrap gap-3 border-t border-[var(--border)] pt-5">
                <a href="{{ route('kamar.edit', $kamar) }}" class="inline-flex h-11 items-center justify-center rounded-lg bg-[var(--accent)] px-4 text-sm font-semibold text-[var(--text)] md:h-10">
                    Ubah Kamar
                </a>
                <a href="{{ route('kamar.index') }}" class="inline-flex h-11 items-center justify-center rounded-lg border border-[var(--border)] bg-[var(--surface)] px-4 text-sm font-semibold md:h-10">
                    Kembali
                </a>
            </div>
        </div>
    </div>
@endsection
