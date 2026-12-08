<?php

namespace Tests\Feature;

use App\Models\Kamar;
use App\Models\Pembayaran;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PembayaranAksesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');
    }

    public function test_tamu_diarahkan_ke_login_untuk_semua_route_pembayaran(): void
    {
        $kamar = Kamar::factory()->create();
        $pembayaran = Pembayaran::factory()->create(['kamar_id' => $kamar->id]);

        $routes = [
            ['get', route('pembayaran.index')],
            ['get', route('pembayaran.create')],
            ['post', route('pembayaran.store')],
            ['get', route('pembayaran.show', $pembayaran)],
            ['get', route('pembayaran.edit', $pembayaran)],
            ['put', route('pembayaran.update', $pembayaran)],
            ['delete', route('pembayaran.destroy', $pembayaran)],
            ['patch', route('pembayaran.status', $pembayaran)],
            ['get', route('pembayaran.bukti', $pembayaran)],
        ];

        foreach ($routes as [$method, $uri]) {
            $this->{$method}($uri)->assertRedirect(route('login'));
        }
    }

    public function test_tamu_tetap_bisa_membuka_form_publik(): void
    {
        Kamar::factory()->create();

        $this->get(route('bayar.create'))
            ->assertOk()
            ->assertSee('Kirim Bukti Pembayaran');
    }

    public function test_bukti_hanya_disajikan_untuk_admin(): void
    {
        $admin = User::factory()->create();
        $kamar = Kamar::factory()->create();
        $path = 'bukti-bayar/bukti.png';
        Storage::disk('local')->put($path, $this->png());

        $pembayaran = Pembayaran::factory()->create([
            'kamar_id' => $kamar->id,
            'bukti_bayar' => $path,
        ]);

        $this->get(route('pembayaran.bukti', $pembayaran))
            ->assertRedirect(route('login'));

        $response = $this->actingAs($admin)->get(route('pembayaran.bukti', $pembayaran));

        $response->assertOk();
        $this->assertSame('image/png', $response->headers->get('Content-Type'));
        $this->assertStringContainsString('private', (string) $response->headers->get('Cache-Control'));
        $this->assertStringContainsString('no-store', (string) $response->headers->get('Cache-Control'));
    }

    private function png(): string
    {
        return base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==');
    }
}
