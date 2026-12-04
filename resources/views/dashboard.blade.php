@extends('layouts.admin')

@section('title', 'Dashboard')
@section('header', 'Dashboard')

@section('content')
    <div class="panel-grid">
        <section class="rounded-xl border border-[var(--border)] bg-[var(--surface)] p-5">
            <h2 class="text-base font-bold">Daftar Penghuni</h2>
            <div class="mt-4">
                <x-empty-state
                    title="Belum ada penghuni"
                    message="Penghuni yang terdaftar akan tampil di sini."
                />
            </div>
        </section>

        <section class="rounded-xl border border-[var(--border)] bg-[var(--surface)] p-5">
            <h2 class="text-base font-bold">Validasi Pembayaran</h2>
            <div class="mt-4">
                <x-empty-state
                    title="Belum ada pembayaran"
                    message="Bukti pembayaran yang masuk akan muncul di sini."
                />
            </div>
        </section>

        <section class="rounded-xl border border-[var(--border)] bg-[var(--surface)] p-5">
            <h2 class="text-base font-bold">Kamar Tersedia</h2>
            <div class="mt-4">
                <x-empty-state
                    title="Belum ada kamar"
                    message="Kamar yang tersedia akan tampil di sini."
                />
            </div>
        </section>
    </div>
@endsection
