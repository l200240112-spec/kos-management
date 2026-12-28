<?php

namespace Tests\Feature;

use App\Models\Kamar;
use App\Models\Penghuni;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AksesPenghuniTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_tamu_diarahkan_ke_login_untuk_semua_route_penghuni(): void
    {
        $penghuni = Penghuni::factory()->create();

        $routes = [
            ['get', route('penghuni.index')],
            ['get', route('penghuni.create')],
            ['post', route('penghuni.store')],
            ['get', route('penghuni.show', $penghuni)],
            ['get', route('penghuni.edit', $penghuni)],
            ['put', route('penghuni.update', $penghuni)],
            ['delete', route('penghuni.destroy', $penghuni)],
        ];

        foreach ($routes as [$method, $url]) {
            $this->{$method}($url)->assertRedirect(route('login'));
        }
    }

    public function test_admin_bisa_membuka_halaman_penghuni(): void
    {
        $admin = User::factory()->create();
        $penghuni = Penghuni::factory()->create();

        $this->actingAs($admin)->get(route('penghuni.index'))->assertOk();
        $this->actingAs($admin)->get(route('penghuni.create'))
            ->assertOk()
            ->assertDontSee('(opsional)');
        $this->actingAs($admin)->get(route('penghuni.show', $penghuni))
            ->assertOk()
            ->assertSee($penghuni->nama)
            ->assertSee('aria-label="Kembali ke daftar penghuni"', false)
            ->assertSee('href="'.route('penghuni.index').'"', false)
            ->assertDontSee('Ubah Data')
            ->assertDontSee('Kembali</a>', false)
            ->assertDontSee('Hapus Penghuni');
        $this->actingAs($admin)->get(route('penghuni.edit', $penghuni))
            ->assertOk()
            ->assertDontSee('(opsional)');
    }

    public function test_halaman_penghuni_kosong_hanya_punya_satu_tautan_tambah_penghuni(): void
    {
        $admin = User::factory()->create();

        $response = $this->actingAs($admin)->get(route('penghuni.index'));

        $response->assertOk()
            ->assertSee('Belum ada penghuni')
            ->assertSee('Tambah Penghuni');

        $this->assertSame(
            1,
            substr_count($response->getContent(), 'href="'.route('penghuni.create').'"'),
        );
    }

    public function test_filter_penghuni_berupa_dropdown_kamar_terisi_tanpa_tombol_cari(): void
    {
        $admin = User::factory()->create();
        $kamarA2 = Kamar::factory()->terisi()->create(['no_kamar' => 'A2']);
        Penghuni::factory()->create(['kamar_id' => $kamarA2->id, 'nama' => 'Budi']);
        $kamarB1 = Kamar::factory()->terisi()->create(['no_kamar' => 'B1']);
        Penghuni::factory()->create(['kamar_id' => $kamarB1->id, 'nama' => 'Siti']);
        Kamar::factory()->create(['no_kamar' => 'A1']);

        $response = $this->actingAs($admin)->get(route('penghuni.index'));

        $response->assertOk()
            ->assertSee('name="kamar_id"', false)
            ->assertSee('Semua Kamar')
            ->assertDontSee('name="q"', false)
            ->assertDontSee('Cari', false);

        $this->assertSame(
            ['A2', 'B1'],
            $response->viewData('kamarTerisi')->pluck('no_kamar')->all(),
        );
    }

    public function test_filter_penghuni_berdasarkan_nomor_kamar_terpilih(): void
    {
        $admin = User::factory()->create();
        $kamarA2 = Kamar::factory()->terisi()->create(['no_kamar' => 'A2']);
        Penghuni::factory()->create(['kamar_id' => $kamarA2->id, 'nama' => 'Budi']);
        $kamarB1 = Kamar::factory()->terisi()->create(['no_kamar' => 'B1']);
        Penghuni::factory()->create(['kamar_id' => $kamarB1->id, 'nama' => 'Siti']);

        $response = $this->actingAs($admin)->get(route('penghuni.index', ['kamar_id' => $kamarA2->id]));

        $response->assertOk()
            ->assertSee('Budi')
            ->assertDontSee('Siti');

        $this->assertSame(
            ['Budi'],
            $response->viewData('daftarPenghuni')->pluck('nama')->all(),
        );

        $invalid = $this->actingAs($admin)->get(route('penghuni.index', ['kamar_id' => 999999]));

        $this->assertSame(
            ['Budi', 'Siti'],
            $invalid->viewData('daftarPenghuni')->pluck('nama')->all(),
        );
        $this->assertNull($invalid->viewData('kamarDipilih'));
    }
}
