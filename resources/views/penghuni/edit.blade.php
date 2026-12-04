@extends('layouts.admin')

@section('title', 'Ubah Penghuni')
@section('header', 'Ubah Penghuni')

@section('content')
    <div class="max-w-xl">
        <div class="rounded-xl border border-[var(--border)] bg-[var(--surface)] p-5 sm:p-6">
            <h2 class="text-base font-bold">Ubah Data {{ $penghuni->nama }}</h2>
            <p class="mt-1 mb-6 text-sm text-[var(--muted)]">Kalau kamar diganti, kamar lama kembali Tersedia dan kamar baru menjadi Terisi.</p>

            @include('penghuni._form')
        </div>
    </div>
@endsection
