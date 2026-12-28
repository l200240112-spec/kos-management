@extends('layouts.admin')

@section('title', 'Kamar')
@section('header', 'Kamar')

@section('content')
    <div class="mb-5">
        <h2 class="text-base font-bold">Daftar Kamar</h2>
        <p class="mt-1 text-sm text-[var(--muted)]">Kelola tipe dan harga kamar.</p>
    </div>

    <nav class="mb-4 flex flex-wrap gap-2" aria-label="Filter status kamar">
        @foreach ([
            'semua' => 'Semua',
            'tersedia' => 'Tersedia',
            'terisi' => 'Terisi',
        ] as $nilai => $label)
            <a
                href="{{ route('kamar.index', ['status' => $nilai]) }}"
                class="inline-flex min-h-11 items-center gap-2 rounded-lg border px-4 text-sm font-semibold transition-colors md:min-h-10 {{ $status === $nilai ? 'border-[var(--primary)] bg-[var(--primary)] text-white' : 'border-[var(--border)] bg-[var(--surface)] text-[var(--text)] hover:bg-[var(--bg)]' }}"
                @if ($status === $nilai) aria-current="page" @endif
            >
                {{ $label }}
                <span class="rounded-[6px] px-1.5 py-0.5 text-xs {{ $status === $nilai ? 'bg-white/20 text-white' : 'bg-[var(--bg)] text-[var(--muted)]' }}">{{ $jumlah[$nilai] }}</span>
            </a>
        @endforeach
    </nav>

    <div class="rounded-xl border border-[var(--border)] bg-[var(--surface)]">
        @if ($daftarKamar->isEmpty())
            <div class="p-5">
                <x-empty-state
                    title="Belum ada kamar"
                    message="Data kamar belum tersedia."
                />
            </div>
        @else
            <div class="overflow-hidden rounded-xl">
                <table class="tabel-responsif">
                    <thead>
                        <tr>
                            <th scope="col">No. Kamar</th>
                            <th scope="col">Tipe</th>
                            <th scope="col">Harga</th>
                            <th scope="col">Status</th>
                            <th scope="col" class="text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($daftarKamar as $kamar)
                            <tr>
                                <td data-label="No. Kamar">
                                    <a href="{{ route('kamar.show', $kamar) }}" class="font-semibold text-[var(--primary)] hover:underline">{{ $kamar->no_kamar }}</a>
                                </td>
                                <td data-label="Tipe">{{ $kamar->tipe }}</td>
                                <td data-label="Harga">Rp{{ number_format((float) $kamar->harga, 0, ',', '.') }}</td>
                                <td data-label="Status">
                                    <x-status-badge :status="$kamar->status" />
                                </td>
                                <td data-label="Aksi">
                                    <div class="flex items-center justify-end gap-3">
                                        <a href="{{ route('kamar.edit', ['kamar' => $kamar, 'status' => $status]) }}" class="text-sm font-semibold text-[var(--primary)] hover:underline">Ubah</a>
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
