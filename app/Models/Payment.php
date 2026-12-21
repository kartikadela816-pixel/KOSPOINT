<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    protected $fillable = [
        'id_sewa',
        'id_booking',
        'id_rental_extension',
        'id_pencari',
        'id_pemeriksa',
        'jenis_pembayaran',
        'jumlah_bayar',
        'metode_pembayaran',
        'bukti_pembayaran',
        'tanggal_bayar',
        'status_pembayaran',
        'catatan',
        'bulan_pembayaran',
        'tanggal_diperiksa',
        'gateway_provider',
        'gateway_reference',
        'gateway_status',
        'gateway_qr_payload',
        'gateway_expires_at',
        'gateway_paid_at',
    ];

    protected function casts(): array
    {
        return [
            'jumlah_bayar' => 'decimal:2',
            'tanggal_bayar' => 'datetime',
            'bulan_pembayaran' => 'date',
            'tanggal_diperiksa' => 'datetime',
            'gateway_expires_at' => 'datetime',
            'gateway_paid_at' => 'datetime',
        ];
    }

    public function rental(): BelongsTo
    {
        return $this->belongsTo(Rental::class, 'id_sewa');
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class, 'id_booking');
    }

    public function rentalExtension(): BelongsTo
    {
        return $this->belongsTo(
            RentalExtension::class,
            'id_rental_extension'
        );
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
