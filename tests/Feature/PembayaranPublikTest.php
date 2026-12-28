<?php

namespace Tests\Feature;

use App\Enums\StatusPembayaran;
use App\Models\Kamar;
use App\Models\Pembayaran;
use App\Models\Penghuni;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PembayaranPublikTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');
        RateLimiter::clear(sha1('|127.0.0.1'));
    }

    public function test_kirim_bukti_valid_menyimpan_berkas_dan_status_menunggu_validasi(): void
    {
        [$kamar, $penghuni] = $this->buatKamarTerisi(['harga' => 750000], 'Budi Santoso');

        $response = $this->post(route('bayar.store'), [
            'kamar_id' => $kamar->id,
            'bukti_bayar' => UploadedFile::fake()->image('bukti.jpg'),
        ]);

        $response
            ->assertRedirect(route('bayar.create'))
            ->assertSessionHas('status', 'Bukti terkirim. Status: Menunggu Validasi.');

        $pembayaran = Pembayaran::firstOrFail();

        $this->assertSame(StatusPembayaran::MenungguValidasi, $pembayaran->status);
        $this->assertSame(750000.0, (float) $pembayaran->nominal);
        $this->assertSame(
            now()->locale('id')->translatedFormat('F Y'),
            $pembayaran->periode,
        );
        $this->assertSame($kamar->id, $pembayaran->kamar_id);
        $this->assertSame($penghuni->id, $pembayaran->penghuni_id);
        $this->assertSame('Budi Santoso', $pembayaran->nama_pengirim);
        Storage::disk('local')->assertExists($pembayaran->bukti_bayar);
    }

    public function test_form_hanya_menampilkan_kamar_terisi_dan_tanpa_input_nama(): void
    {
        $this->buatKamarTerisi(['no_kamar' => 'A2']);
        Kamar::factory()->create(['no_kamar' => 'A1']);

        $response = $this->get(route('bayar.create'));

        $response->assertOk()
            ->assertSee('Kirim Bukti Pembayaran')
            ->assertSee('A2')
            ->assertDontSee('A1')
            ->assertDontSee('name="nama_pengirim"', false)
            ->assertDontSee('Belum ada kamar yang perlu dibayar.');

        $this->assertSame(
            ['A2'],
            $response->viewData('daftarKamar')->pluck('no_kamar')->all(),
        );
    }

    public function test_form_menampilkan_pesan_kosong_jika_tidak_ada_kamar_terisi(): void
    {
        Kamar::factory()->create(['no_kamar' => 'A1']);

        $response = $this->get(route('bayar.create'));

        $response->assertOk()
            ->assertSee('Belum ada kamar yang perlu dibayar.')
            ->assertSee('Belum ada kamar terisi')
            ->assertDontSee('A1');

        $this->assertTrue($response->viewData('daftarKamar')->isEmpty());
    }

    public function test_form_hanya_menampilkan_kamar_yang_belum_lunas(): void
    {
        [$kamarLunas, $penghuniLunas] = $this->buatKamarTerisi(['no_kamar' => 'A1']);
        Pembayaran::factory()->lunas()->create([
            'kamar_id' => $kamarLunas->id,
            'penghuni_id' => $penghuniLunas->id,
        ]);

        [$kamarMenunggu, $penghuniMenunggu] = $this->buatKamarTerisi(['no_kamar' => 'A2']);
        Pembayaran::factory()->create([
            'kamar_id' => $kamarMenunggu->id,
            'penghuni_id' => $penghuniMenunggu->id,
        ]);

        [$kamarBelumLunas, $penghuniBelumLunas] = $this->buatKamarTerisi(['no_kamar' => 'A3']);
        Pembayaran::factory()->create([
            'kamar_id' => $kamarBelumLunas->id,
            'penghuni_id' => $penghuniBelumLunas->id,
            'status' => StatusPembayaran::BelumLunas,
        ]);

        $this->buatKamarTerisi(['no_kamar' => 'A4']);

        $response = $this->get(route('bayar.create'));

        $response->assertOk()
            ->assertSee('A3')
            ->assertSee('A4')
            ->assertDontSee('A1')
            ->assertDontSee('A2');

        $this->assertSame(
            ['A3', 'A4'],
            $response->viewData('daftarKamar')->pluck('no_kamar')->all(),
        );
    }

    public function test_kirim_bukti_untuk_kamar_yang_sedang_menunggu_validasi_ditolak(): void
    {
        [$kamar, $penghuni] = $this->buatKamarTerisi(['no_kamar' => 'A1']);
        $pembayaranLama = Pembayaran::factory()->create([
            'kamar_id' => $kamar->id,
            'penghuni_id' => $penghuni->id,
        ]);

        $response = $this->post(route('bayar.store'), [
            'kamar_id' => $kamar->id,
            'bukti_bayar' => UploadedFile::fake()->image('bukti.jpg'),
        ]);

        $response->assertSessionHasErrors([
            'kamar_id' => 'Pembayaran kamar ini sedang menunggu validasi.',
        ]);
        $this->assertDatabaseCount('pembayaran', 1);
        $this->assertDatabaseHas('pembayaran', [
            'id' => $pembayaranLama->id,
            'status' => StatusPembayaran::MenungguValidasi->value,
        ]);
    }

    public function test_kamar_lunas_menjadi_tampil_lagi_jika_pembayaran_terakhir_belum_lunas(): void
    {
        [$kamar, $penghuni] = $this->buatKamarTerisi(['no_kamar' => 'A1']);
        Pembayaran::factory()->lunas()->create([
            'kamar_id' => $kamar->id,
            'penghuni_id' => $penghuni->id,
        ]);
        Pembayaran::factory()->create([
            'kamar_id' => $kamar->id,
            'penghuni_id' => $penghuni->id,
            'status' => StatusPembayaran::BelumLunas,
        ]);

        $response = $this->get(route('bayar.create'));

        $response->assertOk()->assertSee('A1');
        $this->assertSame(['A1'], $response->viewData('daftarKamar')->pluck('no_kamar')->all());
    }

    public function test_kirim_bukti_untuk_kamar_yang_sudah_lunas_ditolak(): void
    {
        [$kamar, $penghuni] = $this->buatKamarTerisi(['no_kamar' => 'A1']);
        $pembayaranLama = Pembayaran::factory()->lunas()->create([
            'kamar_id' => $kamar->id,
            'penghuni_id' => $penghuni->id,
        ]);

        $response = $this->post(route('bayar.store'), [
            'kamar_id' => $kamar->id,
            'bukti_bayar' => UploadedFile::fake()->image('bukti.jpg'),
        ]);

        $response->assertSessionHasErrors([
            'kamar_id' => 'Pembayaran kamar ini sudah lunas.',
        ]);
        $this->assertDatabaseCount('pembayaran', 1);
        $this->assertDatabaseHas('pembayaran', [
            'id' => $pembayaranLama->id,
            'status' => StatusPembayaran::Lunas->value,
        ]);
    }

    public function test_kamar_tersedia_ditolak_saat_kirim_bukti(): void
    {
        $kamar = Kamar::factory()->create(['no_kamar' => 'A1']);

        $response = $this->post(route('bayar.store'), [
            'kamar_id' => $kamar->id,
            'bukti_bayar' => UploadedFile::fake()->image('bukti.jpg'),
        ]);

        $response->assertSessionHasErrors([
            'kamar_id' => 'Nomor kamar tidak tersedia untuk pembayaran.',
        ]);
        $this->assertDatabaseCount('pembayaran', 0);
    }

    public function test_kamar_terisi_tanpa_penghuni_ditolak_saat_kirim_bukti(): void
    {
        $kamar = Kamar::factory()->terisi()->create(['no_kamar' => 'A1']);

        $response = $this->post(route('bayar.store'), [
            'kamar_id' => $kamar->id,
            'bukti_bayar' => UploadedFile::fake()->image('bukti.jpg'),
        ]);

        $response->assertSessionHasErrors([
            'kamar_id' => 'Nomor kamar tidak tersedia untuk pembayaran.',
        ]);
        $this->assertDatabaseCount('pembayaran', 0);
    }

    public function test_kirim_tanpa_foto_ditolak(): void
    {
        [$kamar] = $this->buatKamarTerisi();

        $response = $this->post(route('bayar.store'), [
            'kamar_id' => $kamar->id,
        ]);

        $response->assertSessionHasErrors('bukti_bayar');
        $this->assertSame('Foto bukti pembayaran wajib diunggah.', session('errors')->get('bukti_bayar')[0]);
        $this->assertDatabaseCount('pembayaran', 0);
    }

    public function test_kirim_dengan_tipe_berkas_salah_ditolak(): void
    {
        [$kamar] = $this->buatKamarTerisi();

        $response = $this->post(route('bayar.store'), [
            'kamar_id' => $kamar->id,
            'bukti_bayar' => UploadedFile::fake()->create('bukti.pdf', 100, 'application/pdf'),
        ]);

        $response->assertSessionHasErrors('bukti_bayar');
        $this->assertDatabaseCount('pembayaran', 0);
    }

    public function test_kirim_dengan_berkas_lebih_dari_dua_mb_ditolak(): void
    {
        [$kamar] = $this->buatKamarTerisi();

        $response = $this->post(route('bayar.store'), [
            'kamar_id' => $kamar->id,
            'bukti_bayar' => UploadedFile::fake()->image('besar.jpg')->size(2049),
        ]);

        $response->assertSessionHasErrors('bukti_bayar');
        $this->assertDatabaseCount('pembayaran', 0);
    }

    public function test_percobaan_keenam_dibatasi_rate_limit(): void
    {
        $daftarKamar = collect(range(1, 5))
            ->map(fn (int $i) => $this->buatKamarTerisi(['no_kamar' => "A{$i}"])[0]);

        for ($i = 0; $i < 5; $i++) {
            $this->post(route('bayar.store'), [
                'kamar_id' => $daftarKamar[$i]->id,
                'bukti_bayar' => UploadedFile::fake()->image("bukti-{$i}.jpg"),
            ])->assertRedirect(route('bayar.create'));
        }

        $this->post(route('bayar.store'), [
            'kamar_id' => $daftarKamar[0]->id,
            'bukti_bayar' => UploadedFile::fake()->image('bukti-keenam.jpg'),
        ])->assertStatus(429);

        $this->assertSame(5, Pembayaran::count());
    }

    /**
     * @param  array<string, mixed>  $attributes
     * @return array{0: Kamar, 1: Penghuni}
     */
    private function buatKamarTerisi(array $attributes = [], string $namaPenghuni = 'Budi Santoso'): array
    {
        $kamar = Kamar::factory()->terisi()->create($attributes);
        $penghuni = Penghuni::factory()->create([
            'kamar_id' => $kamar->id,
            'nama' => $namaPenghuni,
        ]);

        return [$kamar, $penghuni];
    }
}
