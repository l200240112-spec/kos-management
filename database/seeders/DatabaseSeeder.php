<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    // Mengisi akun admin dari konfigurasi dan menjalankan seeder kamar.
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        $email = config('admin.email');
        $password = config('admin.password');

        if (! is_string($email) || $email === '' || ! is_string($password) || $password === '') {
            throw new \RuntimeException('ADMIN_EMAIL dan ADMIN_PASSWORD wajib diisi di .env.');
        }

        User::factory()->create([
            'name' => 'Admin The Kost',
            'email' => $email,
            'password' => $password,
        ]);

        $this->call(KamarSeeder::class);
    }
}
