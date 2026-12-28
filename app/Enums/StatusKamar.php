<?php

namespace App\Enums;

enum StatusKamar: string
{
    case Tersedia = 'tersedia';
    case Terisi = 'terisi';

    // Menampilkan label status kamar dalam bahasa Indonesia.
    public function label(): string
    {
        return match ($this) {
            self::Tersedia => 'Tersedia',
            self::Terisi => 'Terisi',
        };
    }

    // Mengembalikan markup ikon SVG untuk status kamar.
    /**
     * Ikon garis sebagai isi elemen <svg viewBox="0 0 24 24">.
     */
    public function icon(): string
    {
        return match ($this) {
            self::Tersedia => '<path d="M13 4h3a2 2 0 0 1 2 2v14"/><path d="M2 20h3"/><path d="M13 20h9"/><path d="M10 12v.01"/><path d="M13 4.562v16.157a1 1 0 0 1-1.242.97L5 20V5.562a2 2 0 0 1 1.515-1.94l4-1A2 2 0 0 1 13 4.562Z"/>',
            self::Terisi => '<circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/>',
        };
    }

    // Menentukan warna latar dan teks badge status kamar.
    /**
     * @return array{bg: string, text: string}
     */
    public function warna(): array
    {
        return match ($this) {
            self::Tersedia => ['bg' => '#E0F0EF', 'text' => '#0B6664'],
            self::Terisi => ['bg' => '#E3E9FB', 'text' => '#2F4396'],
        };
    }
}
