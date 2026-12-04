@extends('layouts.admin')

@section('title', 'Dashboard')
@section('header', 'Dashboard')

@section('content')
    <div class="space-y-6">
        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <x-stat-card
                title="Menunggu Validasi"
                :value="$menungguValidasi"
                variant="teal"
                caption="Bukti bayar perlu dicek"
                icon='<svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>'
            />

            <x-stat-card
                title="Total Penghuni"
                :value="$totalPenghuni"
                caption="Penghuni aktif saat ini"
                icon='<svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>'
            />

            <x-stat-card
                title="Kamar Tersedia"
                :value="$kamarTersedia"
                caption="Siap ditempati"
                icon='<svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 4v16"/><path d="M2 8h18a2 2 0 0 1 2 2v10"/><path d="M2 17h20"/><path d="M6 8v9"/></svg>'
            />

            <a
                href="{{ route('penghuni.create') }}"
                class="inline-flex min-h-14 items-center justify-center gap-2 rounded-xl bg-[var(--accent)] px-5 py-4 text-sm font-semibold text-[var(--text)] transition-colors hover:bg-[#F5BE2E] active:bg-[#E8B226]"
            >
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5v14"/><path d="M5 12h14"/></svg>
                Tambah Penghuni
            </a>
        </div>

        <div class="panel-grid">
            <section class="flex flex-col rounded-xl border border-[var(--border)] bg-[var(--surface)] p-5">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <h2 class="text-base font-bold">Daftar Penghuni</h2>
                        <p class="mt-1 text-xs text-[var(--muted)]">Lima penghuni terbaru beserta status pembayaran.</p>
                    </div>
                    <a href="{{ route('penghuni.index') }}" class="shrink-0 text-xs font-semibold text-[var(--primary)] hover:underline">Lihat semua</a>
                </div>

                <div class="mt-4 space-y-2.5">
                    @forelse ($daftarPenghuni as $penghuni)
                        <div class="flex items-center justify-between gap-3 rounded-lg border border-[var(--border)] p-3">
                            <div class="flex min-w-0 items-center gap-3">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-[10px] bg-[var(--primary)] text-sm font-bold text-white">
                                    {{ $penghuni->kamar?->no_kamar ?? '-' }}
                                </span>
                                <div class="min-w-0">
                                    <a href="{{ route('penghuni.show', $penghuni) }}" class="block truncate text-sm font-semibold text-[var(--text)] hover:text-[var(--primary)] hover:underline">{{ $penghuni->nama }}</a>
                                    <p class="truncate text-xs text-[var(--muted)]">{{ $penghuni->no_hp }}</p>
                                </div>
                            </div>
                            @if ($penghuni->pembayaranTerbaru)
                                <x-status-badge :status="$penghuni->pembayaranTerbaru->status" />
                            @else
                                <span class="shrink-0 text-xs font-medium text-[var(--muted)]">Belum ada</span>
                            @endif
                        </div>
                    @empty
                        <x-empty-state
                            title="Belum ada penghuni"
                            message="Penghuni yang terdaftar akan tampil di sini."
                        >
                            <x-slot:action>
                                <a href="{{ route('penghuni.create') }}" class="inline-flex h-11 items-center justify-center rounded-lg bg-[var(--accent)] px-4 text-sm font-semibold md:h-10">
                                    Tambah Penghuni
                                </a>
                            </x-slot:action>
                        </x-empty-state>
                    @endforelse
                </div>
            </section>

            <section class="flex flex-col rounded-xl border border-[var(--border)] bg-[var(--surface)] p-5">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <h2 class="text-base font-bold">Validasi Pembayaran</h2>
                        <p class="mt-1 text-xs text-[var(--muted)]">Bukti terbaru yang menunggu pengecekan.</p>
                    </div>
                    <a href="{{ route('pembayaran.index') }}" class="shrink-0 text-xs font-semibold text-[var(--primary)] hover:underline">Lihat semua</a>
                </div>

                <div class="mt-4 space-y-2.5">
                    @forelse ($validasiPembayaran as $pembayaran)
                        <div class="flex items-center justify-between gap-3 rounded-lg border border-[var(--border)] p-3">
                            <div class="flex min-w-0 items-center gap-3">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-[10px] bg-[var(--primary)] text-sm font-bold text-white">
                                    {{ $pembayaran->kamar?->no_kamar ?? '-' }}
                                </span>
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-semibold text-[var(--text)]">{{ $pembayaran->nama_pengirim }}</p>
                                    <p class="truncate text-xs text-[var(--muted)]">
                                        {{ $pembayaran->created_at->translatedFormat('d M Y') }}
                                        @if ($pembayaran->nominal !== null)
                                            &middot; Rp{{ number_format((float) $pembayaran->nominal, 0, ',', '.') }}
                                        @endif
                                    </p>
                                </div>
                            </div>
                            <button
                                type="button"
                                class="inline-flex min-h-11 shrink-0 items-center gap-1.5 rounded-lg border border-[var(--border)] px-3 text-sm font-semibold text-[var(--primary)] hover:bg-[var(--bg)] md:min-h-10"
                                data-modal-target="modal-bukti-{{ $pembayaran->id }}"
                            >
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                                Cek Bukti
                            </button>
                        </div>
                    @empty
                        <x-empty-state
                            title="Belum ada pembayaran"
                            message="Bukti pembayaran yang masuk akan muncul di sini."
                        />
                    @endforelse
                </div>
            </section>

            <section class="flex flex-col rounded-xl border border-[var(--border)] bg-[var(--surface)] p-5">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <h2 class="text-base font-bold">Kamar Tersedia</h2>
                        <p class="mt-1 text-xs text-[var(--muted)]">Kamar yang siap ditempati penghuni baru.</p>
                    </div>
                    <a href="{{ route('kamar.index', ['status' => 'tersedia']) }}" class="shrink-0 text-xs font-semibold text-[var(--primary)] hover:underline">Lihat semua</a>
                </div>

                <div class="mt-4 space-y-2.5">
                    @forelse ($daftarKamarTersedia as $kamar)
                        <div class="flex items-center justify-between gap-3 rounded-lg border border-[var(--border)] p-3">
                            <div class="flex min-w-0 items-center gap-3">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-[10px] bg-[var(--primary)] text-sm font-bold text-white">
                                    {{ $kamar->no_kamar }}
                                </span>
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-semibold text-[var(--text)]">{{ $kamar->tipe }}</p>
                                    <p class="truncate text-xs text-[var(--muted)]">Kamar {{ $kamar->no_kamar }}</p>
                                </div>
                            </div>
                            <p class="shrink-0 text-sm font-semibold">Rp{{ number_format((float) $kamar->harga, 0, ',', '.') }}</p>
                        </div>
                    @empty
                        <x-empty-state
                            title="Belum ada kamar tersedia"
                            message="Semua kamar sedang terisi atau belum ditambahkan."
                        />
                    @endforelse
                </div>
            </section>
        </div>

        @foreach ($validasiPembayaran as $pembayaran)
            <x-modal-bukti :pembayaran="$pembayaran" />
        @endforeach
    </div>
@endsection
