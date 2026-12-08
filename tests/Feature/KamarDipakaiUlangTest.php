<?php

namespace Tests\Feature;

use App\Enums\StatusKamar;
use App\Models\Kamar;
use App\Models\Pembayaran;
use App\Models\Penghuni;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KamarDipakaiUlangTest extends TestCase
{
    use RefreshDatabase;

    public function test_nomor_kamar_bisa_dipakai_ulang_dan_riwayat_pembayaran_tetap_ada(): void
    {
        $admin = User::factory()->create();
        $kamar = Kamar::factory()->terisi()->create(['no_kamar' => 'A1']);
        $penghuniLama = Penghuni::factory()->create([
            'kamar_id' => $kamar->id,
            'nama' => 'Budi Lama',
        ]);
        $pembayaran = Pembayaran::factory()->create([
            'kamar_id' => $kamar->id,
            'penghuni_id' => $penghuniLama->id,
            'nama_pengirim' => 'Budi Lama',
        ]);

        $this->actingAs($admin)
            ->delete(route('penghuni.destroy', $penghuniLama))
            ->assertRedirect(route('penghuni.index'));

        $this->assertSame(StatusKamar::Tersedia, $kamar->fresh()->status);

        $response = $this->actingAs($admin)->post(route('penghuni.store'), [
            'nama' => 'Siti Baru',
            'no_hp' => '081233334444',
            'kamar_id' => $kamar->id,
        ]);

        $response->assertRedirect(route('penghuni.index'));

        $kamar->refresh();
        $pembayaran->refresh();

        $this->assertSame(StatusKamar::Terisi, $kamar->status);
        $this->assertDatabaseHas('penghuni', [
            'nama' => 'Siti Baru',
            'kamar_id' => $kamar->id,
        ]);
        $this->assertSame(1, Penghuni::where('kamar_id', $kamar->id)->count());
        $this->assertNull($pembayaran->penghuni_id);
        $this->assertSame('Budi Lama', $pembayaran->nama_pengirim);
        $this->assertSame($kamar->id, $pembayaran->kamar_id);
    }
}
