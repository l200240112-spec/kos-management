@extends('layouts.admin')

@section('title', 'Ubah Kamar')
@section('header', 'Ubah Kamar')

@section('content')
    <div class="max-w-xl">
        <div class="rounded-xl border border-[var(--border)] bg-[var(--surface)] p-5 sm:p-6">
            <h2 class="text-base font-bold">Ubah Kamar {{ $kamar->no_kamar }}</h2>
            <p class="mt-1 mb-6 text-sm text-[var(--muted)]">Nomor kamar tidak dapat diubah. Tipe dan harga dapat diperbarui.</p>

            @include('kamar._form')
        </div>
    </div>
@endsection
