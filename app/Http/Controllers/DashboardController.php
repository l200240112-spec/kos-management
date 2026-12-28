<?php

namespace App\Http\Controllers;

use App\Enums\StatusKamar;
use App\Enums\StatusPembayaran;
use App\Models\Kamar;
use App\Models\Pembayaran;
use App\Models\Penghuni;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    // Menyusun statistik, daftar penghuni, validasi pembayaran, dan kamar tersedia untuk dashboard.
    public function __invoke(Request $request): View
    {
        $kamarTerisi = Kamar::query()
            ->where('status', StatusKamar::Terisi)
            ->whereHas('penghuniAktif')
            ->urutNoKamar()
            ->get();

        $kamarDipilih = $kamarTerisi->firstWhere('id', (int) $request->query('kamar_id', 0));

        $menungguValidasi = Pembayaran::where('status', StatusPembayaran::MenungguValidasi)->count();
        $totalPenghuni = Penghuni::count();
        $kamarTersedia = Kamar::where('status', StatusKamar::Tersedia)->count();

        $daftarPenghuni = Penghuni::query()
            ->with(['kamar', 'pembayaranTerakhir'])
            ->when($kamarDipilih !== null, fn ($query) => $query->where('kamar_id', $kamarDipilih->id))
            ->orderBy('nama')
            ->get();

        $validasiPembayaran = Pembayaran::query()
            ->with('kamar')
            ->where('status', StatusPembayaran::MenungguValidasi)
            ->latest('created_at')
            ->limit(5)
            ->get();

        $daftarKamarTersedia = Kamar::query()
            ->where('status', StatusKamar::Tersedia)
            ->urutNoKamar()
            ->limit(5)
            ->get();

        $penghuniBelumLunas = Penghuni::query()
            ->with(['kamar', 'pembayaranTerakhir'])
            ->orderBy('nama')
            ->get()
            ->filter(fn (Penghuni $penghuni) => $penghuni->statusPembayaran === StatusPembayaran::BelumLunas)
            ->values();

        return view('dashboard', compact(
            'kamarTerisi',
            'kamarDipilih',
            'menungguValidasi',
            'totalPenghuni',
            'kamarTersedia',
            'daftarPenghuni',
            'validasiPembayaran',
            'daftarKamarTersedia',
            'penghuniBelumLunas',
        ));
    }
}
