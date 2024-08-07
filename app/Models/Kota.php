<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Kota extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function transport(): BelongsTo
    {
        return $this->belongsTo(AcuanTransportasi::class, 'kota_id', 'id');
    }
}
