<?php

namespace Tests\Feature;

use App\Enums\StatusKamar;
use App\Enums\StatusPembayaran;
use App\Models\Kamar;
use App\Models\Pembayaran;
use App\Models\Penghuni;
use App\Models\User;
use Tests\TestCase;

class PenghuniDanValidasiTest extends TestCase
{
    public function test_menempatkan_penghuni_mengubah_kamar_jadi_terisi(): void
    {
        $admin = User::factory()->create();
        $kamar = Kamar::factory()->create(['status' => StatusKamar::Tersedia]);

        $response = $this
            ->actingAs($admin)
            ->post(route('penghuni.store'), [
                'nama' => 'Budi Santoso',
                'no_hp' => '081211112222',
                'kamar_id' => $kamar->id,
            ]);

        $response->assertRedirect(route('penghuni.index'));

        $this->assertSame(StatusKamar::Terisi, $kamar->fresh()->status);
        $this->assertDatabaseHas('penghuni', [
            'nama' => 'Budi Santoso',
            'kamar_id' => $kamar->id,
        ]);
    }

    public function test_status_lunas_tampil_di_pembayaran_dan_daftar_penghuni(): void
    {
        $admin = User::factory()->create();
        $kamar = Kamar::factory()->terisi()->create(['no_kamar' => 'A1']);
        $penghuni = Penghuni::factory()->create([
            'kamar_id' => $kamar->id,
            'nama' => 'Budi Santoso',
        ]);
        $pembayaran = Pembayaran::factory()->create([
            'kamar_id' => $kamar->id,
            'penghuni_id' => $penghuni->id,
            'nama_pengirim' => 'Budi Santoso',
            'status' => StatusPembayaran::MenungguValidasi,
        ]);

        $this->actingAs($admin)
            ->patch(route('pembayaran.validasi', $pembayaran), ['status' => 'lunas'])
            ->assertRedirect();

        $pembayaran->refresh();
        $this->assertSame(StatusPembayaran::Lunas, $pembayaran->status);
        $this->assertNotNull($pembayaran->divalidasi_pada);

        $this->actingAs($admin)
            ->get(route('pembayaran.index'))
            ->assertOk()
            ->assertSee('Lunas')
            ->assertSee('Budi Santoso');

        $this->actingAs($admin)
            ->get(route('penghuni.index'))
            ->assertOk()
            ->assertSee('Lunas')
            ->assertSee('Budi Santoso');
    }
}
