<?php

namespace Tests\Feature;

use App\Models\Kamar;
use App\Models\Pembayaran;
use App\Models\Penghuni;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AksesDanKamarTest extends TestCase
{
    use RefreshDatabase;

    public function test_pengunjung_dashboard_diarahkan_ke_login(): void
    {
        $response = $this->get('/dashboard');

        $response->assertRedirect(route('login'));
    }

    public function test_nomor_kamar_ganda_ditolak(): void
    {
        $admin = User::factory()->create();
        Kamar::factory()->create(['no_kamar' => 'A1']);

        $response = $this
            ->actingAs($admin)
            ->from(route('kamar.create'))
            ->post(route('kamar.store'), [
                'no_kamar' => 'A1',
                'tipe' => 'Standar',
                'harga' => 750000,
            ]);

        $response
            ->assertRedirect(route('kamar.create'))
            ->assertSessionHasErrors(['no_kamar' => 'Nomor kamar sudah dipakai.']);

        $this->assertSame(1, Kamar::count());
    }

    public function test_kamar_yang_masih_dihuni_tidak_bisa_dihapus(): void
    {
        $admin = User::factory()->create();
        $kamar = Kamar::factory()->terisi()->create(['no_kamar' => 'B2']);
        Penghuni::factory()->create(['kamar_id' => $kamar->id]);

        $response = $this
            ->actingAs($admin)
            ->from(route('kamar.index'))
            ->delete(route('kamar.destroy', $kamar));

        $response
            ->assertRedirect(route('kamar.index'))
            ->assertSessionHas('error');

        $this->assertStringContainsString('tidak bisa dihapus', session('error'));
        $this->assertDatabaseHas('kamar', ['id' => $kamar->id]);
    }

    public function test_kamar_dengan_riwayat_pembayaran_tidak_bisa_dihapus(): void
    {
        $admin = User::factory()->create();
        $kamar = Kamar::factory()->create(['no_kamar' => 'C3']);
        Pembayaran::factory()->create(['kamar_id' => $kamar->id]);

        $response = $this
            ->actingAs($admin)
            ->from(route('kamar.index'))
            ->delete(route('kamar.destroy', $kamar));

        $response
            ->assertRedirect(route('kamar.index'))
            ->assertSessionHas('error');

        $this->assertStringContainsString('tidak bisa dihapus', session('error'));
        $this->assertDatabaseHas('kamar', ['id' => $kamar->id]);
    }

    public function test_kamar_tanpa_penghuni_dan_pembayaran_bisa_dihapus(): void
    {
        $admin = User::factory()->create();
        $kamar = Kamar::factory()->create(['no_kamar' => 'D4']);

        $response = $this
            ->actingAs($admin)
            ->delete(route('kamar.destroy', $kamar));

        $response->assertRedirect(route('kamar.index'));
        $this->assertDatabaseMissing('kamar', ['id' => $kamar->id]);
    }
}
