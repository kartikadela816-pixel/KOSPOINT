<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Review extends Model
{
    protected $fillable = [
        'id_sewa',
        'rating',
        'ulasan',
        'status_ulasan',
        'catatan_admin',
    ];

    public function rental(): BelongsTo
    {
        return $this->belongsTo(Rental::class, 'id_sewa');
    }
}