@extends('layouts.admin')

@section('title', 'Tambah Penghuni')
@section('header', 'Tambah Penghuni')

@section('content')
    <div class="max-w-xl">
        <div class="rounded-xl border border-[var(--border)] bg-[var(--surface)] p-5 sm:p-6">
            <h2 class="text-base font-bold">Data Penghuni Baru</h2>
            <p class="mt-1 mb-6 text-sm text-[var(--muted)]">Kamar yang dipilih akan otomatis berstatus Terisi.</p>

            @include('penghuni._form')
        </div>
    </div>
@endsection
