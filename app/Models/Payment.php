<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    protected $fillable = [
        'id_sewa',
        'id_pencari',
        'id_pemeriksa',
        'bulan_pembayaran',
        'batas_pembayaran',
        'harga_sewa',
        'denda',
        'total_pembayaran',
        'tanggal_bayar',
        'metode_bayar',
        'bukti_pembayaran',
        'status_pembayaran',
        'catatan_pemeriksa',
        'tanggal_diperiksa',
    ];

    protected function casts(): array
    {
        return [
            'bulan_pembayaran' => 'date',
            'batas_pembayaran' => 'date',
            'tanggal_bayar' => 'datetime',
            'tanggal_diperiksa' => 'datetime',
            'harga_sewa' => 'decimal:2',
            'denda' => 'decimal:2',
            'total_pembayaran' => 'decimal:2',
        ];
    }

    public function rental(): BelongsTo
    {
        return $this->belongsTo(Rental::class, 'id_sewa');
    }

    public function pencari(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_pencari');
    }

    public function pemeriksa(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_pemeriksa');
    }
}
