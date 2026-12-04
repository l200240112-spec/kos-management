<?php

namespace App\Http\Controllers;

use App\Enums\StatusPembayaran;
use App\Http\Requests\SimpanPembayaranPublikRequest;
use App\Models\Kamar;
use App\Models\Pembayaran;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Throwable;

class PembayaranPublikController extends Controller
{
    public function create(): View
    {
        $daftarKamar = Kamar::orderBy('no_kamar')->get();

        return view('public.bayar', compact('daftarKamar'));
    }

    public function store(SimpanPembayaranPublikRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $kamar = Kamar::findOrFail($data['kamar_id']);
        $path = $request->file('bukti')->store('bukti-bayar/'.now()->year, 'local');

        try {
            DB::transaction(function () use ($data, $kamar, $path) {
                Pembayaran::create([
                    'kamar_id' => $kamar->id,
                    'penghuni_id' => $kamar->penghuniAktif?->id,
                    'nama_pengirim' => $data['nama'],
                    'bukti_bayar' => $path,
                    'status' => StatusPembayaran::MenungguValidasi,
                ]);
            });
        } catch (Throwable $exception) {
            Storage::disk('local')->delete($path);

            throw $exception;
        }

        return redirect()
            ->route('bayar.create')
            ->with('sukses', 'Bukti terkirim. Status: Menunggu Validasi.');
    }
}
