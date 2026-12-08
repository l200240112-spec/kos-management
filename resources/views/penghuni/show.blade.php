@extends('layouts.admin')

@section('title', 'Detail Penghuni')
@section('header', 'Detail Penghuni')

@section('content')
    <div class="max-w-3xl space-y-4">
        <div class="rounded-xl border border-[var(--border)] bg-[var(--surface)] p-5 shadow-[var(--shadow-soft)] sm:p-6">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div>
                    <p class="text-sm text-[var(--muted)]">Nama Penghuni</p>
                    <h2 class="mt-1 text-xl font-bold">{{ $penghuni->nama }}</h2>
                    <p class="mt-1 text-sm text-[var(--muted)]">{{ $penghuni->no_hp }}</p>
                </div>
                <div class="text-right">
                    <p class="mb-1.5 text-xs font-semibold text-[var(--muted)]">Status Pembayaran</p>
                    <x-status-badge :status="$penghuni->statusPembayaran" />
                </div>
            </div>

            <dl class="mt-6 grid gap-4 border-t border-[var(--border)] pt-5 sm:grid-cols-2">
                <div>
                    <dt class="text-xs font-semibold text-[var(--muted)]">No. HP</dt>
                    <dd class="mt-1 text-sm">{{ $penghuni->no_hp }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold text-[var(--muted)]">Tanggal Masuk</dt>
                    <dd class="mt-1 text-sm">{{ $penghuni->tanggal_masuk?->locale('id')->translatedFormat('d F Y') ?? '—' }}</dd>
                </div>
                <div class="sm:col-span-2">
                    <dt class="text-xs font-semibold text-[var(--muted)]">Alamat Asal</dt>
                    <dd class="mt-1 text-sm">{{ $penghuni->alamat_asal ?: '—' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold text-[var(--muted)]">Kamar</dt>
                    <dd class="mt-1 text-sm">
                        <a href="{{ route('kamar.show', $penghuni->kamar) }}" class="font-semibold text-[var(--primary)] hover:underline">
                            {{ $penghuni->kamar->no_kamar }}
                        </a>
                        <span class="text-[var(--muted)]">— {{ $penghuni->kamar->tipe }}</span>
                    </dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold text-[var(--muted)]">Harga per Bulan</dt>
                    <dd class="mt-1 text-sm">Rp{{ number_format((float) $penghuni->kamar->harga, 0, ',', '.') }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold text-[var(--muted)]">Status Kamar</dt>
                    <dd class="mt-1"><x-status-badge :status="$penghuni->kamar->status" /></dd>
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

        <section class="rounded-xl border border-[var(--border)] bg-[var(--surface)] shadow-[var(--shadow-soft)]">
            <div class="border-b border-[var(--border)] p-5">
                <h2 class="text-base font-bold">Riwayat Pembayaran</h2>
                <p class="mt-1 text-sm text-[var(--muted)]">Data pembayaran terbaru tampil paling atas.</p>
            </div>

            @if ($penghuni->pembayaran->isEmpty())
                <div class="p-5">
                    <x-empty-state
                        title="Belum ada pembayaran"
                        message="Penghuni ini belum memiliki riwayat pembayaran."
                    />
                </div>
            @else
                <div class="overflow-hidden rounded-b-xl">
                    <table class="tabel-responsif">
                        <thead>
                            <tr>
                                <th scope="col">Tanggal</th>
                                <th scope="col">Periode</th>
                                <th scope="col">Nominal</th>
                                <th scope="col">Status</th>
                                <th scope="col" class="text-right">Bukti</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($penghuni->pembayaran as $pembayaran)
                                <tr>
                                    <td data-label="Tanggal">{{ $pembayaran->created_at?->locale('id')->translatedFormat('d M Y') ?? '—' }}</td>
                                    <td data-label="Periode">{{ $pembayaran->periode ?: '—' }}</td>
                                    <td data-label="Nominal">
                                        @if ($pembayaran->nominal !== null)
                                            Rp{{ number_format((float) $pembayaran->nominal, 0, ',', '.') }}
                                        @else
                                            —
                                        @endif
                                    </td>
                                    <td data-label="Status">
                                        <x-status-badge :status="$pembayaran->status" />
                                    </td>
                                    <td data-label="Bukti">
                                        @if (Route::has('pembayaran.bukti'))
                                            <a href="{{ route('pembayaran.bukti', $pembayaran) }}" class="text-sm font-semibold text-[var(--primary)] hover:underline">Lihat Bukti</a>
                                        @else
                                            <span class="text-[var(--muted)]">Belum tersedia</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>
    </div>
@endsection
