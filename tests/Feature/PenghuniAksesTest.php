<?php

namespace Tests\Feature;

use App\Models\Kamar;
use App\Models\Penghuni;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PenghuniAksesTest extends TestCase
{
    use RefreshDatabase;

    public function test_tamu_diarahkan_ke_login_untuk_semua_route_penghuni(): void
    {
        $penghuni = Penghuni::factory()->create();

        $routes = [
            ['get', route('penghuni.index')],
            ['get', route('penghuni.create')],
            ['post', route('penghuni.store')],
            ['get', route('penghuni.show', $penghuni)],
            ['get', route('penghuni.edit', $penghuni)],
            ['put', route('penghuni.update', $penghuni)],
            ['delete', route('penghuni.destroy', $penghuni)],
        ];

        foreach ($routes as [$method, $uri]) {
            $this->{$method}($uri)->assertRedirect(route('login'));
        }
    }

    public function test_admin_dapat_membuka_halaman_penghuni(): void
    {
        $admin = User::factory()->create();
        $kamar = Kamar::factory()->create();
        $penghuni = Penghuni::factory()->create(['kamar_id' => $kamar->id]);

        $this->actingAs($admin)->get(route('penghuni.index'))->assertOk();
        $this->actingAs($admin)->get(route('penghuni.create'))->assertOk();
        $this->actingAs($admin)->get(route('penghuni.show', $penghuni))->assertOk();
        $this->actingAs($admin)->get(route('penghuni.edit', $penghuni))->assertOk();
    }
}
