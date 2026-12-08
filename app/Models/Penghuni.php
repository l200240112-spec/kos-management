<?php

namespace App\Models;

use App\Enums\StatusPembayaran;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable(['kamar_id', 'nama', 'no_hp', 'alamat_asal', 'tanggal_masuk'])]
class Penghuni extends Model
{
    use HasFactory;

    protected $table = 'penghuni';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal_masuk' => 'date',
        ];
    }

    public function kamar(): BelongsTo
    {
        return $this->belongsTo(Kamar::class);
    }

    public function pembayaran(): HasMany
    {
        return $this->hasMany(Pembayaran::class);
    }

    public function pembayaranTerakhir(): HasOne
    {
        return $this->hasOne(Pembayaran::class)->latestOfMany('id');
    }

    protected function statusPembayaran(): Attribute
    {
        return Attribute::get(
            fn (): StatusPembayaran => $this->pembayaranTerakhir?->status ?? StatusPembayaran::BelumLunas,
        );
    }
}
