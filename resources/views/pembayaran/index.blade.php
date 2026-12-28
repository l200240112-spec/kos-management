@extends('layouts.admin')

@section('title', 'Pembayaran')
@section('header', 'Pembayaran')

@section('content')
    @php
        $filterQuery = $status === 'semua' ? [] : ['from_status' => $status];
    @endphp

    <div class="mb-5">
        <h2 class="text-base font-bold">Daftar Pembayaran</h2>
        <p class="mt-1 text-sm text-[var(--muted)]">Periksa bukti bayar lalu tentukan statusnya.</p>
    </div>

    <nav class="mb-4 flex flex-wrap gap-2" aria-label="Filter status pembayaran">
        <a
            href="{{ route('pembayaran.index', ['status' => 'semua']) }}"
            class="inline-flex min-h-11 items-center gap-2 rounded-[var(--radius-control)] border px-4 text-sm font-semibold transition-colors md:min-h-10 {{ $status === 'semua' ? 'border-[var(--primary)] bg-[var(--primary)] text-white' : 'border-[var(--border)] bg-[var(--surface)] text-[var(--text)] hover:bg-[var(--bg)]' }}"
            @if ($status === 'semua') aria-current="page" @endif
        >
            Semua
            <span class="rounded-[var(--radius-label)] px-1.5 py-0.5 text-xs {{ $status === 'semua' ? 'bg-white/20 text-white' : 'bg-[var(--bg)] text-[var(--muted)]' }}">{{ $jumlah['semua'] }}</span>
        </a>

        @foreach (\App\Enums\StatusPembayaran::cases() as $case)
            <a
                href="{{ route('pembayaran.index', ['status' => $case->value]) }}"
                class="inline-flex min-h-11 items-center gap-2 rounded-[var(--radius-control)] border px-4 text-sm font-semibold transition-colors md:min-h-10 {{ $status === $case->value ? 'border-[var(--primary)] bg-[var(--primary)] text-white' : 'border-[var(--border)] bg-[var(--surface)] text-[var(--text)] hover:bg-[var(--bg)]' }}"
                @if ($status === $case->value) aria-current="page" @endif
            >
                {{ $case->label() }}
                <span class="rounded-[var(--radius-label)] px-1.5 py-0.5 text-xs {{ $status === $case->value ? 'bg-white/20 text-white' : 'bg-[var(--bg)] text-[var(--muted)]' }}">{{ $jumlah[$case->value] }}</span>
            </a>
        @endforeach
    </nav>

    <div class="rounded-[var(--radius-card)] border border-[var(--border)] bg-[var(--surface)]">
        @if ($daftarPembayaran->isEmpty() && $daftarPenghuniBelumLunas->isEmpty())
            <div class="p-5">
                <x-empty-state
                    title="Belum ada pembayaran"
                    message="Kiriman bukti dari form publik akan tampil di sini."
                />
            </div>
        @else
            <div class="overflow-hidden rounded-[var(--radius-card)]">
                <table class="tabel-responsif">
                    <thead>
                        <tr>
                            <th scope="col">Tanggal Kirim</th>
                            <th scope="col">Nama</th>
                            <th scope="col">Kamar</th>
                            <th scope="col">Bukti</th>
                            <th scope="col">Status</th>
                            <th scope="col">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($daftarPembayaran as $pembayaran)
                            <tr>
                                <td data-label="Tanggal Kirim">{{ $pembayaran->created_at?->locale('id')->translatedFormat('d M Y H:i') }}</td>
                                <td data-label="Nama">
                                    <a href="{{ route('pembayaran.show', array_merge(['pembayaran' => $pembayaran], $filterQuery)) }}" class="font-semibold text-[var(--primary)] hover:underline">{{ $pembayaran->nama_pengirim }}</a>
                                </td>
                                <td data-label="Kamar">{{ $pembayaran->kamar?->no_kamar }}</td>
                                <td data-label="Bukti">
                                    <a href="{{ route('pembayaran.bukti', $pembayaran) }}" target="_blank" rel="noopener" class="text-sm font-semibold text-[var(--primary)] hover:underline">Lihat</a>
                                </td>
                                <td data-label="Status">
                                    <x-status-badge :status="$pembayaran->status" />
                                </td>
                                <td data-label="Aksi">
                                    <div class="flex items-center justify-end gap-3">
                                        <a href="{{ route('pembayaran.show', array_merge(['pembayaran' => $pembayaran], $filterQuery)) }}" class="text-sm font-semibold text-[var(--primary)] hover:underline">Detail</a>
                                        <form method="POST" action="{{ route('pembayaran.destroy', $pembayaran) }}" onsubmit="return confirm('Hapus pembayaran ini? Bukti bayar juga akan dihapus permanen.')">
                                            @csrf
                                            @method('DELETE')
                                            <input type="hidden" name="from_status" value="{{ $status }}">
                                            <button type="submit" class="text-sm font-semibold text-[var(--danger)] hover:underline">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                        @foreach ($daftarPenghuniBelumLunas as $penghuni)
                            <tr>
                                <td data-label="Tanggal Kirim">-</td>
                                <td data-label="Nama">
                                    <a href="{{ route('penghuni.show', array_merge(['penghuni' => $penghuni, 'from' => 'pembayaran'], $filterQuery)) }}" class="font-semibold text-[var(--primary)] hover:underline">{{ $penghuni->nama }}</a>
                                </td>
                                <td data-label="Kamar">{{ $penghuni->kamar?->no_kamar ?? '-' }}</td>
                                <td data-label="Bukti">-</td>
                                <td data-label="Status">
                                    <x-status-badge :status="\App\Enums\StatusPembayaran::BelumLunas" />
                                </td>
                                <td data-label="Aksi">
                                    <div class="flex items-center justify-end gap-3">
                                        <a href="{{ route('penghuni.show', array_merge(['penghuni' => $penghuni, 'from' => 'pembayaran'], $filterQuery)) }}" class="text-sm font-semibold text-[var(--primary)] hover:underline">Detail</a>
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
