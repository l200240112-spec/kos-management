<?php

namespace Tests\Feature;

use App\Models\Kamar;
use App\Models\Pembayaran;
use App\Models\Penghuni;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KamarHapusTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_tamu_tidak_bisa_menghapus_kamar(): void
    {
        $kamar = Kamar::factory()->create(['no_kamar' => 'A1']);

        $this->delete(route('kamar.destroy', $kamar))->assertRedirect(route('login'));

        $this->assertDatabaseHas('kamar', ['id' => $kamar->id]);
    }

    public function test_kamar_kosong_bisa_dihapus(): void
    {
        $admin = User::factory()->create();
        $kamar = Kamar::factory()->create(['no_kamar' => 'A1']);

        $this->actingAs($admin)
            ->from(route('kamar.index'))
            ->delete(route('kamar.destroy', $kamar))
            ->assertRedirect(route('kamar.index'))
            ->assertSessionHas('status', 'Kamar A1 berhasil dihapus.');

        $this->assertDatabaseMissing('kamar', ['id' => $kamar->id]);
    }

    public function test_kamar_dengan_penghuni_tidak_bisa_dihapus(): void
    {
        $admin = User::factory()->create();
        $kamar = Kamar::factory()->terisi()->create(['no_kamar' => 'A1']);
        $penghuni = Penghuni::factory()->create(['kamar_id' => $kamar->id, 'nama' => 'Budi']);

        $this->actingAs($admin)
            ->from(route('kamar.index'))
            ->delete(route('kamar.destroy', $kamar))
            ->assertRedirect(route('kamar.index'))
            ->assertSessionHas('error', 'Kamar A1 tidak bisa dihapus karena masih punya penghuni atau riwayat pembayaran.');

        $this->assertDatabaseHas('kamar', ['id' => $kamar->id]);
        $this->assertDatabaseHas('penghuni', ['id' => $penghuni->id, 'kamar_id' => $kamar->id]);
    }

    public function test_kamar_dengan_riwayat_pembayaran_tidak_bisa_dihapus(): void
    {
        $admin = User::factory()->create();
        $kamar = Kamar::factory()->create(['no_kamar' => 'A1']);
        $pembayaran = Pembayaran::factory()->create([
            'kamar_id' => $kamar->id,
            'penghuni_id' => null,
            'nama_pengirim' => 'Budi',
        ]);

        $this->actingAs($admin)
            ->from(route('kamar.index'))
            ->delete(route('kamar.destroy', $kamar))
            ->assertRedirect(route('kamar.index'))
            ->assertSessionHas('error', 'Kamar A1 tidak bisa dihapus karena masih punya penghuni atau riwayat pembayaran.');

        $this->assertDatabaseHas('kamar', ['id' => $kamar->id]);
        $this->assertDatabaseHas('pembayaran', ['id' => $pembayaran->id, 'kamar_id' => $kamar->id]);
    }

    public function test_tombol_hapus_kamar_memakai_konfirmasi(): void
    {
        $admin = User::factory()->create();
        Kamar::factory()->create(['no_kamar' => 'A1']);

        $this->actingAs($admin)
            ->get(route('kamar.index'))
            ->assertOk()
            ->assertSee("confirm('Hapus kamar ini?')", false)
            ->assertSee(route('kamar.destroy', Kamar::first()), false);
    }
}
