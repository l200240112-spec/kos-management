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

    public function test_filter_status_pembayaran(): void
    {
        $admin = User::factory()->create();
        $kamarA = Kamar::factory()->create(['no_kamar' => 'A1']);
        $kamarB = Kamar::factory()->create(['no_kamar' => 'B1']);

        Pembayaran::factory()->create([
            'kamar_id' => $kamarA->id,
            'nama_pengirim' => 'Budi Santoso',
            'status' => StatusPembayaran::MenungguValidasi,
        ]);
        $siti = Pembayaran::factory()->lunas()->create([
            'kamar_id' => $kamarB->id,
            'nama_pengirim' => 'Siti Aminah',
        ]);

        $this->actingAs($admin)
            ->get(route('pembayaran.index', ['status' => 'lunas']))
            ->assertOk()
            ->assertViewHas('daftarPembayaran', fn ($daftar) => $daftar->pluck('id')->all() === [$siti->id]);
    }

    public function test_halaman_pembayaran_tanpa_form_cari_dan_tombol_tambah(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->get(route('pembayaran.index'))
            ->assertOk()
            ->assertDontSee('name="q"', false)
            ->assertDontSee('pembayaran-cari', false)
            ->assertDontSee('Cari</button>', false)
            ->assertDontSee('Tambah Pembayaran')
            ->assertDontSee('/pembayaran/create', false)
            ->assertDontSee('?q=', false);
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

    public function test_penghuni_tanpa_pembayaran_tampil_dan_dihitung_belum_lunas(): void
    {
        $admin = User::factory()->create();
        $kamar = Kamar::factory()->terisi()->create(['no_kamar' => 'A1']);
        Penghuni::factory()->create(['kamar_id' => $kamar->id, 'nama' => 'Budi']);

        $response = $this->actingAs($admin)->get(route('pembayaran.index'));

        $response->assertOk()
            ->assertSee('Budi')
            ->assertSee('Belum Lunas');

        $jumlah = $response->viewData('jumlah');

        $this->assertSame(1, $jumlah['semua']);
        $this->assertSame(1, $jumlah[StatusPembayaran::BelumLunas->value]);
        $this->assertSame(
            ['Budi'],
            $response->viewData('daftarPenghuniBelumLunas')->pluck('nama')->all(),
        );
        $this->assertTrue($response->viewData('daftarPembayaran')->isEmpty());

        $this->actingAs($admin)
            ->get(route('pembayaran.index', ['status' => StatusPembayaran::BelumLunas->value]))
            ->assertOk()
            ->assertSee('Budi');

        $this->actingAs($admin)
            ->get(route('pembayaran.index', ['status' => StatusPembayaran::Lunas->value]))
            ->assertOk()
            ->assertDontSee('Budi');
    }

    public function test_detail_penghuni_dari_daftar_pembayaran_kembali_ke_pembayaran(): void
    {
        $admin = User::factory()->create();
        $kamar = Kamar::factory()->terisi()->create(['no_kamar' => 'A1']);
        $penghuni = Penghuni::factory()->create(['kamar_id' => $kamar->id, 'nama' => 'Budi']);

        $this->actingAs($admin)
            ->get(route('pembayaran.index'))
            ->assertOk()
            ->assertSee(route('penghuni.show', ['penghuni' => $penghuni, 'from' => 'pembayaran']), false);

        $this->actingAs($admin)
            ->get(route('penghuni.show', ['penghuni' => $penghuni, 'from' => 'pembayaran']))
            ->assertOk()
            ->assertSee('aria-label="Kembali ke daftar pembayaran"', false)
            ->assertSee('href="'.route('pembayaran.index').'"', false)
            ->assertDontSee('aria-label="Kembali ke daftar penghuni"', false);

        $this->actingAs($admin)
            ->get(route('penghuni.show', $penghuni))
            ->assertOk()
            ->assertSee('aria-label="Kembali ke daftar penghuni"', false)
            ->assertSee('href="'.route('penghuni.index').'"', false)
            ->assertDontSee('aria-label="Kembali ke daftar pembayaran"', false);
    }

    public function test_pembayaran_admin_terhubung_ke_penghuni_dan_mengikuti_status_pembayaran(): void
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

        $this->assertSame($penghuni->id, $pembayaran->penghuni_id);
        $this->assertSame(StatusPembayaran::MenungguValidasi, $pembayaran->status);
        $this->assertSame(StatusPembayaran::MenungguValidasi, $penghuni->fresh()->statusPembayaran);

        $this->actingAs($admin)
            ->get(route('pembayaran.index'))
            ->assertOk()
            ->assertViewHas('daftarPenghuniBelumLunas', fn ($daftar) => $daftar->isEmpty())
            ->assertViewHas('jumlah', fn ($jumlah) => $jumlah[StatusPembayaran::BelumLunas->value] === 0
                && $jumlah[StatusPembayaran::MenungguValidasi->value] === 1);

        $this->actingAs($admin)->patch(route('pembayaran.status', $pembayaran), [
            'status' => StatusPembayaran::Lunas->value,
        ])->assertRedirect();

        $this->assertSame(StatusPembayaran::Lunas, $penghuni->fresh()->statusPembayaran);
    }

    public function test_aksi_pembayaran_kembali_ke_filter_status_yang_dipilih(): void
    {
        $admin = User::factory()->create();
        $kamar = Kamar::factory()->create(['no_kamar' => 'A1']);
        $penghuni = Penghuni::factory()->create(['kamar_id' => $kamar->id, 'nama' => 'Budi']);
        $pembayaran = Pembayaran::factory()->lunas()->create([
            'kamar_id' => $kamar->id,
            'penghuni_id' => $penghuni->id,
            'nama_pengirim' => 'Budi',
        ]);

        $this->actingAs($admin)
            ->get(route('pembayaran.index', ['status' => 'lunas']))
            ->assertOk()
            ->assertSee(route('pembayaran.show', ['pembayaran' => $pembayaran, 'from_status' => 'lunas']), false)
            ->assertSee('name="from_status" value="lunas"', false);

        $this->actingAs($admin)
            ->get(route('pembayaran.show', ['pembayaran' => $pembayaran, 'from_status' => 'lunas']))
            ->assertOk()
            ->assertSee('href="'.route('pembayaran.index', ['status' => 'lunas']).'"', false)
            ->assertSee('name="from_status" value="lunas"', false);

        $this->actingAs($admin)
            ->patch(route('pembayaran.status', $pembayaran), [
                'status' => 'belum_lunas',
                'from_status' => 'lunas',
            ])
            ->assertRedirect(route('pembayaran.show', ['pembayaran' => $pembayaran, 'from_status' => 'lunas']));

        $this->actingAs($admin)
            ->delete(route('pembayaran.destroy', $pembayaran), ['from_status' => 'lunas'])
            ->assertRedirect(route('pembayaran.index', ['status' => 'lunas']));

        $this->actingAs($admin)
            ->delete(route('pembayaran.destroy', Pembayaran::factory()->create(['kamar_id' => $kamar->id])), ['from_status' => 'tidak-dikenal'])
            ->assertRedirect(route('pembayaran.index'));
    }

    public function test_detail_penghuni_dari_filter_pembayaran_kembali_ke_filter_yang_sama(): void
    {
        $admin = User::factory()->create();
        $kamar = Kamar::factory()->terisi()->create(['no_kamar' => 'A1']);
        $penghuni = Penghuni::factory()->create(['kamar_id' => $kamar->id, 'nama' => 'Budi']);

        $this->actingAs($admin)
            ->get(route('pembayaran.index', ['status' => 'belum_lunas']))
            ->assertOk()
            ->assertSee(route('penghuni.show', [
                'penghuni' => $penghuni,
                'from' => 'pembayaran',
                'from_status' => 'belum_lunas',
            ]));

        $this->actingAs($admin)
            ->get(route('penghuni.show', [
                'penghuni' => $penghuni,
                'from' => 'pembayaran',
                'from_status' => 'belum_lunas',
            ]))
            ->assertOk()
            ->assertSee('aria-label="Kembali ke daftar pembayaran"', false)
            ->assertSee('href="'.route('pembayaran.index', ['status' => 'belum_lunas']).'"', false);

        $this->actingAs($admin)
            ->get(route('penghuni.show', [
                'penghuni' => $penghuni,
                'from' => 'pembayaran',
            ]))
            ->assertOk()
            ->assertSee('href="'.route('pembayaran.index').'"', false);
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
