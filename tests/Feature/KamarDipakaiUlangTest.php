<?php

namespace Tests\Feature;

use App\Enums\StatusKamar;
use App\Models\Kamar;
use App\Models\Pembayaran;
use App\Models\Penghuni;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class KamarDipakaiUlangTest extends TestCase
{
    use RefreshDatabase;

    public function test_nomor_kamar_bisa_dipakai_ulang_setelah_penghuni_dan_pembayarannya_dihapus(): void
    {
        Storage::fake('local');

        $admin = User::factory()->create();
        $kamar = Kamar::factory()->terisi()->create(['no_kamar' => 'A1']);
        $penghuniLama = Penghuni::factory()->create([
            'kamar_id' => $kamar->id,
            'nama' => 'Budi Lama',
        ]);
        $path = 'bukti-bayar/lama.jpg';
        Storage::disk('local')->put($path, 'isi');
        Pembayaran::factory()->create([
            'kamar_id' => $kamar->id,
            'penghuni_id' => $penghuniLama->id,
            'nama_pengirim' => 'Budi Lama',
            'bukti_bayar' => $path,
        ]);

        $this->actingAs($admin)
            ->delete(route('penghuni.destroy', $penghuniLama))
            ->assertRedirect(route('penghuni.index'));

        $this->assertSame(StatusKamar::Tersedia, $kamar->fresh()->status);
        $this->assertDatabaseCount('pembayaran', 0);
        Storage::disk('local')->assertMissing($path);

        $response = $this->actingAs($admin)->post(route('penghuni.store'), [
            'nama' => 'Siti Baru',
            'no_hp' => '081233334444',
            'alamat_asal' => 'Solo',
            'tanggal_masuk' => '2026-12-01',
            'kamar_id' => $kamar->id,
        ]);

        $response->assertRedirect(route('penghuni.index'));

        $kamar->refresh();

        $this->assertSame(StatusKamar::Terisi, $kamar->status);
        $this->assertDatabaseHas('penghuni', [
            'nama' => 'Siti Baru',
            'kamar_id' => $kamar->id,
        ]);
        $this->assertSame(1, Penghuni::where('kamar_id', $kamar->id)->count());
    }

    public function test_hapus_penghuni_menghapus_semua_pembayaran_dan_file_bukti_miliknya_saja(): void
    {
        Storage::fake('local');

        $admin = User::factory()->create();
        $kamar = Kamar::factory()->terisi()->create(['no_kamar' => 'A1']);
        $kamarLain = Kamar::factory()->terisi()->create(['no_kamar' => 'B1']);

        $penghuni = Penghuni::factory()->create(['kamar_id' => $kamar->id, 'nama' => 'Budi']);
        $penghuniLain = Penghuni::factory()->create(['kamar_id' => $kamarLain->id, 'nama' => 'Siti']);

        $pathSendiri = ['bukti-bayar/budi-1.jpg', 'bukti-bayar/budi-2.jpg'];
        foreach ($pathSendiri as $path) {
            Storage::disk('local')->put($path, 'isi');
            Pembayaran::factory()->create([
                'kamar_id' => $kamar->id,
                'penghuni_id' => $penghuni->id,
                'nama_pengirim' => 'Budi',
                'bukti_bayar' => $path,
            ]);
        }

        $pathLain = 'bukti-bayar/siti.jpg';
        Storage::disk('local')->put($pathLain, 'isi');
        $pembayaranLain = Pembayaran::factory()->create([
            'kamar_id' => $kamarLain->id,
            'penghuni_id' => $penghuniLain->id,
            'nama_pengirim' => 'Siti',
            'bukti_bayar' => $pathLain,
        ]);

        $this->actingAs($admin)
            ->delete(route('penghuni.destroy', $penghuni))
            ->assertRedirect(route('penghuni.index'));

        $this->assertSame(0, Pembayaran::where('penghuni_id', $penghuni->id)->count());
        foreach ($pathSendiri as $path) {
            Storage::disk('local')->assertMissing($path);
        }

        $this->assertDatabaseHas('pembayaran', ['id' => $pembayaranLain->id]);
        Storage::disk('local')->assertExists($pathLain);
    }
}
