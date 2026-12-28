<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Kredensial Admin Awal
    |--------------------------------------------------------------------------
    |
    | Digunakan oleh DatabaseSeeder untuk membuat akun admin pertama. Nilai
    | diambil dari .env lokal dan tidak boleh diisi langsung di kode.
    |
    */

    'email' => env('ADMIN_EMAIL'),

    'password' => env('ADMIN_PASSWORD'),
];
