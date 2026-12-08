@extends('layouts.admin')

@section('title', 'Ubah Pembayaran')
@section('header', 'Ubah Pembayaran')

@section('content')
    <div class="mx-auto max-w-2xl rounded-[var(--radius-card)] border border-[var(--border)] bg-[var(--surface)] p-5 sm:p-6">
        <div class="mb-5">
            <h2 class="text-base font-bold">Ubah Data Pembayaran</h2>
            <p class="mt-1 text-sm text-[var(--muted)]">Berkas bukti boleh diganti atau dibiarkan tetap.</p>
        </div>

        @include('pembayaran._form')
    </div>
@endsection
