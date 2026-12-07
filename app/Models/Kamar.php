<?php

namespace App\Models;

use App\Enums\StatusKamar;
use Illuminate\Database\Eloquent\Attributes\Fillable;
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

    // public function penghuniAktif(): HasOne
    // {
    //     return $this->hasOne(Penghuni::class)->latestOfMany();
    // }

    // public function pembayaran(): HasMany
    // {
    //     return $this->hasMany(Pembayaran::class);
    // }

    public function bisaDihapus(): bool
    {
        return ! $this->penghuniAktif()->exists() && ! $this->pembayaran()->exists();
    }
}
