@extends('layouts.admin')

@section('title', 'Ubah Pembayaran')
@section('header', 'Ubah Pembayaran')

@section('content')
    <div class="max-w-xl">
        <div class="rounded-xl border border-[var(--border)] bg-[var(--surface)] p-5 sm:p-6">
            <h2 class="text-base font-bold">Ubah Pembayaran {{ $pembayaran->nama_pengirim }}</h2>
            <p class="mt-1 mb-6 text-sm text-[var(--muted)]">Status pembayaran diubah lewat tombol Lunas atau Belum Lunas di daftar.</p>

            @include('pembayaran._form')
        </div>
    </div>
@endsection
