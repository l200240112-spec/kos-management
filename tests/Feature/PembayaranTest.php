<?php

namespace Tests\Feature;

use App\Enums\StatusPembayaran;
use App\Models\Kamar;
use App\Models\Pembayaran;
use App\Models\Penghuni;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PembayaranTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        Storage::fake('local');
        RateLimiter::clear('bayar');
    }

    public function test_form_publik_dan_kirim_bukti(): void
    {
        $kamar = Kamar::factory()->terisi()->create(['no_kamar' => 'A1', 'harga' => 750000]);
        $penghuni = Penghuni::factory()->create(['kamar_id' => $kamar->id, 'nama' => 'Budi']);

        $this->get(route('bayar.create'))
            ->assertOk()
            ->assertSee('Kirim Bukti Pembayaran')
            ->assertSee('A1');

        $response = $this->post(route('bayar.store'), [
            'nama_pengirim' => 'Budi',
            'kamar_id' => $kamar->id,
            'bukti_bayar' => UploadedFile::fake()->createWithContent('bukti.png', $this->pngBytes()),
        ]);

        $response->assertRedirect(route('bayar.create'))
            ->assertSessionHas('status', 'Bukti terkirim. Status: Menunggu Validasi.');

        $pembayaran = Pembayaran::firstOrFail();

        $this->assertSame($kamar->id, $pembayaran->kamar_id);
        $this->assertSame($penghuni->id, $pembayaran->penghuni_id);
        $this->assertSame(StatusPembayaran::MenungguValidasi, $pembayaran->status);
        $this->assertSame('750000.00', $pembayaran->nominal);
        $this->assertSame(now()->locale('id')->translatedFormat('F Y'), $pembayaran->periode);
        Storage::disk('local')->assertExists($pembayaran->bukti_bayar);
    }

    public function test_kamar_tanpa_penghuni_tetap_bisa_mengirim(): void
    {
        $kamar = Kamar::factory()->create(['no_kamar' => 'B1']);

        $this->post(route('bayar.store'), [
            'nama_pengirim' => 'Tamu',
            'kamar_id' => $kamar->id,
            'bukti_bayar' => UploadedFile::fake()->createWithContent('bukti.png', $this->pngBytes()),
        ])->assertRedirect(route('bayar.create'));

        $this->assertNull(Pembayaran::firstOrFail()->penghuni_id);
    }

    public function test_validasi_unggah_publik_memakai_pesan_indonesia(): void
    {
        $kamar = Kamar::factory()->create();

        $this->from(route('bayar.create'))->post(route('bayar.store'), [])
            ->assertRedirect(route('bayar.create'))
            ->assertSessionHasErrors([
                'nama_pengirim' => 'Nama wajib diisi.',
                'kamar_id' => 'Nomor kamar wajib dipilih.',
                'bukti_bayar' => 'Foto bukti pembayaran wajib diunggah.',
            ]);

        $this->from(route('bayar.create'))->post(route('bayar.store'), [
            'nama_pengirim' => 'Budi',
            'kamar_id' => $kamar->id,
            'bukti_bayar' => UploadedFile::fake()->create('bukti.pdf', 100, 'application/pdf'),
        ])->assertSessionHasErrors(['bukti_bayar' => 'Foto harus berformat JPG atau PNG.']);

        $this->from(route('bayar.create'))->post(route('bayar.store'), [
            'nama_pengirim' => 'Budi',
            'kamar_id' => $kamar->id,
            'bukti_bayar' => UploadedFile::fake()->createWithContent('besar.png', $this->pngBytes().str_repeat('0', 3 * 1024 * 1024)),
        ])->assertSessionHasErrors(['bukti_bayar' => 'Ukuran foto maksimal 2 MB.']);

        $this->assertSame(0, Pembayaran::count());
    }

    public function test_rate_limit_form_publik(): void
    {
        $kamar = Kamar::factory()->create();

        for ($i = 1; $i <= 5; $i++) {
            $this->post(route('bayar.store'), [])->assertStatus(302);
        }

        $this->post(route('bayar.store'), [])->assertStatus(429);
    }

    public function test_daftar_filter_dan_pencarian_pembayaran(): void
    {
        $admin = User::factory()->create();
        $kamarA = Kamar::factory()->create(['no_kamar' => 'A1']);
        $kamarB = Kamar::factory()->create(['no_kamar' => 'B1']);

        $lunas = Pembayaran::factory()->create([
            'kamar_id' => $kamarA->id,
            'nama_pengirim' => 'Budi',
            'status' => StatusPembayaran::Lunas,
        ]);
        $menunggu = Pembayaran::factory()->create([
            'kamar_id' => $kamarB->id,
            'nama_pengirim' => 'Siti',
            'status' => StatusPembayaran::MenungguValidasi,
        ]);

        $response = $this->actingAs($admin)->get(route('pembayaran.index'));

        $response->assertOk()
            ->assertSee('Daftar Pembayaran')
            ->assertSee('Budi')
            ->assertSee('Siti');

        $this->assertSame(
            [$menunggu->id, $lunas->id],
            $response->viewData('daftarPembayaran')->pluck('id')->all()
        );

        $filter = $this->actingAs($admin)->get(route('pembayaran.index', ['status' => 'lunas']));
        $this->assertSame([$lunas->id], $filter->viewData('daftarPembayaran')->pluck('id')->all());

        $cari = $this->actingAs($admin)->get(route('pembayaran.index', ['q' => 'B1']));
        $this->assertSame([$menunggu->id], $cari->viewData('daftarPembayaran')->pluck('id')->all());

        $gabung = $this->actingAs($admin)->get(route('pembayaran.index', ['status' => 'lunas', 'q' => 'B1']));
        $this->assertSame([], $gabung->viewData('daftarPembayaran')->pluck('id')->all());
    }

    public function test_detail_bukti_dan_validasi_status(): void
    {
        $admin = User::factory()->create();
        $kamar = Kamar::factory()->terisi()->create(['no_kamar' => 'A1']);
        $penghuni = Penghuni::factory()->create(['kamar_id' => $kamar->id, 'nama' => 'Budi']);

        Storage::disk('local')->put('bukti-bayar/uji.jpg', 'isi-gambar');

        $pembayaran = Pembayaran::factory()->create([
            'kamar_id' => $kamar->id,
            'penghuni_id' => $penghuni->id,
            'nama_pengirim' => 'Budi',
            'bukti_bayar' => 'bukti-bayar/uji.jpg',
            'status' => StatusPembayaran::MenungguValidasi,
            'periode' => 'Desember 2026',
            'nominal' => 750000,
        ]);

        $this->actingAs($admin)->get(route('pembayaran.show', $pembayaran))
            ->assertOk()
            ->assertSee('Budi')
            ->assertSee('Desember 2026')
            ->assertSee('Rp750.000')
            ->assertSee('Tandai Lunas')
            ->assertSee('Tandai Belum Lunas')
            ->assertSee('Menunggu Validasi');

        $bukti = $this->actingAs($admin)->get(route('pembayaran.bukti', $pembayaran));
        $bukti->assertOk();
        $this->assertStringContainsString('no-store', $bukti->headers->get('Cache-Control'));
        $this->assertStringContainsString('private', $bukti->headers->get('Cache-Control'));

        $this->actingAs($admin)
            ->patch(route('pembayaran.status', $pembayaran), ['status' => 'lunas'])
            ->assertRedirect();

        $pembayaran->refresh();
        $this->assertSame(StatusPembayaran::Lunas, $pembayaran->status);
        $this->assertNotNull($pembayaran->divalidasi_pada);
        $this->assertSame(StatusPembayaran::Lunas, $penghuni->fresh()->statusPembayaran);

        $this->actingAs($admin)
            ->patch(route('pembayaran.status', $pembayaran), ['status' => 'menunggu_validasi'])
            ->assertSessionHasErrors(['status']);

        $this->assertSame(StatusPembayaran::Lunas, $pembayaran->fresh()->status);
    }

    public function test_crud_admin_dan_berkas_bukti(): void
    {
        $admin = User::factory()->create();
        $kamar = Kamar::factory()->create(['no_kamar' => 'A1']);

        $this->actingAs($admin)->post(route('pembayaran.store'), [
            'kamar_id' => $kamar->id,
            'nama_pengirim' => 'Budi',
            'nominal' => 750000,
            'periode' => 'Desember 2026',
            'bukti_bayar' => UploadedFile::fake()->createWithContent('awal.png', $this->pngBytes()),
        ])->assertRedirect(route('pembayaran.index'));

        $pembayaran = Pembayaran::firstOrFail();
        $pathLama = $pembayaran->bukti_bayar;
        Storage::disk('local')->assertExists($pathLama);
        $this->assertSame(StatusPembayaran::MenungguValidasi, $pembayaran->status);

        $this->actingAs($admin)->put(route('pembayaran.update', $pembayaran), [
            'kamar_id' => $kamar->id,
            'nama_pengirim' => 'Budi Baru',
            'nominal' => 800000,
            'periode' => 'Januari 2027',
            'bukti_bayar' => UploadedFile::fake()->createWithContent('baru.png', $this->pngBytes()),
        ])->assertRedirect(route('pembayaran.show', $pembayaran));

        $pembayaran->refresh();
        $pathBaru = $pembayaran->bukti_bayar;
        $this->assertNotSame($pathLama, $pathBaru);
        Storage::disk('local')->assertMissing($pathLama);
        Storage::disk('local')->assertExists($pathBaru);

        $this->actingAs($admin)->put(route('pembayaran.update', $pembayaran), [
            'kamar_id' => $kamar->id,
            'nama_pengirim' => 'Budi Tanpa Ganti',
            'nominal' => 800000,
            'periode' => 'Januari 2027',
        ])->assertRedirect(route('pembayaran.show', $pembayaran));

        $this->assertSame($pathBaru, $pembayaran->fresh()->bukti_bayar);

        $this->actingAs($admin)->delete(route('pembayaran.destroy', $pembayaran))
            ->assertRedirect(route('pembayaran.index'));

        Storage::disk('local')->assertMissing($pathBaru);
        $this->assertSame(0, Pembayaran::count());
    }

    public function test_akses_pembayaran_dan_bukti(): void
    {
        $pembayaran = Pembayaran::factory()->create();

        $this->get(route('pembayaran.index'))->assertRedirect(route('login'));
        $this->get(route('pembayaran.show', $pembayaran))->assertRedirect(route('login'));
        $this->get(route('pembayaran.bukti', $pembayaran))->assertRedirect(route('login'));
        $this->patch(route('pembayaran.status', $pembayaran), ['status' => 'lunas'])->assertRedirect(route('login'));

        $this->get(route('bayar.create'))->assertOk();
    }

    private function pngBytes(): string
    {
        return base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNkYAAAAAYAAjCB0C8AAAAASUVORK5CYII=');
    }
}
