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
        $pencarian = trim((string) $request->query('q', ''));

        $menungguValidasi = Pembayaran::where('status', StatusPembayaran::MenungguValidasi)->count();
        $totalPenghuni = Penghuni::count();
        $kamarTersedia = Kamar::where('status', StatusKamar::Tersedia)->count();

        $daftarPenghuni = Penghuni::query()
            ->with(['kamar', 'pembayaranTerakhir'])
            ->when($pencarian !== '', function ($query) use ($pencarian) {
                $query->where(function ($query) use ($pencarian) {
                    $query->where('nama', 'like', "%{$pencarian}%")
                        ->orWhereHas('kamar', fn ($kamar) => $kamar->where('no_kamar', 'like', "%{$pencarian}%"));
                });
            })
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
            ->orderBy('no_kamar')
            ->limit(5)
            ->get();

        $penghuniBelumLunas = Penghuni::query()
            ->with(['kamar', 'pembayaranTerakhir'])
            ->orderBy('nama')
            ->get()
            ->filter(fn (Penghuni $penghuni) => $penghuni->statusPembayaran === StatusPembayaran::BelumLunas)
            ->values();

        return view('dashboard', compact(
            'pencarian',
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
