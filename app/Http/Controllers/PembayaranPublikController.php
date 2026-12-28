<?php

namespace App\Http\Controllers;

use App\Enums\StatusKamar;
use App\Enums\StatusPembayaran;
use App\Models\Kamar;
use App\Models\Pembayaran;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PembayaranPublikController extends Controller
{
    // Menampilkan form publik untuk kamar terisi yang status pembayarannya belum lunas.
    public function create(): View
    {
        $daftarKamar = Kamar::query()
            ->where('status', StatusKamar::Terisi)
            ->whereHas('penghuniAktif')
            ->with('penghuniAktif.pembayaranTerakhir')
            ->urutNoKamar()
            ->get()
            ->filter(fn (Kamar $kamar) => $kamar->penghuniAktif?->statusPembayaran === StatusPembayaran::BelumLunas)
            ->values();

        return view('public.bayar', compact('daftarKamar'));
    }

    // Memvalidasi kiriman bukti bayar publik lalu menyimpannya berstatus menunggu validasi.
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'kamar_id' => ['required', 'integer', 'exists:kamar,id'],
            'bukti_bayar' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ], [
            'kamar_id.required' => 'Nomor kamar wajib dipilih.',
            'kamar_id.exists' => 'Nomor kamar tidak ditemukan.',
            'bukti_bayar.required' => 'Foto bukti pembayaran wajib diunggah.',
            'bukti_bayar.image' => 'Bukti pembayaran harus berupa gambar.',
            'bukti_bayar.mimes' => 'Foto harus berformat JPG atau PNG.',
            'bukti_bayar.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        $kamar = Kamar::query()
            ->whereKey($data['kamar_id'])
            ->where('status', StatusKamar::Terisi)
            ->whereHas('penghuniAktif')
            ->first();

        if (! $kamar) {
            throw ValidationException::withMessages([
                'kamar_id' => 'Nomor kamar tidak tersedia untuk pembayaran.',
            ]);
        }

        $penghuni = $kamar->penghuniAktif;

        if ($penghuni?->statusPembayaran === StatusPembayaran::Lunas) {
            throw ValidationException::withMessages([
                'kamar_id' => 'Pembayaran kamar ini sudah lunas.',
            ]);
        }

        if ($penghuni?->statusPembayaran === StatusPembayaran::MenungguValidasi) {
            throw ValidationException::withMessages([
                'kamar_id' => 'Pembayaran kamar ini sedang menunggu validasi.',
            ]);
        }

        $path = $request->file('bukti_bayar')->store('bukti-bayar', 'local');

        Pembayaran::create([
            'kamar_id' => $kamar->id,
            'penghuni_id' => $penghuni?->id,
            'nama_pengirim' => $penghuni?->nama ?? 'Tamu',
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
