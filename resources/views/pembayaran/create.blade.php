@extends('layouts.admin')

@section('title', 'Tambah Pembayaran')
@section('header', 'Tambah Pembayaran')

@section('content')
    <div class="max-w-xl">
        <div class="rounded-xl border border-[var(--border)] bg-[var(--surface)] p-5 sm:p-6">
            <h2 class="text-base font-bold">Data Pembayaran Baru</h2>
            <p class="mt-1 mb-6 text-sm text-[var(--muted)]">Pembayaran baru otomatis berstatus Menunggu Validasi.</p>

            @include('pembayaran._form')
        </div>
    </div>
@endsection
