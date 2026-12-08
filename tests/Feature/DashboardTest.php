<?php

namespace Tests\Feature;

use App\Enums\StatusPembayaran;
use App\Models\Kamar;
use App\Models\Pembayaran;
use App\Models\Penghuni;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_dashboard_menampilkan_statistik_dan_tiga_panel(): void
    {
        $admin = User::factory()->create();
        $kamarA = Kamar::factory()->terisi()->create(['no_kamar' => 'A1']);
        $kamarB = Kamar::factory()->terisi()->create(['no_kamar' => 'B1']);
        $kamarC = Kamar::factory()->create(['no_kamar' => 'C1']);

        $lunas = Penghuni::factory()->create(['kamar_id' => $kamarA->id, 'nama' => 'Budi']);
        $belum = Penghuni::factory()->create(['kamar_id' => $kamarB->id, 'nama' => 'Siti']);

        Pembayaran::factory()->create([
            'kamar_id' => $kamarA->id,
            'penghuni_id' => $lunas->id,
            'nama_pengirim' => 'Budi',
            'status' => StatusPembayaran::Lunas,
        ]);

        $menunggu = Pembayaran::factory()->create([
            'kamar_id' => $kamarB->id,
            'penghuni_id' => $belum->id,
            'nama_pengirim' => 'Siti',
            'status' => StatusPembayaran::MenungguValidasi,
        ]);

        $response = $this->actingAs($admin)->get(route('dashboard'));

        $response->assertOk()
            ->assertSee('Menunggu Validasi')
            ->assertSee('Total Penghuni')
            ->assertSee('Kamar Tersedia')
            ->assertSee('Tambah Penghuni')
            ->assertSee('Daftar Penghuni')
            ->assertSee('Validasi Pembayaran')
            ->assertSee('Cek Bukti')
            ->assertSee('modal-bukti', false)
            ->assertSee('data-bukti-buka', false)
            ->assertSee(route('pembayaran.bukti', $menunggu), false)
            ->assertSee('Tandai Belum Lunas')
            ->assertSee('Penghuni Belum Lunas')
            ->assertSee('Budi')
            ->assertSee('Siti');

        $this->assertSame(1, $response->viewData('menungguValidasi'));
        $this->assertSame(2, $response->viewData('totalPenghuni'));
        $this->assertSame(1, $response->viewData('kamarTersedia'));

        $this->assertSame(['Siti'], $response->viewData('penghuniBelumLunas')->pluck('nama')->all());
        $this->assertSame('C1', $response->viewData('daftarKamarTersedia')->first()->no_kamar);

        $cari = $this->actingAs($admin)->get(route('dashboard', ['cari' => 'A1']));
        $cari->assertOk()->assertSee('Budi');

        $this->assertSame(['Budi'], $cari->viewData('daftarPenghuni')->pluck('nama')->all());
    }

    public function test_dashboard_data_kosong_menampilkan_empty_state(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Belum ada penghuni')
            ->assertSee('Tidak ada pembayaran menunggu')
            ->assertSee('Belum ada kamar tersedia')
            ->assertSee('Tidak ada tunggakan');
    }

    public function test_validasi_dari_modal_memperbarui_dashboard(): void
    {
        $admin = User::factory()->create();
        $kamar = Kamar::factory()->terisi()->create(['no_kamar' => 'A1']);
        $penghuni = Penghuni::factory()->create(['kamar_id' => $kamar->id, 'nama' => 'Budi']);
        $pembayaran = Pembayaran::factory()->create([
            'kamar_id' => $kamar->id,
            'penghuni_id' => $penghuni->id,
            'nama_pengirim' => 'Budi',
            'status' => StatusPembayaran::MenungguValidasi,
        ]);

        $this->actingAs($admin)
            ->patch(route('pembayaran.status', $pembayaran), ['status' => 'lunas'])
            ->assertRedirect();

        $dashboard = $this->actingAs($admin)->get(route('dashboard'));

        $dashboard->assertOk()
            ->assertSee('Tidak ada pembayaran menunggu');

        $this->assertSame(0, $dashboard->viewData('menungguValidasi'));
        $this->assertTrue($dashboard->viewData('validasiPembayaran')->isEmpty());
        $this->assertSame([], $dashboard->viewData('penghuniBelumLunas')->pluck('nama')->all());
    }
}
