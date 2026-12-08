<?php

namespace Tests\Feature;

use App\Models\Penghuni;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AksesPenghuniTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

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

        foreach ($routes as [$method, $url]) {
            $this->{$method}($url)->assertRedirect(route('login'));
        }
    }

    public function test_admin_bisa_membuka_halaman_penghuni(): void
    {
        $admin = User::factory()->create();
        $penghuni = Penghuni::factory()->create();

        $this->actingAs($admin)->get(route('penghuni.index'))->assertOk();
        $this->actingAs($admin)->get(route('penghuni.create'))->assertOk();
        $this->actingAs($admin)->get(route('penghuni.show', $penghuni))->assertOk();
        $this->actingAs($admin)->get(route('penghuni.edit', $penghuni))->assertOk();
    }
}
