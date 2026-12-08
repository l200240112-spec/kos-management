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
                icon='<svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>'
            />

            <x-stat-card
                title="Total Penghuni"
                :value="$totalPenghuni"
                caption="Penghuni aktif"
                icon='<svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>'
            />

            <x-stat-card
                title="Kamar Tersedia"
                :value="$kamarTersedia"
                caption="Siap ditempati"
                icon='<svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 4v16"/><path d="M2 8h18a2 2 0 0 1 2 2v10"/><path d="M2 17h20"/><path d="M6 8v9"/></svg>'
            />

            <a
                href="{{ route('penghuni.create') }}"
                class="inline-flex min-h-14 items-center justify-center gap-2 rounded-[var(--radius-card)] bg-[var(--accent)] px-5 py-4 text-sm font-semibold text-[var(--text)] transition-colors hover:bg-[#F5BE2E] active:bg-[#E8B226]"
            >
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5v14"/><path d="M5 12h14"/></svg>
                Tambah Penghuni
            </a>
        </div>

        <div class="panel-grid">
            <section class="flex flex-col rounded-[var(--radius-card)] border border-[var(--border)] bg-[var(--surface)] p-5 shadow-[var(--shadow-soft)]">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <h2 class="text-base font-bold">Daftar Penghuni</h2>
                        <p class="mt-1 text-xs text-[var(--muted)]">Cari berdasarkan nama atau nomor kamar.</p>
                    </div>
                    <a href="{{ route('penghuni.index') }}" class="shrink-0 text-xs font-semibold text-[var(--primary)] hover:underline">Lihat semua</a>
                </div>

                <form method="GET" action="{{ route('dashboard') }}" class="relative mt-4 w-full" role="search">
                    <label for="cari" class="sr-only">Cari penghuni</label>
                    <input
                        id="cari"
                        name="cari"
                        type="search"
                        value="{{ $cari }}"
                        placeholder="Cari nama atau kamar"
                        class="h-10 w-full rounded-[var(--radius-control)] border border-[var(--border)] bg-[var(--bg)] py-2 pl-3 pr-10 text-sm focus:border-[var(--primary)] focus:outline-2 focus:outline-offset-2 focus:outline-[var(--primary)]"
                    >
                    <button type="submit" class="absolute right-0 top-0 flex h-10 w-10 items-center justify-center rounded-r-[var(--radius-control)] text-[var(--muted)] hover:text-[var(--text)]" aria-label="Cari">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                    </button>
                </form>

                <div class="mt-3 space-y-2.5">
                    @forelse ($daftarPenghuni as $penghuni)
                        <x-list-row
                            :avatar="$penghuni->kamar->no_kamar"
                            :title="$penghuni->nama"
                            :description="$penghuni->no_hp . ' · Kamar ' . $penghuni->kamar->no_kamar"
                        >
                            <x-slot:trailing>
                                <x-status-badge :status="$penghuni->statusPembayaran" />
                            </x-slot:trailing>
                        </x-list-row>
                    @empty
                        @if ($cari !== '')
                            <x-empty-state
                                title="Penghuni tidak ditemukan"
                                message="Tidak ada penghuni yang cocok dengan pencarian."
                            />
                        @else
                            <x-empty-state
                                title="Belum ada penghuni"
                                message="Tambahkan penghuni pertama dan tempatkan di kamar yang tersedia."
                            >
                                <x-slot:action>
                                    <a href="{{ route('penghuni.create') }}" class="inline-flex h-11 items-center justify-center rounded-[var(--radius-control)] bg-[var(--accent)] px-4 text-sm font-semibold md:h-10">
                                        Tambah Penghuni
                                    </a>
                                </x-slot:action>
                            </x-empty-state>
                        @endif
                    @endforelse
                </div>
            </section>

            <section class="flex flex-col rounded-[var(--radius-card)] border border-[var(--border)] bg-[var(--surface)] p-5 shadow-[var(--shadow-soft)]">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <h2 class="text-base font-bold">Validasi Pembayaran</h2>
                        <p class="mt-1 text-xs text-[var(--muted)]">Lima bukti terbaru yang menunggu dicek.</p>
                    </div>
                    @if (Route::has('pembayaran.index'))
                        <a href="{{ route('pembayaran.index') }}" class="shrink-0 text-xs font-semibold text-[var(--primary)] hover:underline">Lihat semua</a>
                    @endif
                </div>

                <div class="mt-4 space-y-2.5">
                    @forelse ($validasiPembayaran as $pembayaran)
                        <x-list-row
                            :avatar="$pembayaran->kamar->no_kamar"
                            :title="$pembayaran->nama_pengirim"
                            :description="'Kamar ' . $pembayaran->kamar->no_kamar . ' · ' . ($pembayaran->periode ?: 'Periode belum diisi')"
                        >
                            <x-slot:trailing>
                                @if (Route::has('pembayaran.bukti') && Route::has('pembayaran.status'))
                                    <button
                                        type="button"
                                        data-bukti-buka
                                        data-nama="{{ $pembayaran->nama_pengirim }}"
                                        data-kamar="Kamar {{ $pembayaran->kamar->no_kamar }} ({{ $pembayaran->kamar->tipe }})"
                                        data-periode="{{ $pembayaran->periode ?: 'Periode belum diisi' }}"
                                        data-nominal="{{ $pembayaran->nominal !== null ? 'Rp' . number_format((float) $pembayaran->nominal, 0, ',', '.') : '—' }}"
                                        data-bukti="{{ route('pembayaran.bukti', $pembayaran) }}"
                                        data-status="{{ route('pembayaran.status', $pembayaran) }}"
                                        data-detail="{{ route('pembayaran.show', $pembayaran) }}"
                                        aria-haspopup="dialog"
                                        aria-controls="modal-bukti"
                                        class="inline-flex h-9 items-center justify-center rounded-[var(--radius-control)] border border-[var(--border)] bg-[var(--surface)] px-3 text-xs font-semibold text-[var(--text)] hover:bg-[var(--bg)] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[var(--primary)]"
                                    >
                                        Cek Bukti
                                    </button>
                                @else
                                    <span class="inline-flex h-9 items-center justify-center rounded-[var(--radius-control)] border border-[var(--border)] bg-[var(--surface)] px-3 text-xs font-semibold text-[var(--muted)]" aria-disabled="true" title="Tersedia setelah modul pembayaran selesai">
                                        Cek Bukti
                                    </span>
                                @endif
                            </x-slot:trailing>
                        </x-list-row>
                    @empty
                        <x-empty-state
                            title="Tidak ada pembayaran menunggu"
                            message="Semua pembayaran sudah divalidasi."
                        />
                    @endforelse
                </div>
            </section>

            <div class="flex flex-col gap-4">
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

                <section class="flex flex-col rounded-[var(--radius-card)] border border-[var(--border)] bg-[var(--surface)] p-5 shadow-[var(--shadow-soft)]">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <h2 class="text-base font-bold">Penghuni Belum Lunas</h2>
                            <p class="mt-1 text-xs text-[var(--muted)]">Penghuni yang pembayarannya belum lunas.</p>
                        </div>
                        <a href="{{ route('penghuni.index') }}" class="shrink-0 text-xs font-semibold text-[var(--primary)] hover:underline">Lihat semua</a>
                    </div>

                    <div class="mt-4 space-y-2.5">
                        @forelse ($penghuniBelumLunas as $penghuni)
                            <x-list-row
                                :avatar="$penghuni->kamar->no_kamar"
                                :title="$penghuni->nama"
                                :description="'Kamar ' . $penghuni->kamar->no_kamar"
                                stacked-trailing
                            >
                                <x-slot:trailing>
                                    <x-status-badge :status="$penghuni->statusPembayaran" />
                                </x-slot:trailing>
                            </x-list-row>
                        @empty
                            <x-empty-state
                                title="Tidak ada tunggakan"
                                message="Semua penghuni sudah lunas atau belum ada penghuni."
                            />
                        @endforelse
                    </div>
                </section>
            </div>
        </div>
    </div>

    <dialog
        id="modal-bukti"
        aria-labelledby="modal-bukti-title"
        class="m-auto w-[calc(100%-2rem)] max-w-lg rounded-[var(--radius-card)] border border-[var(--border)] bg-[var(--surface)] p-0 text-[var(--text)] shadow-[var(--shadow-soft)] backdrop:bg-black/50"
    >
        <div class="flex items-start justify-between gap-4 border-b border-[var(--border)] p-5">
            <div>
                <h2 id="modal-bukti-title" class="text-base font-bold">Cek Bukti Pembayaran</h2>
                <p data-bukti-nama class="mt-1 text-sm text-[var(--muted)]"></p>
            </div>
            <button
                type="button"
                data-bukti-tutup
                aria-label="Tutup modal"
                class="flex h-9 w-9 shrink-0 items-center justify-center rounded-[var(--radius-control)] border border-[var(--border)] text-[var(--muted)] hover:bg-[var(--bg)] hover:text-[var(--text)] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[var(--primary)]"
            >
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
            </button>
        </div>

        <div class="max-h-[75vh] overflow-y-auto p-5">
            <div class="overflow-hidden rounded-[var(--radius-control)] border border-[var(--border)] bg-[var(--bg)]">
                <img data-bukti-gambar src="" alt="" class="max-h-[360px] w-full object-contain">
            </div>

            <dl class="mt-4 grid gap-3 text-sm sm:grid-cols-2">
                <div>
                    <dt class="text-xs font-semibold text-[var(--muted)]">Kamar</dt>
                    <dd data-bukti-kamar class="mt-1"></dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold text-[var(--muted)]">Periode</dt>
                    <dd data-bukti-periode class="mt-1"></dd>
                </div>
                <div class="sm:col-span-2">
                    <dt class="text-xs font-semibold text-[var(--muted)]">Nominal</dt>
                    <dd data-bukti-nominal class="mt-1 font-semibold"></dd>
                </div>
            </dl>

            <div class="mt-5 flex flex-col gap-3 sm:flex-row">
                <form method="POST" data-bukti-form class="sm:flex-1">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" value="{{ \App\Enums\StatusPembayaran::Lunas->value }}">
                    <button type="submit" data-loading-text="Menyimpan..." class="inline-flex h-11 w-full items-center justify-center rounded-[var(--radius-control)] bg-[var(--primary)] px-4 text-sm font-semibold text-white transition-colors hover:bg-[#095754] disabled:cursor-not-allowed disabled:opacity-70">
                        Tandai Lunas
                    </button>
                </form>

                <form method="POST" data-bukti-form class="sm:flex-1">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" value="{{ \App\Enums\StatusPembayaran::BelumLunas->value }}">
                    <button type="submit" data-loading-text="Menyimpan..." class="inline-flex h-11 w-full items-center justify-center rounded-[var(--radius-control)] border border-[var(--danger)] bg-[var(--surface)] px-4 text-sm font-semibold text-[var(--danger)] transition-colors hover:bg-[#FDE2E1]/50 disabled:cursor-not-allowed disabled:opacity-70">
                        Tandai Belum Lunas
                    </button>
                </form>
            </div>

            <a data-bukti-detail href="{{ route('pembayaran.index') }}" class="mt-4 inline-flex text-xs font-semibold text-[var(--primary)] hover:underline">
                Lihat detail pembayaran
            </a>
        </div>
    </dialog>

    <script>
        (() => {
            const modal = document.getElementById('modal-bukti');

            if (!modal) {
                return;
            }

            let pemicu = null;

            document.querySelectorAll('[data-bukti-buka]').forEach((tombol) => {
                tombol.addEventListener('click', () => {
                    pemicu = tombol;

                    modal.querySelector('[data-bukti-nama]').textContent = tombol.dataset.nama;
                    modal.querySelector('[data-bukti-kamar]').textContent = tombol.dataset.kamar;
                    modal.querySelector('[data-bukti-periode]').textContent = tombol.dataset.periode;
                    modal.querySelector('[data-bukti-nominal]').textContent = tombol.dataset.nominal;
                    modal.querySelector('[data-bukti-detail]').href = tombol.dataset.detail;

                    const gambar = modal.querySelector('[data-bukti-gambar]');
                    gambar.src = tombol.dataset.bukti;
                    gambar.alt = 'Bukti pembayaran ' + tombol.dataset.nama;

                    modal.querySelectorAll('[data-bukti-form]').forEach((form) => {
                        form.action = tombol.dataset.status;
                    });

                    modal.showModal();
                });
            });

            modal.querySelector('[data-bukti-tutup]').addEventListener('click', () => modal.close());

            modal.addEventListener('click', (event) => {
                if (event.target === modal) {
                    modal.close();
                }
            });

            modal.addEventListener('close', () => {
                modal.querySelector('[data-bukti-gambar]').removeAttribute('src');
                modal.querySelector('[data-bukti-gambar]').alt = '';

                if (pemicu) {
                    pemicu.focus();
                    pemicu = null;
                }
            });
        })();
    </script>
@endsection
