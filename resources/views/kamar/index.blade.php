@extends('layouts.admin')

@section('title', 'Kamar')
@section('header', 'Kamar')

@section('content')
    <div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-base font-bold">Daftar Kamar</h2>
            <p class="mt-1 text-sm text-[var(--muted)]">Kelola nomor, tipe, harga, dan status kamar.</p>
        </div>
        <a href="{{ route('kamar.create') }}" class="inline-flex h-11 items-center justify-center gap-2 rounded-lg bg-[var(--accent)] px-4 text-sm font-semibold text-[var(--text)] transition-colors hover:bg-[#F5BE2E] active:bg-[#E8B226] md:h-10">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5v14"/><path d="M5 12h14"/></svg>
            Tambah Kamar
        </a>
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
                    message="Tambahkan kamar pertama supaya bisa ditempati penghuni."
                >
                    <x-slot:action>
                        <a href="{{ route('kamar.create') }}" class="inline-flex h-11 items-center justify-center rounded-lg bg-[var(--accent)] px-4 text-sm font-semibold md:h-10">
                            Tambah Kamar
                        </a>
                    </x-slot:action>
                </x-empty-state>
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
                                        <a href="{{ route('kamar.edit', $kamar) }}" class="text-sm font-semibold text-[var(--primary)] hover:underline">Ubah</a>
                                        <form method="POST" action="{{ route('kamar.destroy', $kamar) }}" onsubmit="return confirm('Hapus kamar ini?')">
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
