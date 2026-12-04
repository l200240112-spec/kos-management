<?php

namespace Tests\Feature;

use App\Enums\StatusPembayaran;
use App\Models\Kamar;
use App\Models\Pembayaran;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PembayaranPublikTest extends TestCase
{
    public function test_kiriman_lengkap_tersimpan_dengan_status_menunggu_validasi(): void
    {
        Storage::fake('local');

        $kamar = Kamar::factory()->create(['no_kamar' => 'A1']);

        $response = $this->post(route('bayar.store'), [
            'nama' => 'Budi Santoso',
            'kamar_id' => $kamar->id,
            'bukti' => UploadedFile::fake()->image('bukti.jpg'),
        ]);

        $response
            ->assertRedirect(route('bayar.create'))
            ->assertSessionHas('sukses', 'Bukti terkirim. Status: Menunggu Validasi.');

        $pembayaran = Pembayaran::first();

        $this->assertNotNull($pembayaran);
        $this->assertSame('Budi Santoso', $pembayaran->nama_pengirim);
        $this->assertSame($kamar->id, $pembayaran->kamar_id);
        $this->assertNull($pembayaran->penghuni_id);
        $this->assertSame(StatusPembayaran::MenungguValidasi, $pembayaran->status);

        Storage::disk('local')->assertExists($pembayaran->bukti_bayar);
    }

    public function test_kiriman_tanpa_foto_dan_file_tidak_valid_ditolak(): void
    {
        Storage::fake('local');

        $kamar = Kamar::factory()->create();

        $tanpaFoto = $this->from(route('bayar.create'))->post(route('bayar.store'), [
            'nama' => 'Budi',
            'kamar_id' => $kamar->id,
        ]);

        $tanpaFoto
            ->assertRedirect(route('bayar.create'))
            ->assertSessionHasErrors(['bukti' => 'Foto bukti pembayaran wajib diunggah.']);

        $filePdf = $this->from(route('bayar.create'))->post(route('bayar.store'), [
            'nama' => 'Budi',
            'kamar_id' => $kamar->id,
            'bukti' => UploadedFile::fake()->create('nota.pdf', 100, 'application/pdf'),
        ]);

        $filePdf
            ->assertRedirect(route('bayar.create'))
            ->assertSessionHasErrors(['bukti' => 'Bukti pembayaran harus berupa gambar.']);

        $this->assertSame(0, Pembayaran::count());
    }
}
