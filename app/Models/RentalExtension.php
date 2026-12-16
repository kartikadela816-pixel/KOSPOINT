<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RentalExtension extends Model
{
    protected $fillable = [
        'id_sewa',
        'tanggal_selesai_sebelumnya',
        'tanggal_selesai_diminta',
        'status_perpanjangan',
        'catatan_pencari',
        'catatan_pemilik',
        'tanggal_ditanggapi',
    ];

    protected $casts = [
        'tanggal_selesai_sebelumnya' => 'date',
        'tanggal_selesai_diminta' => 'date',
        'tanggal_ditanggapi' => 'datetime',
    ];

    public function rental(): BelongsTo
    {
        return $this->belongsTo(Rental::class, 'id_sewa');
    }
}