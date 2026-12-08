@extends('layouts.admin')

@section('title', 'Pembayaran')
@section('header', 'Pembayaran')

@section('content')
    <div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-base font-bold">Daftar Pembayaran</h2>
            <p class="mt-1 text-sm text-[var(--muted)]">Periksa bukti bayar lalu tentukan statusnya.</p>
        </div>
        <div class="flex flex-col gap-2 sm:flex-row sm:items-center">
            <form method="GET" action="{{ route('pembayaran.index') }}" class="flex items-center gap-2">
                <input type="hidden" name="status" value="{{ $status }}">
                <label for="pembayaran-cari" class="sr-only">Cari pembayaran</label>
                <input
                    id="pembayaran-cari"
                    name="q"
                    type="search"
                    value="{{ $pencarian }}"
                    placeholder="Cari nama atau kamar"
                    class="h-11 w-full rounded-[var(--radius-control)] border border-[var(--border)] bg-[var(--surface)] px-3 text-sm focus:border-[var(--primary)] focus:outline-2 focus:outline-offset-2 focus:outline-[var(--primary)] sm:w-56 md:h-10"
                >
                <button type="submit" class="inline-flex h-11 shrink-0 items-center justify-center rounded-[var(--radius-control)] border border-[var(--border)] bg-[var(--surface)] px-4 text-sm font-semibold hover:bg-[var(--bg)] md:h-10">
                    Cari
                </button>
            </form>
            <a href="{{ route('pembayaran.create') }}" class="inline-flex h-11 items-center justify-center gap-2 rounded-[var(--radius-control)] bg-[var(--accent)] px-4 text-sm font-semibold text-[var(--text)] transition-colors hover:bg-[#F5BE2E] active:bg-[#E8B226] md:h-10">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5v14"/><path d="M5 12h14"/></svg>
                Tambah Pembayaran
            </a>
        </div>
    </div>

    <nav class="mb-4 flex flex-wrap gap-2" aria-label="Filter status pembayaran">
        <a
            href="{{ route('pembayaran.index', array_filter(['status' => 'semua', 'q' => $pencarian])) }}"
            class="inline-flex min-h-11 items-center gap-2 rounded-[var(--radius-control)] border px-4 text-sm font-semibold transition-colors md:min-h-10 {{ $status === 'semua' ? 'border-[var(--primary)] bg-[var(--primary)] text-white' : 'border-[var(--border)] bg-[var(--surface)] text-[var(--text)] hover:bg-[var(--bg)]' }}"
            @if ($status === 'semua') aria-current="page" @endif
        >
            Semua
            <span class="rounded-[var(--radius-label)] px-1.5 py-0.5 text-xs {{ $status === 'semua' ? 'bg-white/20 text-white' : 'bg-[var(--bg)] text-[var(--muted)]' }}">{{ $jumlah['semua'] }}</span>
        </a>

        @foreach (\App\Enums\StatusPembayaran::cases() as $case)
            <a
                href="{{ route('pembayaran.index', array_filter(['status' => $case->value, 'q' => $pencarian])) }}"
                class="inline-flex min-h-11 items-center gap-2 rounded-[var(--radius-control)] border px-4 text-sm font-semibold transition-colors md:min-h-10 {{ $status === $case->value ? 'border-[var(--primary)] bg-[var(--primary)] text-white' : 'border-[var(--border)] bg-[var(--surface)] text-[var(--text)] hover:bg-[var(--bg)]' }}"
                @if ($status === $case->value) aria-current="page" @endif
            >
                {{ $case->label() }}
                <span class="rounded-[var(--radius-label)] px-1.5 py-0.5 text-xs {{ $status === $case->value ? 'bg-white/20 text-white' : 'bg-[var(--bg)] text-[var(--muted)]' }}">{{ $jumlah[$case->value] }}</span>
            </a>
        @endforeach
    </nav>

    <div class="rounded-[var(--radius-card)] border border-[var(--border)] bg-[var(--surface)]">
        @if ($daftarPembayaran->isEmpty())
            <div class="p-5">
                <x-empty-state
                    title="Belum ada pembayaran"
                    message="Kiriman bukti dari form publik akan tampil di sini."
                >
                    <x-slot:action>
                        <a href="{{ route('pembayaran.create') }}" class="inline-flex h-11 items-center justify-center rounded-[var(--radius-control)] bg-[var(--accent)] px-4 text-sm font-semibold md:h-10">
                            Tambah Pembayaran
                        </a>
                    </x-slot:action>
                </x-empty-state>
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
                                    <a href="{{ route('pembayaran.show', $pembayaran) }}" class="font-semibold text-[var(--primary)] hover:underline">{{ $pembayaran->nama_pengirim }}</a>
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
                                        <a href="{{ route('pembayaran.show', $pembayaran) }}" class="text-sm font-semibold text-[var(--primary)] hover:underline">Detail</a>
                                        <a href="{{ route('pembayaran.edit', $pembayaran) }}" class="text-sm font-semibold text-[var(--primary)] hover:underline">Ubah</a>
                                        <form method="POST" action="{{ route('pembayaran.destroy', $pembayaran) }}" onsubmit="return confirm('Hapus pembayaran ini? Bukti bayar juga akan dihapus permanen.')">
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
