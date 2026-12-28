@extends('layouts.admin')

@section('title', 'Detail Penghuni')
@section('header', 'Detail Penghuni')

@section('back')
    @php
        $pilihanStatus = ['semua', ...array_map(fn ($case) => $case->value, \App\Enums\StatusPembayaran::cases())];
        $fromStatus = (string) request()->query('from_status', 'semua');
        $fromStatus = in_array($fromStatus, $pilihanStatus, true) ? $fromStatus : 'semua';
    @endphp
    @if (request()->query('from') === 'pembayaran')
        <a href="{{ $fromStatus === 'semua' ? route('pembayaran.index') : route('pembayaran.index', ['status' => $fromStatus]) }}" aria-label="Kembali ke daftar pembayaran" title="Kembali" class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-[var(--radius-control)] text-[var(--muted)] transition-colors hover:bg-[var(--bg)]">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m12 19-7-7 7-7"/><path d="M19 12H5"/></svg>
        </a>
    @else
        <a href="{{ route('penghuni.index') }}" aria-label="Kembali ke daftar penghuni" title="Kembali" class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-[var(--radius-control)] text-[var(--muted)] transition-colors hover:bg-[var(--bg)]">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m12 19-7-7 7-7"/><path d="M19 12H5"/></svg>
        </a>
    @endif
@endsection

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
