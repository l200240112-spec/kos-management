@extends('layouts.admin')

@section('title', 'Tambah Pembayaran')
@section('header', 'Tambah Pembayaran')

@section('content')
    <div class="mx-auto max-w-2xl rounded-[var(--radius-card)] border border-[var(--border)] bg-[var(--surface)] p-5 sm:p-6">
        <div class="mb-5">
            <h2 class="text-base font-bold">Data Pembayaran</h2>
            <p class="mt-1 text-sm text-[var(--muted)]">Status awal kiriman baru adalah Menunggu Validasi.</p>
        </div>

        @include('pembayaran._form')
    </div>
@endsection
