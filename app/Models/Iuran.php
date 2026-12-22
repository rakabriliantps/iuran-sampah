<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Iuran extends Model
{
    protected $fillable = [
        'nama_iuran',
        'nominal',
        'deskripsi',
        'berlaku_mulai',
        'berlaku_sampai',
        'tanggal_jatuh_tempo',
        'cakupan',
        'aktif',
    ];

    protected function casts(): array
    {
        return [
            'nominal' => 'integer',
            'berlaku_mulai' => 'date',
            'berlaku_sampai' => 'date',
            'tanggal_jatuh_tempo' => 'date',
            'aktif' => 'boolean',
        ];
    }

    // Satu jenis iuran dapat dimiliki banyak tagihan.
    public function tagihans(): HasMany
    {
        return $this->hasMany(Tagihan::class);
    }
}