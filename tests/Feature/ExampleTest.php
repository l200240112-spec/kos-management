<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_halaman_utama_mengarah_ke_form_pembayaran(): void
    {
        $response = $this->get('/');

        $response->assertRedirect('/bayar');
    }
}
