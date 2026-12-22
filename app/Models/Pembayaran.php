<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pembayaran extends Model
{
    protected $fillable = [
        'kode_transaksi',
        'tagihan_id',
        'tanggal_bayar',
        'jumlah_bayar',
        'metode',
        'payment_channel',
        'gateway_snap_token',
        'gateway_transaction_id',
        'gateway_status',
        'gateway_payment_type',
        'gateway_va_number',
        'gateway_payload',
        'status',
        'bukti_pembayaran',
        'catatan',
        'diverifikasi_oleh',
        'diverifikasi_pada',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_bayar' => 'datetime',
            'jumlah_bayar' => 'integer',
            'diverifikasi_pada' => 'datetime',
            'gateway_payload' => 'array',
        ];
    }

    public function isMidtrans(): bool
    {
        return str_starts_with((string) $this->payment_channel, 'midtrans')
            || $this->gateway_snap_token !== null
            || $this->gateway_transaction_id !== null;
    }

    // Pembayaran terhubung ke satu tagihan.
    public function tagihan(): BelongsTo
    {
        return $this->belongsTo(Tagihan::class);
    }

    // Menyimpan informasi admin yang memverifikasi pembayaran.
    public function verifier(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'diverifikasi_oleh'
        );
    }
}