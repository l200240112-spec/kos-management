<?php

namespace Tests\Feature;

use App\Enums\StatusPembayaran;
use App\Models\Kamar;
use App\Models\Pembayaran;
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
        $kamar = Kamar::factory()->create(['harga' => 750000]);

        $response = $this->post(route('bayar.store'), [
            'nama_pengirim' => 'Budi Santoso',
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
        $this->assertSame('Budi Santoso', $pembayaran->nama_pengirim);
        Storage::disk('local')->assertExists($pembayaran->bukti_bayar);
    }

    public function test_kirim_tanpa_foto_ditolak(): void
    {
        $kamar = Kamar::factory()->create();

        $response = $this->post(route('bayar.store'), [
            'nama_pengirim' => 'Budi Santoso',
            'kamar_id' => $kamar->id,
        ]);

        $response->assertSessionHasErrors('bukti_bayar');
        $this->assertSame('Foto bukti pembayaran wajib diunggah.', session('errors')->get('bukti_bayar')[0]);
        $this->assertDatabaseCount('pembayaran', 0);
    }

    public function test_kirim_dengan_tipe_berkas_salah_ditolak(): void
    {
        $kamar = Kamar::factory()->create();

        $response = $this->post(route('bayar.store'), [
            'nama_pengirim' => 'Budi Santoso',
            'kamar_id' => $kamar->id,
            'bukti_bayar' => UploadedFile::fake()->create('bukti.pdf', 100, 'application/pdf'),
        ]);

        $response->assertSessionHasErrors('bukti_bayar');
        $this->assertDatabaseCount('pembayaran', 0);
    }

    public function test_kirim_dengan_berkas_lebih_dari_dua_mb_ditolak(): void
    {
        $kamar = Kamar::factory()->create();

        $response = $this->post(route('bayar.store'), [
            'nama_pengirim' => 'Budi Santoso',
            'kamar_id' => $kamar->id,
            'bukti_bayar' => UploadedFile::fake()->image('besar.jpg')->size(2049),
        ]);

        $response->assertSessionHasErrors('bukti_bayar');
        $this->assertDatabaseCount('pembayaran', 0);
    }

    public function test_percobaan_keenam_dibatasi_rate_limit(): void
    {
        $kamar = Kamar::factory()->create();

        for ($i = 0; $i < 5; $i++) {
            $this->post(route('bayar.store'), [
                'nama_pengirim' => 'Budi Santoso',
                'kamar_id' => $kamar->id,
                'bukti_bayar' => UploadedFile::fake()->image("bukti-{$i}.jpg"),
            ])->assertRedirect(route('bayar.create'));
        }

        $this->post(route('bayar.store'), [
            'nama_pengirim' => 'Budi Santoso',
            'kamar_id' => $kamar->id,
            'bukti_bayar' => UploadedFile::fake()->image('bukti-keenam.jpg'),
        ])->assertStatus(429);

        $this->assertSame(5, Pembayaran::count());
    }
}
