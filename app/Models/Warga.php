<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Warga extends Model
{
    protected $fillable = [
        'user_id',
        'kode_warga',
        'nama',
        'nik',
        'alamat',
        'rt',
        'rw',
        'no_telepon',
        'status',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Satu warga dapat memiliki banyak tagihan.
    public function tagihans(): HasMany
    {
        return $this->hasMany(Tagihan::class);
    }
}