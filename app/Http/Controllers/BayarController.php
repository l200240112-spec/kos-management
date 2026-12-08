<?php

namespace App\Http\Controllers;

use App\Enums\StatusPembayaran;
use App\Models\Kamar;
use App\Models\Pembayaran;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class BayarController extends Controller
{
    public function create(): View
    {
        return view('bayar.create', [
            'daftarKamar' => Kamar::query()->orderBy('no_kamar')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'kamar_id' => ['required', 'integer', 'exists:kamar,id'],
            'bukti_bayar' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ], [
            'nama.required' => 'Nama wajib diisi.',
            'nama.max' => 'Nama maksimal 255 karakter.',
            'kamar_id.required' => 'Nomor kamar wajib dipilih.',
            'kamar_id.exists' => 'Kamar yang dipilih tidak ditemukan.',
            'bukti_bayar.required' => 'Foto bukti pembayaran wajib diunggah.',
            'bukti_bayar.image' => 'Bukti pembayaran harus berupa gambar.',
            'bukti_bayar.mimes' => 'Bukti pembayaran harus berformat JPG atau PNG.',
            'bukti_bayar.max' => 'Ukuran bukti pembayaran maksimal 2 MB.',
        ]);

        $kamar = Kamar::findOrFail($data['kamar_id']);
        $path = $request->file('bukti_bayar')->store('bukti-bayar', 'local');

        try {
            Pembayaran::create([
                'kamar_id' => $kamar->id,
                'penghuni_id' => $kamar->penghuniAktif?->id,
                'nama_pengirim' => $data['nama'],
                'bukti_bayar' => $path,
                'status' => StatusPembayaran::MenungguValidasi,
                'nominal' => $kamar->harga,
                'periode' => now()->locale('id')->translatedFormat('F Y'),
            ]);
        } catch (\Throwable $exception) {
            Storage::disk('local')->delete($path);

            throw $exception;
        }

        return redirect()
            ->route('bayar.create')
            ->with('status', 'Bukti terkirim. Status: Menunggu Validasi.');
    }
}
