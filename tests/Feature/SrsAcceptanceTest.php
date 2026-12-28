<?php

namespace Tests\Feature;

use App\Enums\StatusKamar;
use App\Enums\StatusPembayaran;
use App\Models\Kamar;
use App\Models\Pembayaran;
use App\Models\Penghuni;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * Kriteria penerimaan SRS T-01 sampai T-06.
 */
class SrsAcceptanceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        Storage::fake('local');
    }

    public function test_t01_kiriman_publik_tampil_di_dashboard_menunggu_validasi(): void
    {
        $admin = User::factory()->create();
        $kamar = Kamar::factory()->terisi()->create(['no_kamar' => 'A1', 'harga' => 750000]);
        Penghuni::factory()->create(['kamar_id' => $kamar->id, 'nama' => 'Budi']);

        $this->post(route('bayar.store'), [
            'kamar_id' => $kamar->id,
            'bukti_bayar' => UploadedFile::fake()->createWithContent('bukti.png', $this->pngBytes()),
        ])->assertRedirect(route('bayar.create'));

        $this->assertDatabaseHas('pembayaran', [
            'nama_pengirim' => 'Budi',
            'status' => StatusPembayaran::MenungguValidasi->value,
            'nominal' => '750000.00',
        ]);

        $this->actingAs($admin)->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Budi')
            ->assertSee('Menunggu Validasi');
    }

    public function test_t02_berkas_tidak_valid_ditolak(): void
    {
        $kamar = Kamar::factory()->terisi()->create(['no_kamar' => 'A1']);
        Penghuni::factory()->create(['kamar_id' => $kamar->id, 'nama' => 'Budi']);

        $this->from(route('bayar.create'))->post(route('bayar.store'), [])
            ->assertRedirect(route('bayar.create'))
            ->assertSessionHasErrors(['kamar_id', 'bukti_bayar']);

        $this->from(route('bayar.create'))->post(route('bayar.store'), [
            'kamar_id' => $kamar->id,
            'bukti_bayar' => UploadedFile::fake()->create('bukti.pdf', 100, 'application/pdf'),
        ])->assertSessionHasErrors(['bukti_bayar']);

        $this->assertSame(0, Pembayaran::count());
    }

    public function test_t03_dashboard_tanpa_login_diarahkan_ke_login(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
        $this->get(route('kamar.index'))->assertRedirect(route('login'));
        $this->get(route('penghuni.index'))->assertRedirect(route('login'));
        $this->get(route('pembayaran.index'))->assertRedirect(route('login'));
    }

    public function test_t04_kamar_hanya_bisa_diubah_tidak_bisa_ditambah_atau_dihapus(): void
    {
        $admin = User::factory()->create();
        $kamar = Kamar::factory()->create([
            'no_kamar' => 'A1',
            'tipe' => 'Non-AC',
            'harga' => 600000,
        ]);

        $this->assertFalse(Route::has('kamar.create'));
        $this->assertFalse(Route::has('kamar.store'));
        $this->assertFalse(Route::has('kamar.destroy'));

        $this->actingAs($admin)
            ->put(route('kamar.update', $kamar), [
                'tipe' => 'AC',
                'harga' => 700000,
            ])
            ->assertRedirect(route('kamar.index'));

        $this->assertSame('700000.00', $kamar->fresh()->harga);
        $this->assertSame(1, Kamar::count());
    }

    public function test_t05_penempatan_penghuni_mengubah_status_kamar(): void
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

        $this->assertSame(StatusKamar::Terisi, $kamar->fresh()->status);
    }

    public function test_t06_validasi_lunas_tampil_di_pembayaran_dan_penghuni(): void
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

        $this->assertSame(StatusPembayaran::Lunas, $pembayaran->fresh()->status);
        $this->assertNotNull($pembayaran->fresh()->divalidasi_pada);

        $this->assertSame(
            StatusPembayaran::Lunas,
            $this->actingAs($admin)->get(route('pembayaran.index'))->viewData('daftarPembayaran')->first()->status
        );

        $this->assertSame(
            StatusPembayaran::Lunas,
            $this->actingAs($admin)->get(route('penghuni.index'))->viewData('daftarPenghuni')->first()->statusPembayaran
        );
    }

    private function pngBytes(): string
    {
        return base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNkYAAAAAYAAjCB0C8AAAAASUVORK5CYII=');
    }
}
