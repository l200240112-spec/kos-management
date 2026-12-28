<?php

namespace Tests\Feature;

use App\Enums\StatusKamar;
use App\Models\Kamar;
use App\Models\Pembayaran;
use App\Models\Penghuni;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PenghuniDanTransisiKamarTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_tambah_penghuni_mengisi_kamar(): void
    {
        $admin = User::factory()->create();
        $kamar = Kamar::factory()->create(['no_kamar' => 'A1']);

        $this->actingAs($admin)
            ->post(route('penghuni.store'), [
                'nama' => 'Budi',
                'no_hp' => '081234567890',
                'alamat_asal' => 'Solo',
                'tanggal_masuk' => '2026-12-01',
                'kamar_id' => $kamar->id,
            ])
            ->assertRedirect(route('penghuni.index'));

        $this->assertSame(StatusKamar::Terisi, $kamar->fresh()->status);
        $this->assertDatabaseHas('penghuni', [
            'nama' => 'Budi',
            'kamar_id' => $kamar->id,
        ]);
    }

    public function test_tambah_penghuni_dari_dashboard_kembali_ke_dashboard(): void
    {
        $admin = User::factory()->create();
        $kamar = Kamar::factory()->create(['no_kamar' => 'A1']);

        $this->actingAs($admin)
            ->get(route('penghuni.create', ['from' => 'dashboard']))
            ->assertOk()
            ->assertSee('name="from" value="dashboard"', false)
            ->assertSee('href="'.route('dashboard').'" class="inline-flex h-11 items-center justify-center rounded-[var(--radius-control)] border', false);

        $this->actingAs($admin)
            ->post(route('penghuni.store'), [
                'nama' => 'Budi',
                'no_hp' => '081234567890',
                'alamat_asal' => 'Solo',
                'tanggal_masuk' => '2026-12-01',
                'kamar_id' => $kamar->id,
                'from' => 'dashboard',
            ])
            ->assertRedirect(route('dashboard'));

        $this->assertDatabaseHas('penghuni', [
            'nama' => 'Budi',
            'kamar_id' => $kamar->id,
        ]);
    }

    public function test_kamar_terisi_tidak_bisa_dipakai_penghuni_kedua(): void
    {
        $admin = User::factory()->create();
        $kamar = Kamar::factory()->terisi()->create(['no_kamar' => 'A1']);
        Penghuni::factory()->create(['kamar_id' => $kamar->id, 'nama' => 'Budi']);

        $this->actingAs($admin)
            ->from(route('penghuni.create'))
            ->post(route('penghuni.store'), [
                'nama' => 'Siti',
                'no_hp' => '081298765432',
                'alamat_asal' => 'Solo',
                'tanggal_masuk' => '2026-12-01',
                'kamar_id' => $kamar->id,
            ])
            ->assertRedirect(route('penghuni.create'))
            ->assertSessionHasErrors(['kamar_id' => 'Kamar ini sudah dihuni penghuni lain.']);

        $this->assertSame(1, Penghuni::where('kamar_id', $kamar->id)->count());
        $this->assertSame(StatusKamar::Terisi, $kamar->fresh()->status);
        $this->assertDatabaseMissing('penghuni', ['nama' => 'Siti']);
    }

    public function test_pindah_kamar_menukar_status(): void
    {
        $admin = User::factory()->create();
        $kamarA = Kamar::factory()->create(['no_kamar' => 'A1']);
        $kamarB = Kamar::factory()->create(['no_kamar' => 'B1']);

        $this->actingAs($admin)->post(route('penghuni.store'), [
            'nama' => 'Budi',
            'no_hp' => '081234567890',
            'alamat_asal' => 'Solo',
            'tanggal_masuk' => '2026-12-01',
            'kamar_id' => $kamarA->id,
        ])->assertRedirect(route('penghuni.index'));

        $penghuni = Penghuni::where('nama', 'Budi')->firstOrFail();

        $this->actingAs($admin)
            ->put(route('penghuni.update', $penghuni), [
                'nama' => 'Budi',
                'no_hp' => '081234567890',
                'alamat_asal' => 'Solo',
                'tanggal_masuk' => '2026-12-01',
                'kamar_id' => $kamarB->id,
            ])
            ->assertRedirect(route('penghuni.index'));

        $this->assertSame(StatusKamar::Tersedia, $kamarA->fresh()->status);
        $this->assertSame(StatusKamar::Terisi, $kamarB->fresh()->status);
        $this->assertSame($kamarB->id, $penghuni->fresh()->kamar_id);
    }

    public function test_hapus_penghuni_mengosongkan_kamar_dan_menghapus_pembayaran(): void
    {
        $admin = User::factory()->create();
        $kamar = Kamar::factory()->create(['no_kamar' => 'A1']);

        $this->actingAs($admin)->post(route('penghuni.store'), [
            'nama' => 'Budi',
            'no_hp' => '081234567890',
            'alamat_asal' => 'Solo',
            'tanggal_masuk' => '2026-12-01',
            'kamar_id' => $kamar->id,
        ])->assertRedirect(route('penghuni.index'));

        $penghuni = Penghuni::where('nama', 'Budi')->firstOrFail();
        $pembayaran = Pembayaran::factory()->create([
            'kamar_id' => $kamar->id,
            'penghuni_id' => $penghuni->id,
            'nama_pengirim' => 'Budi',
        ]);

        $this->actingAs($admin)
            ->delete(route('penghuni.destroy', $penghuni))
            ->assertRedirect(route('penghuni.index'));

        $this->assertSame(StatusKamar::Tersedia, $kamar->fresh()->status);
        $this->assertDatabaseMissing('penghuni', ['id' => $penghuni->id]);
        $this->assertDatabaseMissing('pembayaran', ['id' => $pembayaran->id]);

        $this->actingAs($admin)->post(route('penghuni.store'), [
            'nama' => 'Siti',
            'no_hp' => '081298765432',
            'alamat_asal' => 'Solo',
            'tanggal_masuk' => '2026-12-01',
            'kamar_id' => $kamar->id,
        ])->assertRedirect(route('penghuni.index'));

        $this->assertSame(StatusKamar::Terisi, $kamar->fresh()->status);
        $this->assertSame(1, Penghuni::where('kamar_id', $kamar->id)->count());
    }

    public function test_validasi_penghuni_memakai_pesan_indonesia(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->from(route('penghuni.create'))
            ->post(route('penghuni.store'), [])
            ->assertRedirect(route('penghuni.create'))
            ->assertSessionHasErrors([
                'nama' => 'Nama penghuni wajib diisi.',
                'no_hp' => 'Nomor HP wajib diisi.',
                'alamat_asal' => 'Alamat asal wajib diisi.',
                'tanggal_masuk' => 'Tanggal masuk wajib diisi.',
                'kamar_id' => 'Nomor kamar wajib dipilih.',
            ]);

        $kamar = Kamar::factory()->create();
        $this->actingAs($admin)
            ->from(route('penghuni.create'))
            ->post(route('penghuni.store'), [
                'nama' => 'Budi',
                'no_hp' => str_repeat('0', 21),
                'alamat_asal' => 'Solo',
                'tanggal_masuk' => '2026-12-01',
                'kamar_id' => $kamar->id,
            ])
            ->assertRedirect(route('penghuni.create'))
            ->assertSessionHasErrors(['no_hp' => 'Nomor HP maksimal 20 karakter.']);

        $this->assertSame(0, Penghuni::count());
    }
}
