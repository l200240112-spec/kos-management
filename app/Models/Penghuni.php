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

    // Mengatur konversi tipe tanggal masuk penghuni.
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal_masuk' => 'date',
        ];
    }

    // Menghubungkan penghuni dengan kamar yang ditempati.
    public function kamar(): BelongsTo
    {
        return $this->belongsTo(Kamar::class);
    }

    // Mengambil seluruh riwayat pembayaran milik penghuni.
    public function pembayaran(): HasMany
    {
        return $this->hasMany(Pembayaran::class);
    }

    // Mengambil satu pembayaran terbaru berdasarkan id terbesar.
    public function pembayaranTerakhir(): HasOne
    {
        return $this->hasOne(Pembayaran::class)->latestOfMany('id');
    }

    // Menurunkan status pembayaran dari pembayaran terakhir atau belum lunas.
    protected function statusPembayaran(): Attribute
    {
        return Attribute::get(
            fn (): StatusPembayaran => $this->pembayaranTerakhir?->status ?? StatusPembayaran::BelumLunas,
        );
    }
}
