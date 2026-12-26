<?php

namespace App\Models;

use App\Enums\StatusKamar;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable(['no_kamar', 'tipe', 'harga', 'status'])]
class Kamar extends Model
{
    use HasFactory;

    protected $table = 'kamar';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'harga' => 'decimal:2',
            'status' => StatusKamar::class,
        ];
    }

    public function penghuniAktif(): HasOne
    {
        return $this->hasOne(Penghuni::class)->latestOfMany();
    }

    public function pembayaran(): HasMany
    {
        return $this->hasMany(Pembayaran::class);
    }

    /**
     * Urutkan kamar berdasarkan huruf tipe lalu angka (A1, A2, ..., A9, A10, B1, ...).
     */
    public function scopeUrutNoKamar(Builder $query): void
    {
        $query
            ->orderByRaw('SUBSTR(no_kamar, 1, 1)')
            ->orderByRaw('CAST(SUBSTR(no_kamar, 2) AS UNSIGNED)')
            ->orderBy('no_kamar');
    }
}
