<?php

namespace App\Http\Controllers;

use App\Enums\StatusKamar;
use App\Enums\StatusPembayaran;
use App\Models\Kamar;
use App\Models\Pembayaran;
use App\Models\Penghuni;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $menungguValidasi = Pembayaran::where('status', StatusPembayaran::MenungguValidasi)->count();
        $totalPenghuni = Penghuni::count();
        $kamarTersedia = Kamar::where('status', StatusKamar::Tersedia)->count();

        $daftarPenghuni = Penghuni::query()
            ->with(['kamar', 'pembayaranTerbaru'])
            ->latest()
            ->limit(5)
            ->get();

        $validasiPembayaran = Pembayaran::query()
            ->with(['kamar', 'penghuni'])
            ->where('status', StatusPembayaran::MenungguValidasi)
            ->latest()
            ->limit(5)
            ->get();

        $daftarKamarTersedia = Kamar::query()
            ->where('status', StatusKamar::Tersedia)
            ->orderBy('no_kamar')
            ->limit(5)
            ->get();

        return view('dashboard', compact(
            'menungguValidasi',
            'totalPenghuni',
            'kamarTersedia',
            'daftarPenghuni',
            'validasiPembayaran',
            'daftarKamarTersedia',
        ));
    }
}
