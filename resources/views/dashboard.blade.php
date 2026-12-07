@extends('layouts.admin')

@section('title', 'Dashboard')
@section('header', 'Dashboard')

@section('content')
    <div class="space-y-6">
        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <x-stat-card
                title="Kamar Tersedia"
                :value="$kamarTersedia"
                variant="teal"
                caption="Siap ditempati"
                icon='<svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 4v16"/><path d="M2 8h18a2 2 0 0 1 2 2v10"/><path d="M2 17h20"/><path d="M6 8v9"/></svg>'
            />

            <a
                href="{{ route('kamar.index') }}"
                class="inline-flex min-h-14 items-center justify-center gap-2 rounded-[var(--radius-card)] bg-[var(--accent)] px-5 py-4 text-sm font-semibold text-[var(--text)] transition-colors hover:bg-[#F5BE2E] active:bg-[#E8B226]"
            >
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5v14"/><path d="M5 12h14"/></svg>
                Kelola Kamar
            </a>
        </div>

        <div class="panel-grid">
            <section class="flex flex-col rounded-[var(--radius-card)] border border-[var(--border)] bg-[var(--surface)] p-5 shadow-[var(--shadow-soft)]">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <h2 class="text-base font-bold">Kamar Tersedia</h2>
                        <p class="mt-1 text-xs text-[var(--muted)]">Kamar yang siap ditempati penghuni baru.</p>
                    </div>
                    <a href="{{ route('kamar.index', ['status' => 'tersedia']) }}" class="shrink-0 text-xs font-semibold text-[var(--primary)] hover:underline">Lihat semua</a>
                </div>

                <div class="mt-4 space-y-2.5">
                    @forelse ($daftarKamarTersedia as $kamar)
                        <x-list-row
                            :avatar="$kamar->no_kamar"
                            :title="$kamar->tipe"
                            :description="'Kamar ' . $kamar->no_kamar"
                        >
                            <x-slot:trailing>
                                <p class="text-sm font-semibold">Rp{{ number_format((float) $kamar->harga, 0, ',', '.') }}</p>
                            </x-slot:trailing>
                        </x-list-row>
                    @empty
                        <x-empty-state
                            title="Belum ada kamar tersedia"
                            message="Semua kamar sedang terisi atau belum ditambahkan."
                        >
                            <x-slot:action>
                                <a href="{{ route('kamar.create') }}" class="inline-flex h-11 items-center justify-center rounded-[var(--radius-control)] bg-[var(--accent)] px-4 text-sm font-semibold md:h-10">
                                    Tambah Kamar
                                </a>
                            </x-slot:action>
                        </x-empty-state>
                    @endforelse
                </div>
            </section>

            <section class="flex flex-col rounded-[var(--radius-card)] border border-dashed border-[var(--border)] bg-[var(--surface)] p-5">
                <h2 class="text-base font-bold">Modul rekan tim</h2>
                <p class="mt-1 text-xs text-[var(--muted)]">Kartu dan panel di bawah ini muncul setelah modulnya tersedia.</p>

                <ul class="mt-4 space-y-2 text-sm text-[var(--muted)]">
                    <li class="rounded-[var(--radius-control)] border border-[var(--border)] px-3 py-2">Validasi pembayaran: menunggu modul pembayaran.</li>
                    <li class="rounded-[var(--radius-control)] border border-[var(--border)] px-3 py-2">Total penghuni: menunggu modul penghuni.</li>
                    <li class="rounded-[var(--radius-control)] border border-[var(--border)] px-3 py-2">Daftar penghuni: menunggu modul penghuni.</li>
                </ul>
            </section>
        </div>
    </div>
@endsection
