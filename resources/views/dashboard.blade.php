@extends('layouts.admin')

@section('title', 'Dashboard')
@section('header', 'Dashboard')

@section('content')
    <div class="space-y-6">
        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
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
        </div>

        <div class="panel-grid">
            <section class="rounded-xl border border-[var(--border)] bg-[var(--surface)] p-5">
                <h2 class="text-base font-bold">Daftar Penghuni</h2>
                <div class="mt-4">
                    <x-empty-state title="Belum ada penghuni" message="Penghuni yang terdaftar akan tampil di sini." />
                </div>
            </section>

            <section class="rounded-xl border border-[var(--border)] bg-[var(--surface)] p-5">
                <h2 class="text-base font-bold">Validasi Pembayaran</h2>
                <div class="mt-4">
                    <x-empty-state title="Belum ada pembayaran" message="Bukti pembayaran yang masuk akan muncul di sini." />
                </div>
            </section>

            <section class="rounded-xl border border-[var(--border)] bg-[var(--surface)] p-5">
                <h2 class="text-base font-bold">Kamar Tersedia</h2>
                <div class="mt-4">
                    <x-empty-state title="Belum ada kamar tersedia" message="Kamar yang tersedia akan tampil di sini." />
                </div>
            </section>
        </div>
    </div>
@endsection
