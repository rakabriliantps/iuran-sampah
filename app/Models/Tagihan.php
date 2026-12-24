<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tagihan extends Model
{
    protected $fillable = [
        'nomor_tagihan',
        'warga_id',
        'iuran_id',
        'periode',
        'nominal',
        'tanggal_jatuh_tempo',
        'status',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'warga_id' => 'integer',
            'iuran_id' => 'integer',
            'periode' => 'date',
            'nominal' => 'integer',
            'tanggal_jatuh_tempo' => 'date',
        ];
    }

    // Tagihan dimiliki oleh satu warga.
    public function warga(): BelongsTo
    {
        return $this->belongsTo(Warga::class);
    }

    // Tagihan berasal dari satu jenis iuran.
    public function iuran(): BelongsTo
    {
        return $this->belongsTo(Iuran::class);
    }

    // Satu tagihan dapat memiliki catatan pembayaran.
    public function pembayarans(): HasMany
    {
        return $this->hasMany(Pembayaran::class);
    }
}