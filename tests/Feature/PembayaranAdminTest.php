<?php

namespace Tests\Feature;

use App\Enums\StatusKamar;
use App\Enums\StatusPembayaran;
use App\Models\Kamar;
use App\Models\Pembayaran;
use App\Models\Penghuni;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PembayaranAdminTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');
    }

    public function test_daftar_pembayaran_menempatkan_menunggu_validasi_di_atas(): void
    {
        $admin = User::factory()->create();
        $kamar = Kamar::factory()->create();

        $menungguLama = Pembayaran::factory()->create(['kamar_id' => $kamar->id]);
        $lunas = Pembayaran::factory()->lunas()->create(['kamar_id' => $kamar->id]);
        $menungguBaru = Pembayaran::factory()->create(['kamar_id' => $kamar->id]);

        DB::table('pembayaran')->where('id', $menungguLama->id)->update(['created_at' => now()->subMinutes(2)]);
        DB::table('pembayaran')->where('id', $lunas->id)->update(['created_at' => now()->subMinute()]);

        $response = $this->actingAs($admin)->get(route('pembayaran.index'));

        $response->assertOk();

        $daftar = $response->viewData('daftarPembayaran');

        $this->assertSame(
            [$menungguBaru->id, $menungguLama->id, $lunas->id],
            $daftar->pluck('id')->all(),
        );
        $this->assertSame(StatusPembayaran::MenungguValidasi, $daftar->first()->status);
        $this->assertSame(StatusPembayaran::Lunas, $daftar->last()->status);
    }

    public function test_filter_dan_pencarian_pembayaran_bisa_digabung(): void
    {
        $admin = User::factory()->create();
        $kamarA = Kamar::factory()->create(['no_kamar' => 'A1']);
        $kamarB = Kamar::factory()->create(['no_kamar' => 'B1']);

        $budi = Pembayaran::factory()->create([
            'kamar_id' => $kamarA->id,
            'nama_pengirim' => 'Budi Santoso',
            'status' => StatusPembayaran::MenungguValidasi,
        ]);
        $siti = Pembayaran::factory()->lunas()->create([
            'kamar_id' => $kamarB->id,
            'nama_pengirim' => 'Siti Aminah',
        ]);

        $this->actingAs($admin)
            ->get(route('pembayaran.index', ['q' => 'Budi']))
            ->assertOk()
            ->assertViewHas('daftarPembayaran', fn ($daftar) => $daftar->pluck('id')->all() === [$budi->id]);

        $this->actingAs($admin)
            ->get(route('pembayaran.index', ['status' => 'lunas']))
            ->assertOk()
            ->assertViewHas('daftarPembayaran', fn ($daftar) => $daftar->pluck('id')->all() === [$siti->id]);

        $this->actingAs($admin)
            ->get(route('pembayaran.index', ['status' => 'lunas', 'q' => 'Siti']))
            ->assertOk()
            ->assertViewHas('daftarPembayaran', fn ($daftar) => $daftar->pluck('id')->all() === [$siti->id]);

        $this->actingAs($admin)
            ->get(route('pembayaran.index', ['status' => 'lunas', 'q' => 'Budi']))
            ->assertOk()
            ->assertViewHas('daftarPembayaran', fn ($daftar) => $daftar->isEmpty());
    }

    public function test_validasi_lunas_mengisi_waktu_dan_tampil_di_daftar_penghuni(): void
    {
        $admin = User::factory()->create();
        $kamar = Kamar::factory()->create(['status' => StatusKamar::Terisi]);
        $penghuni = Penghuni::factory()->create(['kamar_id' => $kamar->id]);
        $pembayaran = Pembayaran::factory()->create([
            'kamar_id' => $kamar->id,
            'penghuni_id' => $penghuni->id,
            'status' => StatusPembayaran::MenungguValidasi,
        ]);

        $response = $this->actingAs($admin)->patch(route('pembayaran.status', $pembayaran), [
            'status' => StatusPembayaran::Lunas->value,
        ]);

        $response->assertRedirect();

        $pembayaran->refresh();

        $this->assertSame(StatusPembayaran::Lunas, $pembayaran->status);
        $this->assertNotNull($pembayaran->divalidasi_pada);
        $this->assertSame(StatusPembayaran::Lunas, $penghuni->fresh()->statusPembayaran);

        $this->actingAs($admin)
            ->get(route('penghuni.index'))
            ->assertOk()
            ->assertSee('Lunas');

        $waktuPertama = $pembayaran->divalidasi_pada;

        $this->travel(5)->minutes();

        $this->actingAs($admin)->patch(route('pembayaran.status', $pembayaran), [
            'status' => StatusPembayaran::BelumLunas->value,
        ])->assertRedirect();

        $pembayaran->refresh();

        $this->assertSame(StatusPembayaran::BelumLunas, $pembayaran->status);
        $this->assertTrue($pembayaran->divalidasi_pada->greaterThan($waktuPertama));
    }

    public function test_hapus_pembayaran_menghapus_berkas_bukti(): void
    {
        $admin = User::factory()->create();
        $kamar = Kamar::factory()->create();
        $path = 'bukti-bayar/akan-dihapus.jpg';
        Storage::disk('local')->put($path, 'bukti');

        $pembayaran = Pembayaran::factory()->create([
            'kamar_id' => $kamar->id,
            'bukti_bayar' => $path,
        ]);

        $this->actingAs($admin)
            ->delete(route('pembayaran.destroy', $pembayaran))
            ->assertRedirect(route('pembayaran.index'));

        $this->assertDatabaseMissing('pembayaran', ['id' => $pembayaran->id]);
        Storage::disk('local')->assertMissing($path);
    }
}
