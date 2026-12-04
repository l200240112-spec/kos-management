<?php

namespace App\Models;

use App\Enums\StatusPembayaran;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'kamar_id',
    'penghuni_id',
    'nama_pengirim',
    'bukti_bayar',
    'status',
    'periode_bulan',
    'periode_tahun',
    'nominal',
    'divalidasi_pada',
])]
class Pembayaran extends Model
{
    use HasFactory;

    protected $table = 'pembayaran';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => StatusPembayaran::class,
            'periode_bulan' => 'integer',
            'periode_tahun' => 'integer',
            'nominal' => 'decimal:2',
            'divalidasi_pada' => 'datetime',
        ];
    }

    public function kamar(): BelongsTo
    {
        return $this->belongsTo(Kamar::class);
    }

    public function penghuni(): BelongsTo
    {
        return $this->belongsTo(Penghuni::class);
    }
}
