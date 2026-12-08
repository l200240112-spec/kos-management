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
    public function __invoke(Request $request): View
    {
        $cari = trim((string) $request->query('cari', ''));

        $kamarTersedia = Kamar::where('status', StatusKamar::Tersedia)->count();
        $totalPenghuni = Penghuni::count();
        $menungguValidasi = Pembayaran::where('status', StatusPembayaran::MenungguValidasi)->count();

        $daftarKamarTersedia = Kamar::query()
            ->where('status', StatusKamar::Tersedia)
            ->orderBy('no_kamar')
            ->limit(5)
            ->get();

        $daftarPenghuni = Penghuni::query()
            ->with(['kamar', 'pembayaranTerakhir'])
            ->when($cari !== '', function ($query) use ($cari) {
                $query->where(function ($sub) use ($cari) {
                    $sub->where('nama', 'like', "%{$cari}%")
                        ->orWhere('no_hp', 'like', "%{$cari}%")
                        ->orWhereHas('kamar', fn ($kamar) => $kamar->where('no_kamar', 'like', "%{$cari}%"));
                });
            })
            ->orderBy('nama')
            ->limit(5)
            ->get();

        $validasiPembayaran = Pembayaran::query()
            ->with('kamar')
            ->where('status', StatusPembayaran::MenungguValidasi)
            ->latest('id')
            ->limit(5)
            ->get();

        $penghuniBelumLunas = Penghuni::query()
            ->with(['kamar', 'pembayaranTerakhir'])
            ->whereDoesntHave('pembayaranTerakhir', fn ($query) => $query->where('status', StatusPembayaran::Lunas))
            ->orderBy('nama')
            ->limit(5)
            ->get();

        return view('dashboard', compact(
            'cari',
            'kamarTersedia',
            'totalPenghuni',
            'menungguValidasi',
            'daftarKamarTersedia',
            'daftarPenghuni',
            'validasiPembayaran',
            'penghuniBelumLunas',
        ));
    }
}
