@extends('layouts.admin')

@section('title', 'Tambah Kamar')
@section('header', 'Tambah Kamar')

@section('content')
    <div class="max-w-xl">
        <div class="rounded-xl border border-[var(--border)] bg-[var(--surface)] p-5 sm:p-6">
            <h2 class="text-base font-bold">Data Kamar Baru</h2>
            <p class="mt-1 mb-6 text-sm text-[var(--muted)]">Kamar baru otomatis berstatus Tersedia.</p>

            @include('kamar._form')
        </div>
    </div>
@endsection
