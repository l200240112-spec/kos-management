<?php

namespace Database\Seeders;

use App\Enums\StatusKamar;
use App\Models\Kamar;
use Illuminate\Database\Seeder;

class KamarSeeder extends Seeder
{
    /**
     * Daftar kamar tetap: 10 kamar A dan 10 kamar B.
     * A1 dan B1 ber-AC, sisanya non-AC.
     */
    public function run(): void
    {
        $daftar = [];

        for ($nomor = 1; $nomor <= 10; $nomor++) {
            $daftar['A'.$nomor] = [
                'tipe' => 'A',
                'harga' => $nomor === 1 ? 900000 : 600000,
            ];
            $daftar['B'.$nomor] = [
                'tipe' => 'B',
                'harga' => $nomor === 1 ? 950000 : 650000,
            ];
        }

        foreach ($daftar as $noKamar => $data) {
            Kamar::query()->firstOrCreate(
                ['no_kamar' => $noKamar],
                [
                    'tipe' => $data['tipe'],
                    'harga' => $data['harga'],
                    'status' => StatusKamar::Tersedia,
                ],
            );
        }
    }
}
