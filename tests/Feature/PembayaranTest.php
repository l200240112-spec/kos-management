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
use Illuminate\Support\Facades\Route;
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
            'kamar_id' => $kamar->id,
            'bukti_bayar' => UploadedFile::fake()->createWithContent('bukti.png', $this->pngBytes()),
        ]);

        $response->assertRedirect(route('bayar.create'))
            ->assertSessionHas('status', 'Bukti terkirim. Status: Menunggu Validasi.');

        $pembayaran = Pembayaran::firstOrFail();

        $this->assertSame($kamar->id, $pembayaran->kamar_id);
        $this->assertSame($penghuni->id, $pembayaran->penghuni_id);
        $this->assertSame('Budi', $pembayaran->nama_pengirim);
        $this->assertSame(StatusPembayaran::MenungguValidasi, $pembayaran->status);
        $this->assertSame('750000.00', $pembayaran->nominal);
        $this->assertSame(now()->locale('id')->translatedFormat('F Y'), $pembayaran->periode);
        Storage::disk('local')->assertExists($pembayaran->bukti_bayar);
    }

    public function test_kamar_tersedia_tidak_bisa_mengirim_bukti(): void
    {
        $kamar = Kamar::factory()->create(['no_kamar' => 'B1']);

        $this->post(route('bayar.store'), [
            'kamar_id' => $kamar->id,
            'bukti_bayar' => UploadedFile::fake()->createWithContent('bukti.png', $this->pngBytes()),
        ])->assertSessionHasErrors([
            'kamar_id' => 'Nomor kamar tidak tersedia untuk pembayaran.',
        ]);

        $this->assertSame(0, Pembayaran::count());
    }

    public function test_validasi_unggah_publik_memakai_pesan_indonesia(): void
    {
        $kamar = Kamar::factory()->terisi()->create();
        Penghuni::factory()->create(['kamar_id' => $kamar->id]);

        $this->from(route('bayar.create'))->post(route('bayar.store'), [])
            ->assertRedirect(route('bayar.create'))
            ->assertSessionHasErrors([
                'kamar_id' => 'Nomor kamar wajib dipilih.',
                'bukti_bayar' => 'Foto bukti pembayaran wajib diunggah.',
            ]);

        $this->from(route('bayar.create'))->post(route('bayar.store'), [
            'kamar_id' => $kamar->id,
            'bukti_bayar' => UploadedFile::fake()->create('bukti.pdf', 100, 'application/pdf'),
        ])->assertSessionHasErrors(['bukti_bayar' => 'Foto harus berformat JPG atau PNG.']);

        $this->from(route('bayar.create'))->post(route('bayar.store'), [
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

    public function test_daftar_filter_pembayaran(): void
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
            ->assertSee('aria-label="Kembali ke daftar pembayaran"', false)
            ->assertSee('href="'.route('pembayaran.index').'"', false)
            ->assertDontSee('Kembali</a>', false)
            ->assertDontSee('Ubah Data')
            ->assertDontSee('Hapus Pembayaran')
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

    public function test_admin_bisa_menghapus_pembayaran_dengan_bukti(): void
    {
        $admin = User::factory()->create();
        $kamar = Kamar::factory()->create(['no_kamar' => 'A1']);
        $path = 'bukti-bayar/akan-dihapus.png';
        Storage::disk('local')->put($path, $this->pngBytes());

        $pembayaran = Pembayaran::factory()->create([
            'kamar_id' => $kamar->id,
            'nama_pengirim' => 'Budi',
            'status' => StatusPembayaran::MenungguValidasi,
            'bukti_bayar' => $path,
        ]);

        Storage::disk('local')->assertExists($path);

        $this->actingAs($admin)->delete(route('pembayaran.destroy', $pembayaran))
            ->assertRedirect(route('pembayaran.index'));

        Storage::disk('local')->assertMissing($path);
        $this->assertSame(0, Pembayaran::count());
    }

    public function test_route_edit_update_create_dan_store_pembayaran_tidak_tersedia(): void
    {
        $admin = User::factory()->create();
        $pembayaran = Pembayaran::factory()->create();

        $this->assertFalse(Route::has('pembayaran.edit'));
        $this->assertFalse(Route::has('pembayaran.update'));
        $this->assertFalse(Route::has('pembayaran.create'));
        $this->assertFalse(Route::has('pembayaran.store'));

        $this->actingAs($admin)
            ->get(route('pembayaran.index'))
            ->assertOk()
            ->assertDontSee('/pembayaran/'.$pembayaran->id.'/edit', false)
            ->assertDontSee('/pembayaran/create', false);

        $this->actingAs($admin)
            ->get('/pembayaran/'.$pembayaran->id.'/edit')
            ->assertNotFound();

        $this->actingAs($admin)
            ->get('/pembayaran/create')
            ->assertNotFound();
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
