<?php

namespace Tests\Feature;

use App\Models\Kamar;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AksesDanKamarTest extends TestCase
{
    use RefreshDatabase;

    public function test_pengunjung_dashboard_diarahkan_ke_login(): void
    {
        $response = $this->get('/dashboard');

        $response->assertRedirect(route('login'));
    }

    public function test_nomor_kamar_ganda_ditolak(): void
    {
        $admin = User::factory()->create();
        Kamar::factory()->create(['no_kamar' => 'A1']);

        $response = $this
            ->actingAs($admin)
            ->from(route('kamar.create'))
            ->post(route('kamar.store'), [
                'no_kamar' => 'A1',
                'tipe' => 'Standar',
                'harga' => 750000,
            ]);

        $response
            ->assertRedirect(route('kamar.create'))
            ->assertSessionHasErrors(['no_kamar' => 'Nomor kamar sudah dipakai.']);

        $this->assertSame(1, Kamar::count());
    }
}
