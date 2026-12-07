<?php

namespace App\Http\Controllers;

use App\Enums\StatusKamar;
use App\Models\Kamar;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $kamarTersedia = Kamar::where('status', StatusKamar::Tersedia)->count();

        $daftarKamarTersedia = Kamar::query()
            ->where('status', StatusKamar::Tersedia)
            ->orderBy('no_kamar')
            ->limit(5)
            ->get();

        return view('dashboard', compact('kamarTersedia', 'daftarKamarTersedia'));
    }
}
