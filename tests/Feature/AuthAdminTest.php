<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Tests\TestCase;

class AuthAdminTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        RateLimiter::clear($this->kunciLogin('admin@example.com'));
    }

    public function test_admin_bisa_masuk_dan_logout(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@example.com',
            'password' => 'password',
        ]);

        $this->post(route('login'), [
            'email' => 'admin@example.com',
            'password' => 'password',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($admin);

        $this->post(route('logout'))->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_kata_sandi_salah_ditolak(): void
    {
        User::factory()->create([
            'email' => 'admin@example.com',
            'password' => 'password',
        ]);

        $this->from(route('login'))
            ->post(route('login'), [
                'email' => 'admin@example.com',
                'password' => 'salah',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors(['email' => 'Email atau kata sandi tidak cocok.']);

        $this->assertGuest();
    }

    public function test_login_dibatasi_lima_percobaan_per_menit(): void
    {
        User::factory()->create([
            'email' => 'admin@example.com',
            'password' => 'password',
        ]);

        for ($i = 1; $i <= 5; $i++) {
            $this->from(route('login'))
                ->post(route('login'), [
                    'email' => 'admin@example.com',
                    'password' => 'salah',
                ])
                ->assertSessionHasErrors(['email' => 'Email atau kata sandi tidak cocok.']);
        }

        $response = $this->from(route('login'))
            ->post(route('login'), [
                'email' => 'admin@example.com',
                'password' => 'salah',
            ]);

        $response->assertRedirect(route('login'))->assertSessionHasErrors('email');
        $this->assertTrue(RateLimiter::tooManyAttempts($this->kunciLogin('admin@example.com'), 5));
        $this->assertGuest();
    }

    public function test_pendaftaran_publik_dinonaktifkan(): void
    {
        $this->assertFalse(Route::has('register'));
        $this->get('/register')->assertNotFound();
        $this->get(route('login'))->assertOk();
    }

    private function kunciLogin(string $email): string
    {
        return Str::transliterate(Str::lower($email).'|127.0.0.1');
    }
}
