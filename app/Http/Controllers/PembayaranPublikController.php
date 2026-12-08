<?php

namespace App\Http\Controllers;

use App\Enums\StatusPembayaran;
use App\Models\Kamar;
use App\Models\Pembayaran;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PembayaranPublikController extends Controller
{
    public function create(): View
    {
        $daftarKamar = Kamar::query()->orderBy('no_kamar')->get();

        return view('public.bayar', compact('daftarKamar'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama_pengirim' => ['required', 'string', 'max:100'],
            'kamar_id' => ['required', 'integer', 'exists:kamar,id'],
            'bukti_bayar' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ], [
            'nama_pengirim.required' => 'Nama wajib diisi.',
            'nama_pengirim.max' => 'Nama maksimal 100 karakter.',
            'kamar_id.required' => 'Nomor kamar wajib dipilih.',
            'kamar_id.exists' => 'Nomor kamar tidak ditemukan.',
            'bukti_bayar.required' => 'Foto bukti pembayaran wajib diunggah.',
            'bukti_bayar.image' => 'Bukti pembayaran harus berupa gambar.',
            'bukti_bayar.mimes' => 'Foto harus berformat JPG atau PNG.',
            'bukti_bayar.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        $kamar = Kamar::findOrFail($data['kamar_id']);
        $path = $request->file('bukti_bayar')->store('bukti-bayar', 'local');

        Pembayaran::create([
            'kamar_id' => $kamar->id,
            'penghuni_id' => $kamar->penghuniAktif?->id,
            'nama_pengirim' => $data['nama_pengirim'],
            'bukti_bayar' => $path,
            'status' => StatusPembayaran::MenungguValidasi,
            'nominal' => $kamar->harga,
            'periode' => now()->locale('id')->translatedFormat('F Y'),
        ]);

        return redirect()
            ->route('bayar.create')
            ->with('status', 'Bukti terkirim. Status: Menunggu Validasi.');
    }
}
