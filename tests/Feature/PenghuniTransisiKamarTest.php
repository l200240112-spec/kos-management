<?php

namespace Tests\Feature;

use App\Enums\StatusKamar;
use App\Models\Kamar;
use App\Models\Pembayaran;
use App\Models\Penghuni;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PenghuniTransisiKamarTest extends TestCase
{
    use RefreshDatabase;

    public function test_tambah_penghuni_mengubah_kamar_menjadi_terisi(): void
    {
        $admin = User::factory()->create();
        $kamar = Kamar::factory()->create(['status' => StatusKamar::Tersedia]);

        $response = $this->actingAs($admin)->post(route('penghuni.store'), [
            'nama' => 'Budi Santoso',
            'no_hp' => '081234567890',
            'alamat_asal' => 'Solo',
            'tanggal_masuk' => '2026-12-01',
            'kamar_id' => $kamar->id,
        ]);

        $response->assertRedirect(route('penghuni.index'));

        $this->assertDatabaseHas('penghuni', [
            'nama' => 'Budi Santoso',
            'no_hp' => '081234567890',
            'kamar_id' => $kamar->id,
        ]);
        $this->assertSame(StatusKamar::Terisi, $kamar->fresh()->status);
    }

    public function test_kamar_terisi_tidak_bisa_dipakai_penghuni_kedua(): void
    {
        $admin = User::factory()->create();
        $kamar = Kamar::factory()->create(['status' => StatusKamar::Terisi]);
        Penghuni::factory()->create(['kamar_id' => $kamar->id]);

        $response = $this->actingAs($admin)->post(route('penghuni.store'), [
            'nama' => 'Siti Aminah',
            'no_hp' => '089876543210',
            'alamat_asal' => 'Solo',
            'tanggal_masuk' => '2026-12-01',
            'kamar_id' => $kamar->id,
        ]);

        $response->assertSessionHasErrors('kamar_id');
        $this->assertSame(
            'Kamar ini sudah dihuni penghuni lain.',
            session('errors')->get('kamar_id')[0],
        );
        $this->assertSame(1, Penghuni::where('kamar_id', $kamar->id)->count());
    }

    public function test_pindah_kamar_menukar_status_kamar(): void
    {
        $admin = User::factory()->create();
        $kamarLama = Kamar::factory()->create(['status' => StatusKamar::Terisi]);
        $kamarBaru = Kamar::factory()->create(['status' => StatusKamar::Tersedia]);
        $penghuni = Penghuni::factory()->create(['kamar_id' => $kamarLama->id]);

        $response = $this->actingAs($admin)->put(route('penghuni.update', $penghuni), [
            'nama' => $penghuni->nama,
            'no_hp' => $penghuni->no_hp,
            'alamat_asal' => 'Solo',
            'tanggal_masuk' => '2026-12-01',
            'kamar_id' => $kamarBaru->id,
        ]);

        $response->assertRedirect(route('penghuni.index'));

        $this->assertSame($kamarBaru->id, $penghuni->fresh()->kamar_id);
        $this->assertSame(StatusKamar::Tersedia, $kamarLama->fresh()->status);
        $this->assertSame(StatusKamar::Terisi, $kamarBaru->fresh()->status);
    }

    public function test_pindah_ke_kamar_terisi_ditolak(): void
    {
        $admin = User::factory()->create();
        $kamarLama = Kamar::factory()->create(['status' => StatusKamar::Terisi]);
        $kamarBaru = Kamar::factory()->create(['status' => StatusKamar::Terisi]);
        $penghuni = Penghuni::factory()->create(['kamar_id' => $kamarLama->id]);
        Penghuni::factory()->create(['kamar_id' => $kamarBaru->id]);

        $response = $this->actingAs($admin)->put(route('penghuni.update', $penghuni), [
            'nama' => $penghuni->nama,
            'no_hp' => $penghuni->no_hp,
            'alamat_asal' => 'Solo',
            'tanggal_masuk' => '2026-12-01',
            'kamar_id' => $kamarBaru->id,
        ]);

        $response->assertSessionHasErrors('kamar_id');
        $this->assertSame($kamarLama->id, $penghuni->fresh()->kamar_id);
        $this->assertSame(StatusKamar::Terisi, $kamarLama->fresh()->status);
    }

    public function test_hapus_penghuni_mengosongkan_kamar_dan_menghapus_pembayaran(): void
    {
        $admin = User::factory()->create();
        $kamar = Kamar::factory()->create(['status' => StatusKamar::Terisi]);
        $penghuni = Penghuni::factory()->create(['kamar_id' => $kamar->id]);
        $pembayaran = Pembayaran::factory()->create([
            'kamar_id' => $kamar->id,
            'penghuni_id' => $penghuni->id,
            'nama_pengirim' => $penghuni->nama,
        ]);

        $response = $this->actingAs($admin)->delete(route('penghuni.destroy', $penghuni));

        $response->assertRedirect(route('penghuni.index'));

        $this->assertDatabaseMissing('penghuni', ['id' => $penghuni->id]);
        $this->assertSame(StatusKamar::Tersedia, $kamar->fresh()->status);
        $this->assertDatabaseMissing('pembayaran', ['id' => $pembayaran->id]);
        $this->assertDatabaseCount('pembayaran', 0);
    }

    public function test_validasi_penghuni_memakai_pesan_indonesia(): void
    {
        $admin = User::factory()->create();

        $response = $this->actingAs($admin)->post(route('penghuni.store'), []);

        $response->assertSessionHasErrors(['nama', 'no_hp', 'alamat_asal', 'tanggal_masuk', 'kamar_id']);
        $this->assertSame('Nama penghuni wajib diisi.', session('errors')->get('nama')[0]);
        $this->assertSame('Nomor HP wajib diisi.', session('errors')->get('no_hp')[0]);
        $this->assertSame('Alamat asal wajib diisi.', session('errors')->get('alamat_asal')[0]);
        $this->assertSame('Tanggal masuk wajib diisi.', session('errors')->get('tanggal_masuk')[0]);
        $this->assertSame('Nomor kamar wajib dipilih.', session('errors')->get('kamar_id')[0]);
    }

    public function test_tambah_penghuni_ditolak_jika_alamat_atau_tanggal_masuk_kosong(): void
    {
        $admin = User::factory()->create();
        $kamar = Kamar::factory()->create(['status' => StatusKamar::Tersedia]);

        $this->actingAs($admin)
            ->from(route('penghuni.create'))
            ->post(route('penghuni.store'), [
                'nama' => 'Budi Santoso',
                'no_hp' => '081234567890',
                'alamat_asal' => '',
                'tanggal_masuk' => '',
                'kamar_id' => $kamar->id,
            ])
            ->assertRedirect(route('penghuni.create'))
            ->assertSessionHasErrors([
                'alamat_asal' => 'Alamat asal wajib diisi.',
                'tanggal_masuk' => 'Tanggal masuk wajib diisi.',
            ]);

        $this->assertSame(0, Penghuni::count());
        $this->assertSame(StatusKamar::Tersedia, $kamar->fresh()->status);
    }
}
