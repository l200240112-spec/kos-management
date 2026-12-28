<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class DatabaseSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_membuat_admin_dari_config_dan_menyimpan_password_ter_hash(): void
    {
        config([
            'admin.email' => 'admin@contoh.test',
            'admin.password' => 'rahasia-uji',
        ]);

        $this->seed(DatabaseSeeder::class);

        $admin = User::where('email', 'admin@contoh.test')->firstOrFail();

        $this->assertSame('Admin The Kost', $admin->name);
        $this->assertNotSame('rahasia-uji', $admin->password);
        $this->assertTrue(Hash::check('rahasia-uji', $admin->password));
    }

    public function test_seeder_menolak_jika_kredensial_admin_kosong(): void
    {
        config([
            'admin.email' => null,
            'admin.password' => null,
        ]);

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('ADMIN_EMAIL dan ADMIN_PASSWORD wajib diisi di .env.');

        $this->seed(DatabaseSeeder::class);
    }
}
