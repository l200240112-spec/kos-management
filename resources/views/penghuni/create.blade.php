@extends('layouts.admin')

@section('title', 'Tambah Penghuni')
@section('header', 'Tambah Penghuni')

@section('content')
    <div class="max-w-xl">
        <div class="rounded-xl border border-[var(--border)] bg-[var(--surface)] p-5 sm:p-6">
            <h2 class="text-base font-bold">Data Penghuni Baru</h2>
            <p class="mt-1 mb-6 text-sm text-[var(--muted)]">Kamar yang dipilih otomatis berubah menjadi Terisi.</p>

            @if ($daftarKamar->isEmpty())
                <x-empty-state
                    title="Belum ada kamar tersedia"
                    message="Tambahkan kamar atau kosongkan satu kamar dulu sebelum mendaftarkan penghuni."
                >
                    <x-slot:action>
                        <a href="{{ route('kamar.create') }}" class="inline-flex h-11 items-center justify-center rounded-lg bg-[var(--accent)] px-4 text-sm font-semibold md:h-10">
                            Tambah Kamar
                        </a>
                    </x-slot:action>
                </x-empty-state>
            @else
                @include('penghuni._form')
            @endif
        </div>
    </div>
@endsection
