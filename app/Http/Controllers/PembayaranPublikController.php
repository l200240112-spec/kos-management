<?php

namespace App\Http\Controllers;

use App\Enums\StatusPembayaran;
use App\Models\Kamar;
use App\Models\Pembayaran;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PembayaranPublikController extends Controller
{
    public function create(): View
    {
        $daftarKamar = Kamar::orderBy('no_kamar')->get();

        return view('public.bayar', compact('daftarKamar'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        $kamar = Kamar::findOrFail($data['kamar_id']);
        $path = $request->file('bukti')->store('bukti-bayar/'.now()->year, 'local');

        DB::transaction(function () use ($data, $kamar, $path) {
            Pembayaran::create([
                'kamar_id' => $kamar->id,
                'penghuni_id' => $kamar->penghuniAktif?->id,
                'nama_pengirim' => $data['nama'],
                'bukti_bayar' => $path,
                'status' => StatusPembayaran::MenungguValidasi,
            ]);
        });

        return redirect()
            ->route('bayar.create')
            ->with('sukses', 'Bukti terkirim. Status: Menunggu Validasi.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        return $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'kamar_id' => ['required', 'integer', 'exists:kamar,id'],
            'bukti' => ['required', 'file', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ], [
            'nama.required' => 'Nama wajib diisi.',
            'nama.max' => 'Nama maksimal 100 karakter.',
            'kamar_id.required' => 'Nomor kamar wajib dipilih.',
            'kamar_id.exists' => 'Nomor kamar tidak ditemukan.',
            'bukti.required' => 'Foto bukti pembayaran wajib diunggah.',
            'bukti.image' => 'Bukti pembayaran harus berupa gambar.',
            'bukti.mimes' => 'Format bukti harus JPG, JPEG, atau PNG.',
            'bukti.max' => 'Ukuran bukti maksimal 2 MB.',
        ]);
    }
}
