<?php

namespace App\Enums;

enum StatusPembayaran: string
{
    case MenungguValidasi = 'menunggu_validasi';
    case Lunas = 'lunas';
    case BelumLunas = 'belum_lunas';

    public function label(): string
    {
        return match ($this) {
            self::MenungguValidasi => 'Menunggu Validasi',
            self::Lunas => 'Lunas',
            self::BelumLunas => 'Belum Lunas',
        };
    }

    /**
     * Ikon garis sebagai isi elemen <svg viewBox="0 0 24 24">.
     */
    public function icon(): string
    {
        return match ($this) {
            self::MenungguValidasi => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
            self::Lunas => '<path d="M20 6 9 17l-5-5"/>',
            self::BelumLunas => '<path d="M12 8v5"/><path d="M12 17v.01"/><path d="M10.3 3.9 2.4 17.7A2 2 0 0 0 4.1 20h15.8a2 2 0 0 0 1.7-2.3L13.7 3.9a2 2 0 0 0-3.4 0Z"/>',
        };
    }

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
