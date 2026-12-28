<?php

namespace App\Models;

use App\Enums\StatusPembayaran;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['kamar_id', 'penghuni_id', 'nama_pengirim', 'bukti_bayar', 'status', 'nominal', 'periode', 'divalidasi_pada'])]
class Pembayaran extends Model
{
    use HasFactory;

    protected $table = 'pembayaran';

    // Mengatur konversi tipe status, nominal, dan waktu validasi pembayaran.
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => StatusPembayaran::class,
            'nominal' => 'decimal:2',
            'divalidasi_pada' => 'datetime',
        ];
    }

    // Menghubungkan pembayaran dengan kamar yang dibayar.
    public function kamar(): BelongsTo
    {
        return $this->belongsTo(Kamar::class);
    }
}
