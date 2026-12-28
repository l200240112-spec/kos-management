<?php

namespace App\Enums;

enum StatusPembayaran: string
{
    case MenungguValidasi = 'menunggu_validasi';
    case Lunas = 'lunas';
    case BelumLunas = 'belum_lunas';

    // Menampilkan label status pembayaran dalam bahasa Indonesia.
    public function label(): string
    {
        return match ($this) {
            self::MenungguValidasi => 'Menunggu Validasi',
            self::Lunas => 'Lunas',
            self::BelumLunas => 'Belum Lunas',
        };
    }

    // Mengembalikan markup ikon SVG untuk status pembayaran.
    /**
     * Ikon garis sebagai isi elemen <svg viewBox="0 0 24 24">.
     */
    public function icon(): string
    {
        return match ($this) {
            self::MenungguValidasi => '<circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>',
            self::Lunas => '<path d="M20 6 9 17l-5-5"/>',
            self::BelumLunas => '<circle cx="12" cy="12" r="10"/><line x1="12" x2="12" y1="8" y2="12"/><line x1="12" x2="12.01" y1="16" y2="16"/>',
        };
    }

    // Menentukan warna latar dan teks badge status pembayaran.
    /**
     * @return array{bg: string, text: string}
     */
    public function warna(): array
    {
        return match ($this) {
            self::MenungguValidasi => ['bg' => '#FFF0C2', 'text' => '#7A5200'],
            self::Lunas => ['bg' => '#D5F5E3', 'text' => '#0A6B3D'],
            self::BelumLunas => ['bg' => '#FDE2E1', 'text' => '#B42318'],
        };
    }
}
