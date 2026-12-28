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
                caption="Bukti bayar perlu diperiksa"
                icon='<svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>'
            />

            <x-stat-card
                title="Total Penghuni"
                :value="$totalPenghuni"
                caption="Penghuni aktif saat ini"
                icon='<svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>'
            />

            <x-stat-card
                title="Kamar Tersedia"
                :value="$kamarTersedia"
                caption="Siap ditempati"
                icon='<svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 4v16"/><path d="M2 8h18a2 2 0 0 1 2 2v10"/><path d="M2 17h20"/><path d="M6 8v9"/></svg>'
            />

            @if (Route::has('penghuni.create'))
                <a
                    href="{{ route('penghuni.create', ['from' => 'dashboard']) }}"
                    class="inline-flex min-h-14 items-center justify-center gap-2 rounded-[var(--radius-card)] bg-[var(--accent)] px-5 py-4 text-sm font-semibold text-[var(--text)] transition-colors hover:bg-[#F5BE2E] active:bg-[#E8B226]"
                >
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5v14"/><path d="M5 12h14"/></svg>
                    Tambah Penghuni
                </a>
            @else
                <button
                    type="button"
                    disabled
                    title="Modul penghuni belum tersedia"
                    class="inline-flex min-h-14 items-center justify-center gap-2 rounded-[var(--radius-card)] bg-[var(--accent)] px-5 py-4 text-sm font-semibold text-[var(--text)] opacity-60"
                >
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5v14"/><path d="M5 12h14"/></svg>
                    Tambah Penghuni
                </button>
            @endif
        </div>

        <div class="panel-grid">
            <section class="flex flex-col rounded-[var(--radius-card)] border border-[var(--border)] bg-[var(--surface)] p-5 shadow-[var(--shadow-soft)]">
                <div>
                    <h2 class="text-base font-bold">Daftar Penghuni</h2>
                    <p class="mt-1 text-xs text-[var(--muted)]">Pantau penghuni dan status pembayarannya.</p>
                </div>

                <form method="GET" action="{{ route('dashboard') }}" class="mt-3 flex items-center gap-2">
                    <label for="dashboard-kamar" class="sr-only">Filter nomor kamar</label>
                    <select
                        id="dashboard-kamar"
                        name="kamar_id"
                        onchange="this.form.submit()"
                        class="h-11 w-full rounded-[var(--radius-control)] border border-[var(--border)] bg-[var(--surface)] px-3 text-sm focus:border-[var(--primary)] focus:outline-2 focus:outline-offset-2 focus:outline-[var(--primary)] md:h-10"
                    >
                        <option value="">Semua Kamar</option>
                        @foreach ($kamarTerisi as $kamar)
                            <option value="{{ $kamar->id }}" @selected($kamarDipilih?->id === $kamar->id)>{{ $kamar->no_kamar }}</option>
                        @endforeach
                    </select>
                </form>

                <div class="mt-4 space-y-2.5">
                    @forelse ($daftarPenghuni as $penghuni)
                        <x-list-row
                            :avatar="$penghuni->kamar?->no_kamar ?? '-'"
                            :title="$penghuni->nama"
                            :description="$penghuni->no_hp"
                        >
                            <x-slot:trailing>
                                <x-status-badge :status="$penghuni->statusPembayaran" />
                            </x-slot:trailing>
                        </x-list-row>
                    @empty
                        <x-empty-state
                            :title="$kamarDipilih !== null ? 'Penghuni tidak ditemukan' : 'Belum ada penghuni'"
                            :message="$kamarDipilih !== null ? 'Tidak ada penghuni yang cocok dengan nomor kamar yang dipilih.' : 'Penghuni yang ditambahkan akan muncul di sini.'"
                        >
                            @if ($kamarDipilih !== null)
                                <x-slot:action>
                                    <a href="{{ route('dashboard') }}" class="inline-flex h-11 items-center justify-center rounded-[var(--radius-control)] border border-[var(--border)] bg-[var(--surface)] px-4 text-sm font-semibold hover:bg-[var(--bg)] md:h-10">
                                        Reset Filter
                                    </a>
                                </x-slot:action>
                            @endif
                        </x-empty-state>
                    @endforelse
                </div>
            </section>

            <section class="flex flex-col rounded-[var(--radius-card)] border border-[var(--border)] bg-[var(--surface)] p-5 shadow-[var(--shadow-soft)]">
                <div>
                    <h2 class="text-base font-bold">Validasi Pembayaran</h2>
                    <p class="mt-1 text-xs text-[var(--muted)]">Lima kiriman terbaru yang menunggu validasi.</p>
                </div>

                <div class="mt-4 space-y-2.5">
                    @forelse ($validasiPembayaran as $pembayaran)
                        <x-list-row
                            :avatar="$pembayaran->kamar?->no_kamar ?? '-'"
                            :title="$pembayaran->nama_pengirim"
                            :description="($pembayaran->periode ?: '-') . ' · Rp' . number_format((float) $pembayaran->nominal, 0, ',', '.')"
                        >
                            <x-slot:trailing>
                                <button
                                    type="button"
                                    data-modal-open="modal-bukti"
                                    data-bukti="{{ route('pembayaran.bukti', $pembayaran) }}"
                                    data-nama="{{ $pembayaran->nama_pengirim }}"
                                    data-kamar="{{ $pembayaran->kamar?->no_kamar }}"
                                    data-periode="{{ $pembayaran->periode ?: '-' }}"
                                    data-nominal="Rp{{ number_format((float) $pembayaran->nominal, 0, ',', '.') }}"
                                    data-action="{{ route('pembayaran.status', $pembayaran) }}"
                                    class="inline-flex min-h-11 items-center justify-center rounded-[var(--radius-control)] bg-[var(--accent)] px-3 text-sm font-semibold text-[var(--text)] transition-colors hover:bg-[#F5BE2E] active:bg-[#E8B226] md:min-h-10"
                                >
                                    Cek Bukti
                                </button>
                            </x-slot:trailing>
                        </x-list-row>
                    @empty
                        <x-empty-state
                            title="Tidak ada yang menunggu"
                            message="Semua bukti bayar sudah divalidasi."
                        />
                    @endforelse
                </div>
            </section>

            <section class="flex flex-col gap-6 rounded-[var(--radius-card)] border border-[var(--border)] bg-[var(--surface)] p-5 shadow-[var(--shadow-soft)]">
                <div>
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <h2 class="text-base font-bold">Kamar Tersedia</h2>
                            <p class="mt-1 text-xs text-[var(--muted)]">Siap ditempati penghuni baru.</p>
                        </div>
                        <a href="{{ route('kamar.index', ['status' => 'tersedia']) }}" class="shrink-0 text-xs font-semibold text-[var(--primary)] hover:underline">Lihat semua</a>
                    </div>

                    <div class="mt-3 space-y-2.5">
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
                            />
                        @endforelse
                    </div>
                </div>

                <div class="border-t border-[var(--border)] pt-4">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <h2 class="text-base font-bold">Penghuni Belum Lunas</h2>
                            <p class="mt-1 text-xs text-[var(--muted)]">Belum punya pembayaran lunas.</p>
                        </div>
                    </div>

                    <div class="mt-3 space-y-2.5">
                        @forelse ($penghuniBelumLunas as $penghuni)
                            <x-list-row
                                :avatar="$penghuni->kamar?->no_kamar ?? '-'"
                                :title="$penghuni->nama"
                                :description="'Kamar ' . ($penghuni->kamar?->no_kamar ?? '-')"
                            >
                                <x-slot:trailing>
                                    <x-status-badge :status="$penghuni->statusPembayaran" />
                                </x-slot:trailing>
                            </x-list-row>
                        @empty
                            <x-empty-state
                                title="Semua sudah lunas"
                                message="Tidak ada penghuni dengan status belum lunas."
                            />
                        @endforelse
                    </div>
                </div>
            </section>
        </div>
    </div>

    <div id="modal-bukti" class="fixed inset-0 z-50 hidden" role="dialog" aria-modal="true" aria-labelledby="modal-bukti-title" data-modal>
        <div class="fixed inset-0 bg-black/50" data-modal-close aria-hidden="true"></div>

        <div class="relative flex min-h-screen items-center justify-center p-4">
            <div class="w-full max-w-lg rounded-[var(--radius-card)] border border-[var(--border)] bg-[var(--surface)] p-5 shadow-[0_12px_32px_rgba(0,0,0,.18)]">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <h2 id="modal-bukti-title" class="text-base font-bold">Cek Bukti Pembayaran</h2>
                        <p class="mt-1 text-xs text-[var(--muted)]">Periksa bukti lalu pilih status.</p>
                    </div>
                    <button type="button" data-modal-close aria-label="Tutup modal" class="flex h-11 w-11 shrink-0 items-center justify-center rounded-[var(--radius-control)] text-[var(--muted)] hover:bg-[var(--bg)]">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="18" x2="6" y1="6" y2="18"/><line x1="6" x2="18" y1="6" y2="18"/></svg>
                    </button>
                </div>

                <img data-modal-image src="" alt="Bukti pembayaran" class="mt-4 max-h-72 w-full rounded-[var(--radius-control)] border border-[var(--border)] bg-[var(--bg)] object-contain">

                <dl class="mt-4 divide-y divide-[var(--border)] text-sm">
                    <div class="flex items-start justify-between gap-4 py-2.5">
                        <dt class="text-[var(--muted)]">Nama</dt>
                        <dd class="text-right font-semibold" data-modal-nama></dd>
                    </div>
                    <div class="flex items-start justify-between gap-4 py-2.5">
                        <dt class="text-[var(--muted)]">Kamar</dt>
                        <dd class="text-right font-semibold" data-modal-kamar></dd>
                    </div>
                    <div class="flex items-start justify-between gap-4 py-2.5">
                        <dt class="text-[var(--muted)]">Periode</dt>
                        <dd class="text-right font-semibold" data-modal-periode></dd>
                    </div>
                    <div class="flex items-start justify-between gap-4 py-2.5">
                        <dt class="text-[var(--muted)]">Nominal</dt>
                        <dd class="text-right font-semibold" data-modal-nominal></dd>
                    </div>
                </dl>

                <div class="mt-5 grid gap-2 sm:grid-cols-2">
                    <form method="POST" action="" data-modal-form>
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="lunas">
                        <input type="hidden" name="from" value="dashboard">
                        @if ($kamarDipilih)
                            <input type="hidden" name="dashboard_kamar_id" value="{{ $kamarDipilih->id }}">
                        @endif
                        <button type="submit" class="inline-flex h-11 w-full items-center justify-center rounded-[var(--radius-control)] bg-[#D5F5E3] px-4 text-sm font-semibold text-[#0A6B3D] transition-colors hover:bg-[#C3EBD5]">
                            Lunas
                        </button>
                    </form>
                    <form method="POST" action="" data-modal-form>
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="belum_lunas">
                        <input type="hidden" name="from" value="dashboard">
                        @if ($kamarDipilih)
                            <input type="hidden" name="dashboard_kamar_id" value="{{ $kamarDipilih->id }}">
                        @endif
                        <button type="submit" class="inline-flex h-11 w-full items-center justify-center rounded-[var(--radius-control)] bg-[#FDE2E1] px-4 text-sm font-semibold text-[#B42318] transition-colors hover:bg-[#FBD3D1]">
                            Belum Lunas
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
