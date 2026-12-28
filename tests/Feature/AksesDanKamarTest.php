<?php

namespace Tests\Feature;

use App\Enums\StatusKamar;
use App\Models\Kamar;
use App\Models\User;
use Database\Seeders\KamarSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class AksesDanKamarTest extends TestCase
{
    use RefreshDatabase;

    public function test_pengunjung_dashboard_diarahkan_ke_login(): void
    {
        $response = $this->get('/dashboard');

        $response->assertRedirect(route('login'));
    }

    public function test_route_tambah_dan_hapus_kamar_tidak_tersedia(): void
    {
        $this->assertFalse(Route::has('kamar.create'));
        $this->assertFalse(Route::has('kamar.store'));
        $this->assertFalse(Route::has('kamar.destroy'));
    }

    public function test_admin_bisa_mengubah_tipe_dan_harga_kamar(): void
    {
        $admin = User::factory()->create();
        $kamar = Kamar::factory()->create([
            'no_kamar' => 'A1',
            'tipe' => 'Non-AC',
            'harga' => 900000,
        ]);

        $response = $this
            ->actingAs($admin)
            ->put(route('kamar.update', $kamar), [
                'tipe' => 'AC',
                'harga' => 1000000,
            ]);

        $response
            ->assertRedirect(route('kamar.index'))
            ->assertSessionHas('status', 'Kamar A1 berhasil diperbarui.');

        $kamar->refresh();

        $this->assertSame('A1', $kamar->no_kamar);
        $this->assertSame('AC', $kamar->tipe);
        $this->assertSame('1000000.00', $kamar->harga);
    }

    public function test_ubah_kamar_kembali_ke_filter_status_yang_dipilih(): void
    {
        $admin = User::factory()->create();
        $kamar = Kamar::factory()->create(["no_kamar" => "A1", "tipe" => "Non-AC", "harga" => 900000]);

        foreach (["tersedia", "terisi"] as $status) {
            $kamar->update([
                "status" => $status === "tersedia" ? StatusKamar::Tersedia : StatusKamar::Terisi,
            ]);

            $this->actingAs($admin)
                ->get(route("kamar.index", ["status" => $status]))
                ->assertOk()
                ->assertSee(route("kamar.edit", ["kamar" => $kamar, "status" => $status]), false);

            $this->actingAs($admin)
                ->get(route("kamar.edit", ["kamar" => $kamar, "status" => $status]))
                ->assertOk()
                ->assertSee('name="status" value="'.$status.'"', false)
                ->assertSee('href="'.route("kamar.index", ["status" => $status]).'"', false);

            $this->actingAs($admin)
                ->put(route("kamar.update", $kamar), [
                    "tipe" => "AC",
                    "harga" => 1000000,
                    "status" => $status,
                ])
                ->assertRedirect(route("kamar.index", ["status" => $status]));
        }

        $this->actingAs($admin)
            ->put(route("kamar.update", $kamar), [
                "tipe" => "AC",
                "harga" => 1000000,
                "status" => "tidak-dikenal",
            ])
            ->assertRedirect(route("kamar.index"));
    }

    public function test_form_ubah_kamar_menampilkan_dropdown_tipe_ac_dan_non_ac(): void
    {
        $admin = User::factory()->create();
        $kamar = Kamar::factory()->create([
            'no_kamar' => 'A1',
            'tipe' => 'AC',
        ]);

        $this
            ->actingAs($admin)
            ->get(route('kamar.edit', $kamar))
            ->assertOk()
            ->assertSee('name="tipe"', false)
            ->assertSee('>AC</option>', false)
            ->assertSee('>Non-AC</option>', false)
            ->assertSee('value="AC" selected', false);
    }

    public function test_tipe_kamar_selain_ac_atau_non_ac_ditolak(): void
    {
        $admin = User::factory()->create();
        $kamar = Kamar::factory()->create(['no_kamar' => 'A1']);

        $this
            ->actingAs($admin)
            ->from(route('kamar.edit', $kamar))
            ->put(route('kamar.update', $kamar), [
                'tipe' => 'VIP',
                'harga' => 900000,
            ])
            ->assertRedirect(route('kamar.edit', $kamar))
            ->assertSessionHasErrors([
                'tipe' => 'Tipe kamar harus AC atau Non-AC.',
            ]);

        $this->assertNotSame('VIP', $kamar->fresh()->tipe);
    }

    public function test_update_kamar_tidak_mengubah_nomor_kamar(): void
    {
        $admin = User::factory()->create();
        $kamar = Kamar::factory()->create([
            'no_kamar' => 'A1',
            'tipe' => 'Non-AC',
            'harga' => 900000,
        ]);

        $this
            ->actingAs($admin)
            ->put(route('kamar.update', $kamar), [
                'no_kamar' => 'Z9',
                'tipe' => 'AC',
                'harga' => 950000,
            ])
            ->assertRedirect(route('kamar.index'));

        $kamar->refresh();

        $this->assertSame('A1', $kamar->no_kamar);
        $this->assertSame('950000.00', $kamar->harga);
    }

    public function test_validasi_update_kamar_memakai_pesan_indonesia(): void
    {
        $admin = User::factory()->create();
        $kamar = Kamar::factory()->create(['no_kamar' => 'A1']);

        $this
            ->actingAs($admin)
            ->from(route('kamar.edit', $kamar))
            ->put(route('kamar.update', $kamar), [
                'tipe' => '',
                'harga' => 'bukan-angka',
            ])
            ->assertRedirect(route('kamar.edit', $kamar))
            ->assertSessionHasErrors([
                'tipe' => 'Tipe kamar wajib diisi.',
                'harga' => 'Harga harus berupa angka.',
            ]);
    }

    public function test_halaman_kamar_tidak_menampilkan_tombol_tambah_atau_hapus(): void
    {
        $admin = User::factory()->create();
        $kamar = Kamar::factory()->create(['no_kamar' => 'A1']);

        $this
            ->actingAs($admin)
            ->get(route('kamar.index'))
            ->assertOk()
            ->assertDontSee('Tambah Kamar')
            ->assertDontSee('/kamar/create', false)
            ->assertDontSee("confirm('Hapus kamar ini?')", false)
            ->assertDontSee('Hapus</button>', false)
            ->assertSee(route('kamar.edit', $kamar), false);
    }

    public function test_seeder_kamar_mengisi_20_kamar_dengan_tarif_sesuai(): void
    {
        $this->seed(KamarSeeder::class);

        $this->assertSame(20, Kamar::count());
        $this->assertSame(2, Kamar::where('tipe', 'AC')->count());
        $this->assertSame(18, Kamar::where('tipe', 'Non-AC')->count());

        $a1 = Kamar::where('no_kamar', 'A1')->firstOrFail();
        $a2 = Kamar::where('no_kamar', 'A2')->firstOrFail();
        $b1 = Kamar::where('no_kamar', 'B1')->firstOrFail();
        $b2 = Kamar::where('no_kamar', 'B2')->firstOrFail();

        $this->assertSame('AC', $a1->tipe);
        $this->assertSame('900000.00', $a1->harga);
        $this->assertSame('Non-AC', $a2->tipe);
        $this->assertSame('600000.00', $a2->harga);
        $this->assertSame('AC', $b1->tipe);
        $this->assertSame('950000.00', $b1->harga);
        $this->assertSame('Non-AC', $b2->tipe);
        $this->assertSame('650000.00', $b2->harga);
        $this->assertSame(StatusKamar::Tersedia, $a1->status);
    }

    public function test_seeder_kamar_tidak_menimpa_harga_yang_sudah_diubah(): void
    {
        Kamar::factory()->create([
            'no_kamar' => 'A1',
            'tipe' => 'AC',
            'harga' => 1200000,
        ]);

        $this->seed(KamarSeeder::class);

        $this->assertSame(20, Kamar::count());
        $this->assertSame('1200000.00', Kamar::where('no_kamar', 'A1')->firstOrFail()->harga);
    }

    public function test_urutan_nomor_kamar_natural(): void
    {
        $this->seed(KamarSeeder::class);

        $urutan = Kamar::query()->urutNoKamar()->pluck('no_kamar')->all();
        $this->assertSame(['A1','A2','A3','A4','A5','A6','A7','A8','A9','A10','B1','B2','B3','B4','B5','B6','B7','B8','B9','B10'], $urutan);
    }
}
